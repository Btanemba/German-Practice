<?php

namespace Tests\Feature;

use Tests\TestCase;

class PublicFooterTest extends TestCase
{
    public function test_footer_keeps_newsletter_and_navigation_on_public_pages(): void
    {
        $response = $this->get(route('community.register'))->assertOk()
            ->assertSee(route('subscribe'))
            ->assertSee(route('team'))
            ->assertSee(route('community-guidelines'))
            ->assertSee('id="footer-email"', false)
            ->assertSee('for="footer-email"', false)
            ->assertSee('mailto:sprachraum.connect@gmail.com', false)
            ->assertSee('id="contactModal"', false)
            ->assertSee('class="contactUsBtn"', false);

        $this->assertSame(1, substr_count($response->getContent(), 'id="subscribeForm"'));
        $this->assertSame(1, substr_count($response->getContent(), 'id="contactModal"'));
    }

    public function test_footer_copy_follows_the_selected_language(): void
    {
        $this->withSession(['locale' => 'de'])
            ->get(route('community.register'))
            ->assertOk()
            ->assertSee('Ein bisschen Deutsch für dein Postfach.')
            ->assertSee('Abonnieren');
    }
}
