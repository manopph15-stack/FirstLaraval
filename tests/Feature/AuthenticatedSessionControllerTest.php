<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticatedSessionControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_is_available_to_guests(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertViewIs('auth.login');
    }

    public function test_valid_credentials_authenticate_user_and_redirect_to_intended_page(): void
    {
        $user = User::factory()->create();

        $this->get(route('students.index'))->assertRedirectToRoute('login');

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ])
            ->assertRedirectToRoute('students.index');

        $this->assertAuthenticatedAs($user);
    }

    public function test_invalid_credentials_return_an_error_and_leave_user_as_guest(): void
    {
        $user = User::factory()->create();

        $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => $user->email,
                'password' => 'incorrect-password',
            ])
            ->assertRedirectBackWithErrors([
                'email' => 'อีเมลหรือรหัสผ่านไม่ถูกต้อง',
            ]);

        $this->assertGuest();
    }

    public function test_missing_credentials_return_validation_errors(): void
    {
        $this->from(route('login'))
            ->post(route('login.store'))
            ->assertRedirectBackWithErrors([
                'email' => 'The email field is required.',
                'password' => 'The password field is required.',
            ]);
    }

    public function test_logout_invalidates_the_authenticated_session(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirectToRoute('home');

        $this->assertGuest();
    }

    public function test_login_attempts_are_limited_per_email_and_ip(): void
    {
        $user = User::factory()->create();
        $credentials = [
            'email' => $user->email,
            'password' => 'incorrect-password',
        ];

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('login.store'), $credentials)->assertRedirect();
        }

        $this->post(route('login.store'), $credentials)->assertTooManyRequests();
    }
}
