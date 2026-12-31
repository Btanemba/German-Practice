<?php

namespace Tests\Feature;

use Tests\TestCase;

class TeamPageTest extends TestCase
{
    public function test_team_page_preserves_profiles_navigation_and_shared_footer(): void
    {
        $this->get(route('team'))
            ->assertOk()
            ->assertSee('Our Team')
            ->assertSee('Tamara Terbul')
            ->assertSee('Benedict Anemba')
            ->assertSee('Our mission')
            ->assertSee(asset('images/wifey.jpg'))
            ->assertSee(asset('images/Ben.jpg'))
            ->assertSee(route('language.switch', 'de'))
            ->assertSee(route('subscribe'))
            ->assertSee('https://embed.tawk.to/6b3661879c45964393cc251f/1kb66pudb');
    }

    public function test_team_page_content_is_localized(): void
    {
        $response = $this->withSession(['locale' => 'de'])
            ->get(route('team'))
            ->assertOk()
            ->assertSee('Unser Team')
            ->assertSee('Unsere Mission');

        $this->assertMatchesRegularExpression('/aria-label="Deutsch"\s+aria-current="true"/', $response->getContent());
    }

    public function test_shared_navigation_shows_the_german_test_levels(): void
    {
        $this->get(route('team'))->assertOk()
            ->assertSee('Test German Level')
            ->assertSee(asset('js/german-level-menu.js'))
            ->assertSeeInOrder(['A1</span>', 'A2</span>', 'B1</span>', 'B2</span>', 'C1</span>', 'C2</span>'], false);

        $this->withSession(['locale' => 'de'])->get(route('team'))->assertOk()
            ->assertSee('Deutschkenntnisse testen');
    }
}
