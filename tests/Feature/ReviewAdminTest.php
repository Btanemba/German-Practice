<?php

namespace Tests\Feature;

use App\Models\Review;
use App\Models\User;
use Tests\TestCase;

class ReviewAdminTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        (require database_path('migrations/0001_01_01_000000_create_users_table.php'))->up();
        (require database_path('migrations/2025_01_17_000000_create_reviews_table.php'))->up();
        $this->actingAs(User::factory()->create(), 'backpack');
    }

    public function test_list_displays_approval_statuses_and_existing_actions(): void
    {
        $this->makeReview(false);
        $this->makeReview(true);

        $this->get('/admin/review')->assertOk()
            ->assertSee('styles/admin-crud-list.css')
            ->assertSee('styles/admin-reviews.css')
            ->assertSee('data-responsive-table="0"', false)
            ->assertSee('scrollX: true', false)
            ->assertSee('datatable_info_stack');

        $this->post('/admin/review/search')->assertOk()
            ->assertSee('review-status--approved')->assertSee('Approved')
            ->assertSee('review-status--pending')->assertSee('Pending')
            ->assertDontSee('dtr-control')
            ->assertSee('Edit')->assertSee('Delete');
    }

    public function test_edit_still_saves_the_review_and_approval_status(): void
    {
        $review = $this->makeReview(false);
        $this->get('/admin/review/'.$review->id.'/edit')->assertOk()
            ->assertSee('styles/admin-reviews.css')
            ->assertSee('Edit review')
            ->assertSee('name="review_text"', false)
            ->assertSee('name="is_approved"', false);

        $this->put('/admin/review/'.$review->id, [
            'id' => $review->id,
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'email' => 'jane@example.com',
            'review_text' => 'A wonderful learning experience.',
            'is_approved' => 1,
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->assertTrue($review->fresh()->is_approved);
    }

    private function makeReview(bool $approved): Review
    {
        return Review::create([
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'email' => 'jane@example.com',
            'review_text' => 'A wonderful learning experience.',
            'is_approved' => $approved,
        ]);
    }
}
