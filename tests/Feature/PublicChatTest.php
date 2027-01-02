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

        foreach (['/', route('team'), route('jobs'), route('community-guidelines'), route('community.register'), route('practice-materials.index'), route('test-german-level'), route('game-quest')] as $url) {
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

    public function test_home_navigation_links_directly_to_german_level_test(): void
    {
        foreach (['en' => 'Test German Level', 'de' => 'Deutschkenntnisse testen'] as $locale => $label) {
            $response = $this->withSession(['locale' => $locale])->get('/')->assertOk();
            $this->assertSame(1, preg_match('/<nav class="main_nav_contaner">.*?<\\/nav>/s', $response->getContent(), $navigation));
            $this->assertStringContainsString('href="'.route('test-german-level').'"', $navigation[0]);
            $this->assertStringContainsString($label, $navigation[0]);
            $this->assertStringNotContainsString('<details', $navigation[0]);
        }
    }

    public function test_shared_navigation_omits_the_marked_links(): void
    {
        foreach (['team', 'jobs', 'community-guidelines', 'test-german-level'] as $page) {
            $response = $this->get(route($page))->assertOk();
            $this->assertSame(1, preg_match('/<nav class="public-navigation".*?<\\/nav>/s', $response->getContent(), $navigation));
            $this->assertStringContainsString('href="'.route('team').'"', $navigation[0]);
            foreach (['jobs', 'community-guidelines', 'test-german-level'] as $removed) {
                $this->assertStringNotContainsString('href="'.route($removed).'"', $navigation[0]);
            }
        }
    }

    public function test_home_navigation_links_to_the_localized_game_quest_page(): void
    {
        foreach (['en' => 'Game Quest is coming soon.', 'de' => 'Game Quest kommt bald.'] as $locale => $message) {
            $response = $this->withSession(['locale' => $locale])->get('/')->assertOk();
            $this->assertSame(1, preg_match('/<nav class="main_nav_contaner">.*?<\\/nav>/s', $response->getContent(), $navigation));
            $this->assertStringContainsString('href="'.route('game-quest').'"', $navigation[0]);
            $this->assertStringContainsString('>Game Quest</a>', $navigation[0]);

            $this->withSession(['locale' => $locale])->get(route('game-quest'))
                ->assertOk()
                ->assertViewIs('game-quest')
                ->assertSee('<h1>Game Quest</h1>', false)
                ->assertSee($message);
        }
    }
}
