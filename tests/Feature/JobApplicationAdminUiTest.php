<?php

namespace Tests\Feature;

use App\Models\JobApplication;
use App\Models\User;
use Tests\TestCase;

class JobApplicationAdminUiTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        (require database_path('migrations/0001_01_01_000000_create_users_table.php'))->up();
        (require database_path('migrations/2026_12_31_000000_create_job_listings_and_applications_tables.php'))->up();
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
            ->assertSee('Download CV')->assertSee('Preview')->assertSee('Delete');
        $this->assertStringContainsString(route('admin.job-application.cv', $application), implode('', $response->json('data')[0]));
    }

    public function test_guest_cannot_view_applications(): void
    {
        $this->get('/admin/job-application')->assertRedirect('/admin/login');
    }
}
