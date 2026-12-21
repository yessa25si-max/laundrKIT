<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GoogleOAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_displays_login_with_google_button(): void
    {
        $response = $this->get(route('login'));

        $response->assertStatus(200);
        $response->assertSee('Login With Google');
        $response->assertSee(route('auth.google.redirect'), false);
    }

    public function test_google_redirect_fails_gracefully_when_credentials_are_missing(): void
    {
        Config::set('services.google.client_id', null);
        Config::set('services.google.client_secret', null);

        $response = $this->get(route('auth.google.redirect'));

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('error');
    }

    public function test_google_redirect_sends_user_to_google_oauth_consent_screen(): void
    {
        Config::set('services.google.client_id', 'test-google-client-id');
        Config::set('services.google.client_secret', 'test-google-secret');
        Config::set('services.google.redirect', 'http://localhost:8000/auth/google/callback');

        $response = $this->get(route('auth.google.redirect'));

        $response->assertRedirect();
        $location = (string) $response->headers->get('Location');

        $this->assertStringStartsWith('https://accounts.google.com/o/oauth2/v2/auth?', $location);
        $this->assertStringContainsString('client_id=test-google-client-id', $location);
        $this->assertStringContainsString('response_type=code', $location);
        $this->assertStringContainsString('scope=openid+email+profile', $location);
        $this->assertNotEmpty(session('google_oauth_state'));
    }

    public function test_google_callback_rejects_invalid_oauth_state(): void
    {
        $response = $this->withSession(['google_oauth_state' => 'expected-state'])
            ->get(route('auth.google.callback', [
                'state' => 'tampered-state',
                'code' => 'auth-code-123',
            ]));

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('error');
        $this->assertGuest();
    }

    public function test_google_callback_handles_access_denied_error(): void
    {
        $response = $this->get(route('auth.google.callback', [
            'error' => 'access_denied',
        ]));

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('error');
        $this->assertGuest();
    }

    public function test_google_callback_creates_and_logs_in_new_pelanggan_user(): void
    {
        Config::set('services.google.client_id', 'test-google-client-id');
        Config::set('services.google.client_secret', 'test-google-secret');
        Config::set('services.google.redirect', 'http://localhost:8000/auth/google/callback');

        Http::preventStrayRequests();
        Http::fake([
            'https://oauth2.googleapis.com/token' => Http::response([
                'access_token' => 'google-access-token-xyz',
                'token_type' => 'Bearer',
            ], 200),
            'https://openidconnect.googleapis.com/v1/userinfo' => Http::response([
                'sub' => '109876543210',
                'name' => 'Nadia Google',
                'email' => 'nadia.google@example.com',
                'email_verified' => true,
                'picture' => 'https://example.com/avatar.jpg',
            ], 200),
        ]);

        $response = $this->withSession(['google_oauth_state' => 'valid-state-token'])
            ->get(route('auth.google.callback', [
                'state' => 'valid-state-token',
                'code' => 'google-auth-code',
            ]));

        $response->assertRedirect(route('home'));
        $response->assertSessionHas('success');
        $this->assertAuthenticated();

        $this->assertDatabaseHas('users', [
            'email' => 'nadia.google@example.com',
            'name' => 'Nadia Google',
            'google_id' => '109876543210',
            'role' => 'Pelanggan',
        ]);
    }

    public function test_google_callback_logs_in_existing_admin_and_preserves_role(): void
    {
        Config::set('services.google.client_id', 'test-google-client-id');
        Config::set('services.google.client_secret', 'test-google-secret');
        Config::set('services.google.redirect', 'http://localhost:8000/auth/google/callback');

        $admin = User::create([
            'name' => 'Admin LaundrKIT',
            'email' => 'admin.oauth@laundrkit.com',
            'password' => Hash::make('secret123'),
            'role' => 'Admin',
        ]);

        Http::preventStrayRequests();
        Http::fake([
            'https://oauth2.googleapis.com/token' => Http::response([
                'access_token' => 'google-admin-token',
            ], 200),
            'https://openidconnect.googleapis.com/v1/userinfo' => Http::response([
                'sub' => '9988776655',
                'name' => 'Admin LaundrKIT',
                'email' => 'admin.oauth@laundrkit.com',
                'email_verified' => true,
                'picture' => 'https://example.com/admin.jpg',
            ], 200),
        ]);

        $response = $this->withSession(['google_oauth_state' => 'admin-state'])
            ->get(route('auth.google.callback', [
                'state' => 'admin-state',
                'code' => 'admin-auth-code',
            ]));

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);

        $admin->refresh();
        $this->assertSame('9988776655', $admin->google_id);
        $this->assertSame('Admin', $admin->role);
    }
}
