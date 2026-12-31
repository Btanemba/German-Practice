<?php

namespace Tests\Feature;

use App\Models\JobListing;
use Tests\TestCase;

class JobsPageTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $migration = require database_path('migrations/2026_12_31_000000_create_job_listings_and_applications_tables.php');
        $migration->up();
    }

    public function test_jobs_page_is_available_from_the_footer(): void
    {
        $team = $this->get(route('team'))->assertOk();
        $this->assertSame(1, preg_match('/<footer\b[^>]*>.*?<\/footer>/s', $team->getContent(), $footer));
        $this->assertStringContainsString('href="'.route('jobs').'"', $footer[0]);

        $jobs = $this->get(route('jobs'))
            ->assertOk()
            ->assertSee('Open positions')
            ->assertSee('No positions listed yet')
            ->assertSee(route('team'))
            ->assertSee(route('subscribe'))
            ->assertSee('class="contactUsBtn"', false)
            ->assertSee('id="contactModal"', false)
            ->assertSee('id="contactForm"', false)
            ->assertSee(route('contact.send'))
            ->assertSee(asset('styles/contact-modal.css'))
            ->assertSee('https://embed.tawk.to/6b3661879c45964393cc251f/1kb66pudb');

        $this->assertSame(1, substr_count($jobs->getContent(), 'id="contactModal"'));
    }

    public function test_jobs_page_is_localized(): void
    {
        $this->withSession(['locale' => 'de'])
            ->get(route('jobs'))
            ->assertOk()
            ->assertSee('Offene Stellen')
            ->assertSee('Noch keine Stellen ausgeschrieben');
    }

    public function test_job_preview_is_short_and_full_details_are_inside_the_expandable_section(): void
    {
        $description = str_repeat('Experience working with learners. ', 15).'END OF DESCRIPTION';
        JobListing::create([
            'title' => 'Tutor',
            'description' => $description,
            'requirements' => 'Teaching experience',
        ]);

        $html = $this->get(route('jobs'))->assertOk()
            ->assertSee('View &amp; apply', false)
            ->assertSee($description)
            ->assertSee('Teaching experience')
            ->getContent();

        $this->assertSame(1, preg_match('/<details class="job-application"[^>]*>\\s*<summary[^>]*>(.*?)<\\/summary>/s', $html, $summary));
        $this->assertStringContainsString('Experience working with learners.', $summary[1]);
        $this->assertStringNotContainsString('END OF DESCRIPTION', $summary[1]);
        $this->assertStringNotContainsString('Teaching experience', $summary[1]);
    }

    public function test_deadline_is_displayed_in_day_month_year_order_for_each_language(): void
    {
        JobListing::create([
            'title' => 'Tutor',
            'description' => 'Teach German.',
            'application_deadline' => '2027-01-30',
        ]);

        $this->get(route('jobs'))->assertOk()
            ->assertSee('<time datetime="2027-01-30">30 January 2027</time>', false);

        $this->withSession(['locale' => 'de'])->get(route('jobs'))->assertOk()
            ->assertSee('<time datetime="2027-01-30">30 Januar 2027</time>', false);
    }
}
