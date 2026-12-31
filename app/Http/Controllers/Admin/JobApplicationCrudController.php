<?php

namespace App\Http\Controllers\Admin;

use App\Mail\JobInterviewInvitation;
use App\Models\JobApplication;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;
use DateTimeImmutable;
use DateTimeZone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

class JobApplicationCrudController extends CrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\ListOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\ShowOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\DeleteOperation;

    public function setup()
    {
        CRUD::setModel(JobApplication::class);
        CRUD::setRoute(config('backpack.base.route_prefix', 'admin').'/job-application');
        CRUD::setEntityNameStrings('job application', 'job applications');
        CRUD::allowAccess('manageStatus');
    }

    protected function setupListOperation()
    {
        CRUD::setListView('admin.job-applications.list');
        CRUD::addColumn(['name' => 'job_title', 'label' => 'Job', 'type' => 'text']);
        CRUD::addColumn(['name' => 'first_name', 'label' => 'First name', 'type' => 'text']);
        CRUD::addColumn(['name' => 'last_name', 'label' => 'Last name', 'type' => 'text']);
        CRUD::addColumn(['name' => 'email', 'label' => 'Email', 'type' => 'text', 'limit' => 255]);
        CRUD::addColumn(['name' => 'created_at', 'label' => 'Submitted', 'type' => 'datetime']);
        CRUD::addColumn(['name' => 'status', 'label' => 'Status', 'type' => 'view', 'view' => 'admin.job-applications.status']);
        CRUD::addColumn(['name' => 'cv', 'label' => 'CV', 'type' => 'view', 'view' => 'admin.job-application-cv']);
    }

    protected function setupShowOperation()
    {
        CRUD::setShowView('admin.job-applications.show');
    }

    public function downloadCv(JobApplication $jobApplication)
    {
        $this->crud->hasAccessOrFail('show');
        $disk = Storage::disk('local');
        abort_unless($disk->exists($jobApplication->cv_path), 404);

        return $disk->download($jobApplication->cv_path, 'cv-'.$jobApplication->id.'.'.pathinfo($jobApplication->cv_path, PATHINFO_EXTENSION));
    }

    public function updateStatus(Request $request, JobApplication $jobApplication)
    {
        $this->crud->hasAccessOrFail('manageStatus', $jobApplication);

        $data = $request->validateWithBag('applicationStatus', [
            'status' => ['required', Rule::in(['new', 'in_review', 'rejected', 'hired'])],
        ]);

        $jobApplication->status = $data['status'];
        $jobApplication->save();

        return redirect()->route('job-application.show', $jobApplication)
            ->with('application_status_message', 'Application status updated.');
    }

    public function scheduleInterview(Request $request, JobApplication $jobApplication)
    {
        $this->crud->hasAccessOrFail('manageStatus', $jobApplication);

        $data = $request->validateWithBag('interview', [
            'interview_action' => ['nullable', Rule::in(['save', 'email'])],
            'interview_time' => ['required', 'date_format:Y-m-d\TH:i'],
            'interview_timezone' => ['required', 'timezone'],
            'interview_details' => ['required', 'string', 'max:2000'],
        ]);

        $wallTime = DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', $data['interview_time'], new DateTimeZone('UTC'));
        $timezone = new DateTimeZone($data['interview_timezone']);
        $transitions = $timezone->getTransitions($wallTime->getTimestamp() - 172800, $wallTime->getTimestamp() + 172800);
        $offsets = array_unique(array_column($transitions, 'offset'));
        $matches = [];

        // A local time may be missing or repeated when clocks change.
        foreach ($offsets as $offset) {
            $candidate = (new DateTimeImmutable('@'.($wallTime->getTimestamp() - $offset)))->setTimezone($timezone);
            if ($candidate->format('Y-m-d\TH:i') === $data['interview_time']) {
                $matches[] = $candidate;
            }
        }

        if (count($matches) !== 1) {
            throw ValidationException::withMessages([
                'interview_time' => 'This time is invalid or occurs twice due to a clock change. Please choose another time.',
            ])->errorBag('interview');
        }

        $jobApplication->status = 'interview';
        $jobApplication->interview_at = $matches[0]->setTimezone(new DateTimeZone('UTC'));
        $jobApplication->interview_timezone = $data['interview_timezone'];
        $jobApplication->interview_details = $data['interview_details'];
        $jobApplication->save();

        if (($data['interview_action'] ?? 'save') === 'email') {
            if (! $this->mailerCanDeliver(config('mail.default'))) {
                return redirect()->route('job-application.show', $jobApplication)
                    ->with('application_status_error', 'Interview saved, but the configured mailer cannot deliver email. Configure a delivery mailer and try again.');
            }

            try {
                if (! Mail::to($jobApplication->email)->send(new JobInterviewInvitation($jobApplication))) {
                    throw new RuntimeException('Interview invitation was not accepted by the mailer.');
                }
            } catch (Throwable $exception) {
                report($exception);

                return redirect()->route('job-application.show', $jobApplication)
                    ->with('application_status_error', 'Interview saved, but the invitation could not be sent. Please try again or contact the applicant yourself.');
            }

            return redirect()->route('job-application.show', $jobApplication)
                ->with('application_status_message', 'Interview saved and invitation sent to the configured mail service.');
        }

        return redirect()->route('job-application.show', $jobApplication)
            ->with('application_status_message', 'Interview saved. Please contact the applicant yourself; no email was sent.');
    }

    private function mailerCanDeliver(?string $name, array $visited = []): bool
    {
        if (! $name || in_array($name, $visited, true)) {
            return false;
        }

        $mailer = config('mail.mailers.'.$name);
        if (! is_array($mailer) || ! isset($mailer['transport']) || in_array($mailer['transport'], ['log', 'array'], true)) {
            return false;
        }

        if (in_array($mailer['transport'], ['failover', 'roundrobin'], true)) {
            $children = $mailer['mailers'] ?? [];
            if (! is_array($children) || $children === []) {
                return false;
            }

            foreach ($children as $child) {
                if (! is_string($child) || ! $this->mailerCanDeliver($child, [...$visited, $name])) {
                    return false;
                }
            }
        }

        return true;
    }
}
