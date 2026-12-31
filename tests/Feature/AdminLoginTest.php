<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class AdminLoginTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        (require database_path('migrations/0001_01_01_000000_create_users_table.php'))->up();
    }

    public function test_login_page_has_the_expected_form_and_recovery_link(): void
    {
        $this->get(route('backpack.auth.login'))
            ->assertOk()
            ->assertSee('styles/admin-login.css')
            ->assertSee('Welcome back')
            ->assertSee('name="_token"', false)
            ->assertSee('name="email"', false)
            ->assertSee('name="password"', false)
            ->assertSee('name="remember"', false)
            ->assertSee(route('backpack.auth.password.reset'));
    }

    public function test_login_errors_are_displayed_and_email_is_retained(): void
    {
        $this->from(route('backpack.auth.login'))->post(route('backpack.auth.login'), [
            'email' => 'user@example.com',
            'password' => '',
        ])->assertRedirect(route('backpack.auth.login'))->assertSessionHasErrors('password');

        $this->get(route('backpack.auth.login'))
            ->assertOk()
            ->assertSee('value="user@example.com"', false)
            ->assertSee('id="admin-login-password-error"', false);
    }

    public function test_valid_credentials_still_sign_in(): void
    {
        $user = User::factory()->create();

        $this->post(route('backpack.auth.login'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect();

        $this->assertAuthenticatedAs($user, 'backpack');
    }
}
