<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PublicChatTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->date('event_date');
        });
        Schema::create('class_schedules', function (Blueprint $table) {
            $table->id();
            $table->string('level');
        });
        Schema::create('practice_materials', function (Blueprint $table) {
            $table->id();
            $table->string('title');
        });
        $migration = require database_path('migrations/2026_12_31_000000_create_job_listings_and_applications_tables.php');
        $migration->up();
    }

    public function test_old_chat_widget_and_routes_are_removed(): void
    {
        $this->get('/')->assertOk()->assertDontSee('id="chatWidget"', false);
        $this->get(route('community.register'))->assertOk()->assertDontSee('id="chatWidget"', false);
        $this->assertStringNotContainsString('nav-chat', view('vendor.backpack.ui.inc.menu_items')->render());

        $prefix = trim(config('backpack.base.route_prefix', 'admin'), '/');
        foreach (Route::getRoutes() as $route) {
            $this->assertFalse(
                str_starts_with($route->uri(), 'chat/') || str_starts_with($route->uri(), $prefix.'/chat-message'),
                'Unexpected chat route: '.$route->uri()
            );
        }
    }

    public function test_tawk_embed_appears_once_on_each_public_page(): void
    {
        $embedUrl = 'https://embed.tawk.to/6b3661879c45964393cc251f/1kb66pudb';

        foreach (['/', route('team'), route('jobs'), route('community-guidelines'), route('community.register'), route('practice-materials.index')] as $url) {
            $response = $this->get($url)->assertOk();
            $this->assertSame(1, substr_count($response->getContent(), $embedUrl), $url);
        }

        $this->assertStringNotContainsString($embedUrl, view('vendor.backpack.ui.inc.menu_items')->render());
    }

    public function test_home_navigation_links_to_jobs_in_both_languages(): void
    {
        foreach (['en', 'de'] as $locale) {
            $response = $this->withSession(['locale' => $locale])->get('/')->assertOk();
            $this->assertSame(1, preg_match('/<nav class="main_nav_contaner">.*?<\/nav>/s', $response->getContent(), $navigation));
            $this->assertStringContainsString('href="'.route('jobs').'"', $navigation[0]);
            $this->assertStringContainsString('>Jobs</a>', $navigation[0]);
        }
    }

    public function test_home_navigation_shows_all_german_test_levels(): void
    {
        $response = $this->get('/')->assertOk()
            ->assertSee('Test German Level')
            ->assertSee(asset('styles/german-level-menu.css'))
            ->assertSee(asset('js/german-level-menu.js'));

        $this->assertSame(1, preg_match('/<details class="german-level-menu">.*?<\\/details>/s', $response->getContent(), $menu));
        foreach (['A1', 'A2', 'B1', 'B2', 'C1', 'C2'] as $level) {
            $this->assertStringContainsString('>'.$level.'</span>', $menu[0]);
        }
        $this->assertStringNotContainsString('<a ', $menu[0]);
    }
}
