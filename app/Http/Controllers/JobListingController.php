<?php

namespace App\Http\Controllers;

use App\Models\JobListing;
use App\Mail\JobApplicationNotification;
use App\Mail\JobApplicationReceived;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class JobListingController extends Controller
{
    public function index()
    {
        return view('jobs', ['jobListings' => JobListing::orderByDesc('created_at')->orderByDesc('id')->get()]);
    }

    public function apply(Request $request, JobListing $jobListing)
    {
        $validated = $request->validateWithBag('job_'.$jobListing->id, [
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email|max:255',
            'message' => 'required|string|max:5000',
            'cv' => 'required|file|mimes:pdf,doc,docx|extensions:pdf,doc,docx|max:5120',
        ]);

        $disk = Storage::disk('local');
        $path = $request->file('cv')->store('job-applications', 'local');
        if ($path === false) {
            throw new RuntimeException('Unable to store the application CV.');
        }

        try {
            $application = $jobListing->applications()->create([
                'job_title' => $jobListing->title,
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'email' => $validated['email'],
                'message' => $validated['message'],
                'cv_path' => $path,
            ]);
        } catch (Throwable $exception) {
            if (! $disk->delete($path)) {
                Log::error('Failed to remove CV after application submission failed.', ['path' => $path]);
            }
            throw $exception;
        }

        $teamNotified = true;
        try {
            Mail::to(config('mail.job_application_notification_address'))
                ->send(new JobApplicationNotification($application));
        } catch (Throwable $exception) {
            report($exception);
            $teamNotified = false;
        }

        // Sent separately so that one failed email does not prevent the other.
        try {
            Mail::to($application->email)->send(new JobApplicationReceived($application));
        } catch (Throwable $exception) {
            report($exception);
        }

        if (! $teamNotified) {
            return redirect()->to(route('jobs').'#job-'.$jobListing->id)
                ->with('application_notification_failed', __('messages.jobs_application_notification_failed'))
                ->with('application_success_job', $jobListing->id);
        }

        return redirect()->to(route('jobs').'#job-'.$jobListing->id)
            ->with('application_success', __('messages.jobs_application_success'))
            ->with('application_success_job', $jobListing->id);
    }
}
