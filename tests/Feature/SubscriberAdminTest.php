<?php

namespace Tests\Feature;

use App\Models\Subscriber;
use App\Models\User;
use Tests\TestCase;

class SubscriberAdminTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        (require database_path('migrations/0001_01_01_000000_create_users_table.php'))->up();
        (require database_path('migrations/2025_10_17_171758_create_subscribers_table.php'))->up();
    }

    public function test_subscriber_list_preserves_newsletter_status_and_delete_actions(): void
    {
        Subscriber::create(['email' => 'active@example.com', 'subscribed' => true]);
        Subscriber::create(['email' => 'inactive@example.com', 'subscribed' => false]);
        $this->actingAs(User::factory()->create(), 'backpack');

        $this->get('/admin/subscriber')->assertOk()
            ->assertSee('<main class="container-fluid">', false)
            ->assertSee('styles/admin-crud-list.css')
            ->assertSee('styles/admin-crud-header.css')
            ->assertSee('styles/admin-subscribers.css')
            ->assertSee('Manage your newsletter audience and subscriptions.')
            ->assertSee('datatable_info_stack')
            ->assertSee(route('admin.newsletter.form'))
            ->assertSee('Send Newsletter');

        $this->post('/admin/subscriber/search')->assertOk()
            ->assertSee('active@example.com')
            ->assertSee('inactive@example.com')
            ->assertSee('Active')->assertSee('Unsubscribed')
            ->assertSee('Delete')->assertDontSee('Preview')->assertDontSee('Edit');
    }
}
