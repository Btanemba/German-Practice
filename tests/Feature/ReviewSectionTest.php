<?php

namespace Tests\Feature;

use App\Models\Review;
use Tests\TestCase;

class ReviewSectionTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $migration = require database_path('migrations/2025_01_17_000000_create_reviews_table.php');
        $migration->up();
    }

    public function test_review_form_is_initially_collapsed_and_can_be_submitted(): void
    {
        $html = view('components.home-reviews')->render();
        $document = new \DOMDocument();
        $previous = libxml_use_internal_errors(true);
        try {
            $document->loadHTML('<?xml encoding="UTF-8">'.$html);
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
        }
        $xpath = new \DOMXPath($document);

        $this->assertSame(1, $xpath->query('//details[@id="review_compose" and not(@open)]/summary')->length);
        $this->assertSame(1, $xpath->query('//details[@id="review_compose"]//form[@id="review_form"]')->length);
        $this->assertSame(1, $xpath->query('//button[@id="reviews_more" and @hidden and @aria-expanded="false"]')->length);

        $this->postJson(route('review.store'), [
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'email' => 'jane@example.com',
            'review_text' => 'A wonderful learning experience.',
        ])->assertOk()->assertJson(['success' => true]);

        $this->assertFalse(Review::firstOrFail()->is_approved);
        $this->getJson(route('review.approved'))->assertOk()->assertExactJson([]);
    }

    public function test_all_approved_reviews_are_returned_in_newest_first_order(): void
    {
        for ($i = 1; $i <= 12; $i++) {
            Review::forceCreate([
                'first_name' => 'Reviewer '.$i,
                'last_name' => 'Example',
                'email' => 'reviewer'.$i.'@example.com',
                'review_text' => 'A review of the lessons.',
                'is_approved' => true,
                'created_at' => now()->subDays(12 - $i),
            ]);
        }

        Review::create([
            'first_name' => 'Pending',
            'last_name' => 'Example',
            'email' => 'pending@example.com',
            'review_text' => 'A review awaiting approval.',
            'is_approved' => false,
        ]);

        $response = $this->getJson(route('review.approved'))->assertOk()->assertJsonCount(12);
        $this->assertSame('Reviewer 12', $response->json('0.first_name'));
        $this->assertSame('Reviewer 1', $response->json('11.first_name'));
        $response->assertJsonMissing(['first_name' => 'Pending']);
    }
}
