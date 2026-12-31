<?php

namespace Tests\Feature;

use App\Models\JobApplication;
use App\Models\JobListing;
use App\Models\User;
use App\Mail\JobApplicationNotification;
use App\Mail\JobApplicationReceived;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class JobManagementTest extends TestCase
{
    private string $diskRoot;

    protected function setUp(): void
    {
        parent::setUp();

        (require database_path('migrations/0001_01_01_000000_create_users_table.php'))->up();
        (require database_path('migrations/2026_12_31_000000_create_job_listings_and_applications_tables.php'))->up();
        (require database_path('migrations/2027_01_01_000000_expand_job_listing_requirements.php'))->up();
        (require database_path('migrations/2027_01_01_000001_add_salary_currency_to_job_listings.php'))->up();
        (require database_path('migrations/2027_01_01_000002_add_status_and_interview_to_job_applications.php'))->up();
        Mail::fake();
        config(['mail.job_application_notification_address' => 'team@example.com']);

        $this->diskRoot = storage_path('framework/testing/job-applications-'.Str::uuid());
        Storage::set('local', Storage::build(['driver' => 'local', 'root' => $this->diskRoot, 'throw' => true]));
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->diskRoot);
        parent::tearDown();
    }

    public function test_admin_can_create_update_and_remove_a_public_listing(): void
    {
        $admin = User::factory()->create();
        $this->actingAs($admin, 'backpack');

        $this->get('/admin/job-listing/create')->assertOk()
            ->assertSeeInOrder(['Learning', 'Events', 'Activities', 'Community', 'Subscribers', 'Clients', 'Community Members', 'Reviews', 'Hiring', 'Job listings', 'Job applications'])
            ->assertSee(backpack_url('practice-material'))
            ->assertSee(backpack_url('class-schedule'))
            ->assertSee('name="requirements"', false)
            ->assertSee('name="salary"', false)
            ->assertSee('name="application_deadline"', false);
        $this->post('/admin/job-listing', [
            'title' => 'German tutor',
            'description' => 'Help learners practice German.',
            'location' => 'Remote',
            'employment_type' => 'Part-time',
            'requirements' => 'Teaching experience',
            'salary' => 'EUR 30 per hour',
            'application_deadline' => '2027-02-28',
        ])->assertRedirect()->assertSessionHasNoErrors();

        $job = JobListing::firstOrFail();
        $this->assertSame('Teaching experience', $job->requirements);
        $this->assertSame('EUR 30 per hour', $job->salary);
        $this->assertSame('2027-02-28', $job->application_deadline);
        $this->get(route('jobs'))->assertOk()
            ->assertSee('German tutor')
            ->assertSee('Remote')
            ->assertSee('Teaching experience')
            ->assertSee('EUR 30 per hour')
            ->assertSee('28 February 2027')
            ->assertSee(route('jobs.apply', $job));

        $this->get('/admin/job-listing/'.$job->id.'/edit')->assertOk()
            ->assertSee('Teaching experience')->assertSee('EUR 30 per hour')->assertSee('2027-02-28');
        $this->put('/admin/job-listing/'.$job->id, [
            'id' => $job->id,
            'title' => 'German language tutor',
            'description' => 'Updated description.',
            'location' => 'Berlin',
            'employment_type' => 'Full-time',
            'requirements' => 'Advanced German',
            'salary' => 'EUR 35 per hour',
            'application_deadline' => '2027-03-31',
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->get(route('jobs'))->assertSee('German language tutor')->assertDontSee('Help learners practice German.')
            ->assertSee('Advanced German')->assertSee('EUR 35 per hour')->assertSee('31 March 2027');
        $this->delete('/admin/job-listing/'.$job->id)->assertOk();
        $this->get(route('jobs'))->assertSee('No positions listed yet');
    }

    public function test_admin_can_save_long_requirements_and_they_are_shown_on_the_job_page(): void
    {
        $this->actingAs(User::factory()->create(), 'backpack');
        $requirements = rtrim(str_repeat("Relevant experience and communication skills.\n", 10));

        $this->post('/admin/job-listing', [
            'title' => 'Tutor',
            'description' => 'Teach German.',
            'requirements' => $requirements,
        ])->assertRedirect()->assertSessionHasNoErrors();

        $job = JobListing::firstOrFail();
        $this->assertSame($requirements, $job->requirements);
        $this->get('/admin/job-listing/'.$job->id.'/edit')->assertOk()->assertSee($requirements);
        $this->get(route('jobs'))->assertOk()->assertSee($requirements);

        $updated = str_repeat('A', 10000);
        $this->put('/admin/job-listing/'.$job->id, [
            'id' => $job->id,
            'title' => 'Tutor',
            'description' => 'Teach German.',
            'requirements' => $updated,
        ])->assertRedirect()->assertSessionHasNoErrors();
        $this->assertSame($updated, $job->fresh()->requirements);

        $this->from('/admin/job-listing/create')->post('/admin/job-listing', [
            'title' => 'Tutor',
            'description' => 'Teach German.',
            'requirements' => str_repeat('A', 10001),
        ])->assertSessionHasErrors('requirements');
    }

    public function test_salary_currency_can_be_selected_changed_and_cleared(): void
    {
        $this->actingAs(User::factory()->create(), 'backpack');

        $this->get('/admin/job-listing/create')->assertOk()
            ->assertSee('name="salary_currency"', false)
            ->assertSee('Nigerian naira (NGN)')
            ->assertSee('Euro (EUR)');

        $this->post('/admin/job-listing', [
            'title' => 'Tutor',
            'description' => 'Teach German.',
            'salary' => '50,000 - 70,000',
            'salary_currency' => 'NGN',
        ])->assertRedirect()->assertSessionHasNoErrors();

        $job = JobListing::firstOrFail();
        $this->assertSame('NGN', $job->salary_currency);
        $this->get(route('jobs'))->assertOk()->assertSee('Salary: NGN 50,000 - 70,000');
        $this->get('/admin/job-listing/'.$job->id.'/edit')->assertOk()
            ->assertSee('value="NGN" selected', false);

        $this->put('/admin/job-listing/'.$job->id, [
            'id' => $job->id,
            'title' => 'Tutor',
            'description' => 'Teach German.',
            'salary' => '30 per hour',
            'salary_currency' => 'EUR',
        ])->assertRedirect()->assertSessionHasNoErrors();
        $this->assertSame('EUR', $job->fresh()->salary_currency);
        $this->get(route('jobs'))->assertSee('Salary: EUR 30 per hour');

        $this->put('/admin/job-listing/'.$job->id, [
            'id' => $job->id,
            'title' => 'Tutor',
            'description' => 'Teach German.',
            'salary' => 'Negotiable',
            'salary_currency' => '',
        ])->assertRedirect()->assertSessionHasNoErrors();
        $this->assertNull($job->fresh()->salary_currency);
        $this->get(route('jobs'))->assertSee('Salary: Negotiable');

        $this->from('/admin/job-listing/create')->post('/admin/job-listing', [
            'title' => 'Tutor',
            'description' => 'Teach German.',
            'salary_currency' => 'INVALID',
        ])->assertSessionHasErrors('salary_currency');
    }

    public function test_expanding_requirements_preserves_existing_listings(): void
    {
        $migration = require database_path('migrations/2027_01_01_000000_expand_job_listing_requirements.php');
        $migration->down();
        $job = JobListing::create([
            'title' => 'Tutor',
            'description' => 'Teach German.',
            'requirements' => 'Existing requirements',
        ]);

        $migration->up();

        $this->assertSame('text', \Illuminate\Support\Facades\Schema::getColumnType('job_listings', 'requirements'));
        $this->assertSame('Existing requirements', $job->fresh()->requirements);
    }

    public function test_application_requires_a_cv_and_reopens_the_correct_form(): void
    {
        $job = JobListing::create(['title' => 'Tutor', 'description' => 'Teach German.']);
        $this->from(route('jobs'))->post(route('jobs.apply', $job), [
            'first_name' => 'Applicant',
            'last_name' => 'Example',
            'email' => 'applicant@example.com',
            'message' => 'I would like to apply.',
        ])->assertRedirect(route('jobs'))->assertSessionHasErrorsIn('job_'.$job->id, ['cv']);

        $response = $this->get(route('jobs'))->assertOk()->assertSee('I would like to apply.');
        $this->assertMatchesRegularExpression('/<details class="job-application"\s+open\s*>/', $response->getContent());
        $this->assertDatabaseCount('job_applications', 0);
    }

    public function test_application_cv_is_private_and_retained_when_the_job_is_deleted(): void
    {
        $job = JobListing::create(['title' => 'Tutor', 'description' => 'Teach German.']);
        $file = UploadedFile::fake()->createWithContent('resume.pdf', '%PDF-1.4 test document');

        $this->post(route('jobs.apply', $job), [
            'first_name' => 'Applicant',
            'last_name' => 'Example',
            'email' => 'applicant@example.com',
            'message' => 'I would like to apply.',
            'cv' => $file,
        ])->assertRedirect(route('jobs').'#job-'.$job->id)->assertSessionHas('application_success');

        $application = JobApplication::firstOrFail();
        $this->assertSame('Applicant', $application->first_name);
        $this->assertSame('Example', $application->last_name);
        Mail::assertSent(JobApplicationNotification::class, function ($mail) use ($application) {
            return $mail->hasTo('team@example.com') && $mail->application->is($application);
        });
        Mail::assertSent(JobApplicationReceived::class, function ($mail) use ($application) {
            // Rendering runs build(), which sets the reply-to address.
            return $mail->hasTo('applicant@example.com') && str_contains($mail->render(), 'contact you shortly')
                && $mail->hasReplyTo('team@example.com');
        });
        $mail = new JobApplicationNotification($application);
        $this->assertStringContainsString(route('job-application.show', $application), $mail->render());
        $this->assertStringNotContainsString($application->cv_path, $mail->render());
        Storage::disk('local')->assertExists($application->cv_path);
        $this->assertFalse(Storage::disk('public')->exists($application->cv_path));

        $this->get(route('admin.job-application.cv', $application))->assertRedirect('/admin/login');
        $this->get('/admin/job-application')->assertRedirect('/admin/login');

        $this->actingAs(User::factory()->create(), 'backpack');
        $this->get('/admin/job-application')->assertOk();
        $this->post('/admin/job-application/search')->assertOk()->assertSee('Applicant');
        $this->get(route('admin.job-application.cv', $application))
            ->assertOk()->assertDownload('cv-'.$application->id.'.pdf');
        $job->delete();
        $this->assertNull($application->fresh()->job_listing_id);
        $this->assertSame('Tutor', $application->fresh()->job_title);
        Storage::disk('local')->assertExists($application->cv_path);

        $this->delete('/admin/job-application/'.$application->id)->assertOk();
        Storage::disk('local')->assertMissing($application->cv_path);
    }

    public function test_admin_can_view_application_details(): void
    {
        $application = JobApplication::create([
            'job_title' => 'Tutor',
            'first_name' => 'Applicant',
            'last_name' => 'Example',
            'email' => 'applicant@example.com',
            'message' => 'I would like to apply.',
            'cv_path' => 'job-applications/example.pdf',
        ]);
        $this->actingAs(User::factory()->create(), 'backpack');

        $this->get('/admin/job-application/'.$application->id.'/show')
            ->assertOk()->assertSee('Applicant')->assertSee('Example')->assertSee('I would like to apply.')
            ->assertSee('styles/admin-job-application-show.css')
            ->assertSee(route('admin.job-application.cv', $application))
            ->assertSee('data-button-type="delete"', false);
    }

    public function test_notification_escapes_the_job_title_and_omits_private_applicant_details(): void
    {
        $application = new JobApplication([
            'job_title' => '<Tutor>',
            'first_name' => 'PrivateName',
            'last_name' => 'PrivateSurname',
            'email' => 'private@example.com',
            'message' => 'Private message.',
            'cv_path' => 'job-applications/private.pdf',
        ]);
        $application->id = 123;

        $html = (new JobApplicationNotification($application))->render();
        $this->assertStringContainsString('&lt;Tutor&gt;', $html);
        $this->assertStringContainsString(route('job-application.show', 123), $html);
        foreach (['PrivateName', 'PrivateSurname', 'private@example.com', 'Private message.', 'job-applications/private.pdf'] as $privateValue) {
            $this->assertStringNotContainsString($privateValue, $html);
        }
    }

    public function test_application_rejects_an_invalid_cv_and_unknown_job(): void
    {
        $job = JobListing::create(['title' => 'Tutor', 'description' => 'Teach German.']);
        $this->from(route('jobs'))->post(route('jobs.apply', $job), [
            'first_name' => 'Applicant',
            'last_name' => 'Example',
            'email' => 'applicant@example.com',
            'message' => 'I would like to apply.',
            'cv' => UploadedFile::fake()->create('resume.txt', 1, 'text/plain'),
        ])->assertRedirect()->assertSessionHasErrorsIn('job_'.$job->id, ['cv']);

        $this->post('/jobs/999999/apply')->assertNotFound();
        $this->assertDatabaseCount('job_applications', 0);
    }

    public function test_application_rejects_a_cv_larger_than_five_megabytes(): void
    {
        $job = JobListing::create(['title' => 'Tutor', 'description' => 'Teach German.']);
        $this->from(route('jobs'))->post(route('jobs.apply', $job), [
            'first_name' => 'Applicant',
            'last_name' => 'Example',
            'email' => 'applicant@example.com',
            'message' => 'I would like to apply.',
            'cv' => UploadedFile::fake()->create('resume.pdf', 5121, 'application/pdf'),
        ])->assertRedirect()->assertSessionHasErrorsIn('job_'.$job->id, ['cv']);

        $this->assertDatabaseCount('job_applications', 0);
    }

    public function test_failed_notification_reports_that_the_application_was_saved(): void
    {
        $job = JobListing::create(['title' => 'Tutor', 'description' => 'Teach German.']);
        Mail::shouldReceive('to')->twice()->andThrow(new \RuntimeException('Mail transport failed.'));

        $this->post(route('jobs.apply', $job), [
            'first_name' => 'Applicant',
            'last_name' => 'Example',
            'email' => 'applicant@example.com',
            'message' => 'I would like to apply.',
            'cv' => UploadedFile::fake()->createWithContent('resume.pdf', '%PDF-1.4 test document'),
        ])->assertRedirect(route('jobs').'#job-'.$job->id)
            ->assertSessionHas('application_notification_failed')
            ->assertSessionMissing('application_success');

        $application = JobApplication::firstOrFail();
        Storage::disk('local')->assertExists($application->cv_path);
        $this->get(route('jobs'))->assertSee('Your application was saved, but we could not notify our team.');
    }

    public function test_first_and_last_names_are_required(): void
    {
        $job = JobListing::create(['title' => 'Tutor', 'description' => 'Teach German.']);
        $this->from(route('jobs'))->post(route('jobs.apply', $job), [
            'email' => 'applicant@example.com',
            'message' => 'I would like to apply.',
            'cv' => UploadedFile::fake()->createWithContent('resume.pdf', '%PDF-1.4 test document'),
        ])->assertRedirect()->assertSessionHasErrorsIn('job_'.$job->id, ['first_name', 'last_name']);

        Mail::assertNothingSent();
        $this->assertDatabaseCount('job_applications', 0);
    }
}
