<?php

namespace Tests\Feature;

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

        $this->get(route('jobs'))
            ->assertOk()
            ->assertSee('Open positions')
            ->assertSee('No positions listed yet')
            ->assertSee(route('team'))
            ->assertSee(route('subscribe'))
            ->assertSee('https://embed.tawk.to/6b3661879c45964393cc251f/1kb66pudb');
    }

    public function test_jobs_page_is_localized(): void
    {
        $this->withSession(['locale' => 'de'])
            ->get(route('jobs'))
            ->assertOk()
            ->assertSee('Offene Stellen')
            ->assertSee('Noch keine Stellen ausgeschrieben');
    }
}
