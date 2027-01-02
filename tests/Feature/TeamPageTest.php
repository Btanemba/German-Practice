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

    public function test_german_level_page_is_localized(): void
    {
        foreach ([
            'en' => ['Test German Level', 'The German level test is coming soon.'],
            'de' => ['Deutschkenntnisse testen', 'Der Deutschtest kommt bald.'],
        ] as $locale => [$heading, $message]) {
            $this->withSession(['locale' => $locale])->get(route('test-german-level'))
                ->assertOk()
                ->assertViewIs('test-german-level')
                ->assertSee('<h1>'.$heading.'</h1>', false)
                ->assertSee($message);
        }
    }
}
