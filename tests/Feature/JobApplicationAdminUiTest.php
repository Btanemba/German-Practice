<?php

namespace Tests\Feature;

use App\Mail\JobInterviewInvitation;
use App\Models\JobApplication;
use App\Models\User;
use Illuminate\Mail\PendingMail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Mockery;
use RuntimeException;
use Tests\TestCase;

class JobApplicationAdminUiTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        (require database_path('migrations/0001_01_01_000000_create_users_table.php'))->up();
        (require database_path('migrations/2026_12_31_000000_create_job_listings_and_applications_tables.php'))->up();
        (require database_path('migrations/2027_01_01_000002_add_status_and_interview_to_job_applications.php'))->up();
    }

    public function test_admin_list_keeps_application_actions_and_protected_cv_link(): void
    {
        $application = JobApplication::create([
            'job_title' => 'Tutor',
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'email' => 'jane@example.com',
            'message' => 'I would like to apply.',
            'cv_path' => 'job-applications/example.pdf',
        ]);
        $this->actingAs(User::factory()->create(), 'backpack');

        $this->get('/admin/job-application')->assertOk()
            ->assertSee('styles/admin-crud-list.css')
            ->assertSee('styles/admin-job-applications.css')
            ->assertSee('Review applications and access submitted CVs.');
        $response = $this->post('/admin/job-application/search')->assertOk()
            ->assertSee('Tutor')->assertSee('Jane')->assertSee('Doe')->assertSee('jane@example.com')
            ->assertSee('New')->assertSee('Download CV')->assertSee('Preview')->assertSee('Delete');
        $this->assertStringContainsString(route('admin.job-application.cv', $application), implode('', $response->json('data')[0]));
    }

    public function test_guest_cannot_view_applications(): void
    {
        $this->get('/admin/job-application')->assertRedirect('/admin/login');
    }

    public function test_existing_applications_become_new_when_status_is_added(): void
    {
        $migration = require database_path('migrations/2027_01_01_000002_add_status_and_interview_to_job_applications.php');
        $migration->down();
        $id = DB::table('job_applications')->insertGetId([
            'job_title' => 'Tutor',
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'email' => 'jane@example.com',
            'message' => 'Hello',
            'cv_path' => 'job-applications/example.pdf',
        ]);

        $migration->up();

        $this->assertSame('new', JobApplication::findOrFail($id)->status);
    }

    public function test_admin_manually_changes_status(): void
    {
        $application = $this->application();
        $this->actingAs(User::factory()->create(), 'backpack');

        $this->get(route('job-application.show', $application))->assertOk()
            ->assertSee('Current status:')
            ->assertSee('New')
            ->assertSee('Book interview');
        $this->assertSame('new', $application->fresh()->status);

        foreach (['in_review' => 'In review', 'rejected' => 'Rejected', 'hired' => 'Hired', 'new' => 'New'] as $status => $label) {
            $this->patch(route('admin.job-application.status', $application), ['status' => $status])
                ->assertRedirect(route('job-application.show', $application));
            $this->assertSame($status, $application->fresh()->status);
            $this->get(route('job-application.show', $application))->assertOk()
                ->assertSee('application-status--'.$status, false)
                ->assertSee($label);
        }

        $this->from(route('job-application.show', $application))
            ->patch(route('admin.job-application.status', $application), ['status' => 'interview'])
            ->assertSessionHasErrorsIn('applicationStatus', ['status']);
        $this->assertSame('new', $application->fresh()->status);
    }

    public function test_interview_is_saved_in_utc_and_no_email_is_sent(): void
    {
        Mail::fake();
        $application = $this->application();
        $this->actingAs(User::factory()->create(), 'backpack');

        $this->post(route('admin.job-application.interview', $application), [
            'interview_time' => '2027-01-15T10:30',
            'interview_timezone' => 'Europe/Vienna',
            'interview_details' => 'Video call: https://example.com/meeting',
        ])->assertRedirect(route('job-application.show', $application))
            ->assertSessionHas('application_status_message');

        $application->refresh();
        $this->assertSame('interview', $application->status);
        $this->assertSame('2027-01-15 09:30', $application->interview_at->utc()->format('Y-m-d H:i'));
        $this->assertSame('Europe/Vienna', $application->interview_timezone);
        $this->assertSame('Video call: https://example.com/meeting', $application->interview_details);
        $this->get(route('job-application.show', $application))->assertOk()
            ->assertSee('15 Jan 2027, 10:30 CET')
            ->assertSee('Save without emailing')
            ->assertSee('Save &amp; email applicant', false)
            ->assertSee('Video call: https://example.com/meeting');
        $this->post('/admin/job-application/search')->assertOk()->assertSee('Interview');
        Mail::assertNothingSent();
    }

    public function test_admin_can_save_and_email_the_current_interview_details(): void
    {
        config(['mail.default' => 'smtp']);
        $application = $this->application();
        $this->actingAs(User::factory()->create(), 'backpack');
        $sent = null;
        $mailManager = app('mail.manager');
        $pending = Mockery::mock(PendingMail::class);
        $pending->shouldReceive('send')->once()->withArgs(function ($mail) use (&$sent) {
            $sent = $mail;

            return $mail instanceof JobInterviewInvitation;
        })->andReturn(new \stdClass);
        Mail::shouldReceive('to')->once()->with('jane@example.com')->andReturn($pending);

        $this->post(route('admin.job-application.interview', $application), [
            'interview_action' => 'email',
            'interview_time' => '2027-01-15T10:30',
            'interview_timezone' => 'Europe/Vienna',
            'interview_details' => 'Via video call',
        ])->assertRedirect(route('job-application.show', $application))
            ->assertSessionHas('application_status_message');

        $this->assertSame('interview', $application->fresh()->status);
        $this->assertSame('Via video call', $application->fresh()->interview_details);
        Mail::swap($mailManager);
        $html = $sent->render();
        $this->assertStringContainsString('Jane', $html);
        $this->assertStringContainsString('Tutor', $html);
        $this->assertStringContainsString('15 Jan 2027, 10:30 CET', $html);
        $this->assertStringContainsString('Europe/Vienna', $html);
        $this->assertStringContainsString('Via video call', $html);
        $this->assertTrue($sent->hasReplyTo(config('mail.job_application_notification_address')));
    }

    public function test_failed_email_reports_that_the_interview_was_saved(): void
    {
        config(['mail.default' => 'smtp']);
        $application = $this->application();
        $this->actingAs(User::factory()->create(), 'backpack');
        $pending = Mockery::mock(PendingMail::class);
        $pending->shouldReceive('send')->once()->andThrow(new RuntimeException('Mail transport unavailable'));
        Mail::shouldReceive('to')->once()->with('jane@example.com')->andReturn($pending);

        $this->post(route('admin.job-application.interview', $application), [
            'interview_action' => 'email',
            'interview_time' => '2027-01-15T10:30',
            'interview_timezone' => 'Europe/Vienna',
            'interview_details' => 'Online',
        ])->assertRedirect(route('job-application.show', $application))
            ->assertSessionHas('application_status_error')
            ->assertSessionMissing('application_status_message');

        $this->assertSame('interview', $application->fresh()->status);
        $this->assertSame('Online', $application->fresh()->interview_details);
    }

    public function test_non_delivering_mailer_is_reported_instead_of_claiming_delivery(): void
    {
        config(['mail.default' => 'failover']);
        Mail::fake();
        $application = $this->application();
        $this->actingAs(User::factory()->create(), 'backpack');

        $this->post(route('admin.job-application.interview', $application), [
            'interview_action' => 'email',
            'interview_time' => '2027-01-15T10:30',
            'interview_timezone' => 'Europe/Vienna',
            'interview_details' => 'Online',
        ])->assertSessionHas('application_status_error');

        $this->assertSame('interview', $application->fresh()->status);
        Mail::assertNothingSent();
    }

    public function test_invalid_or_ambiguous_interviews_do_not_change_status(): void
    {
        $application = $this->application();
        $this->actingAs(User::factory()->create(), 'backpack');

        foreach (['2027-03-28T02:30', '2027-10-31T02:30'] as $time) {
            $this->from(route('job-application.show', $application))
                ->post(route('admin.job-application.interview', $application), [
                    'interview_time' => $time,
                    'interview_timezone' => 'Europe/Vienna',
                    'interview_details' => 'Online',
                ])->assertSessionHasErrorsIn('interview', ['interview_time']);
        }

        $this->from(route('job-application.show', $application))
            ->post(route('admin.job-application.interview', $application), [
                'interview_time' => '2027-01-15T10:30',
                'interview_timezone' => 'Invalid/Timezone',
                'interview_details' => '',
            ])->assertSessionHasErrorsIn('interview', ['interview_timezone', 'interview_details']);

        $this->assertSame('new', $application->fresh()->status);
        $this->assertNull($application->fresh()->interview_at);
    }

    public function test_guests_cannot_change_status_or_schedule_interviews(): void
    {
        $application = $this->application();

        $this->patch(route('admin.job-application.status', $application), ['status' => 'rejected'])
            ->assertRedirect('/admin/login');
        $this->post(route('admin.job-application.interview', $application), [
            'interview_time' => '2027-01-15T10:30',
            'interview_timezone' => 'Europe/Vienna',
            'interview_details' => 'Online',
        ])->assertRedirect('/admin/login');
        $this->assertSame('new', $application->fresh()->status);
    }

    private function application(): JobApplication
    {
        return JobApplication::create([
            'job_title' => 'Tutor',
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'email' => 'jane@example.com',
            'message' => 'I would like to apply.',
            'cv_path' => 'job-applications/example.pdf',
        ]);
    }
}
