<?php

namespace Tests\Feature;

use App\Models\JobListing;
use App\Models\User;
use Tests\TestCase;

class JobListingAdminUiTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        (require database_path('migrations/0001_01_01_000000_create_users_table.php'))->up();
        (require database_path('migrations/2026_12_31_000000_create_job_listings_and_applications_tables.php'))->up();
        (require database_path('migrations/2027_01_01_000001_add_salary_currency_to_job_listings.php'))->up();
        $this->actingAs(User::factory()->create(), 'backpack');
    }

    public function test_list_keeps_job_actions_and_loads_styles(): void
    {
        JobListing::create(['title' => 'Tutor', 'description' => 'Teach German.']);
        $this->get('/admin/job-listing')->assertOk()
            ->assertSee('styles/admin-crud-list.css')
            ->assertSee('styles/admin-job-listings.css')
            ->assertSee('Add job listing');
        $this->post('/admin/job-listing/search')->assertOk()
            ->assertSee('Tutor')->assertSee('Edit')->assertSee('Delete');
    }

    public function test_create_form_keeps_all_listing_fields(): void
    {
        $this->get('/admin/job-listing/create')->assertOk()
            ->assertSee('styles/admin-job-listings.css')
            ->assertSee('Add job listing')
            ->assertSee('name="title"', false)
            ->assertSee('name="description"', false)
            ->assertSee('name="requirements"', false)
            ->assertSee('name="location"', false)
            ->assertSee('name="employment_type"', false)
            ->assertSee('name="salary"', false)
            ->assertSee('name="application_deadline"', false);
    }

    public function test_edit_form_keeps_existing_listing_values(): void
    {
        $job = JobListing::create([
            'title' => 'Tutor',
            'description' => 'Teach German.',
            'salary' => 'EUR 30 per hour',
        ]);
        $this->get('/admin/job-listing/'.$job->id.'/edit')->assertOk()
            ->assertSee('styles/admin-job-listings.css')
            ->assertSee('Edit job listing')
            ->assertSee('Tutor')
            ->assertSee('EUR 30 per hour');
    }
}
