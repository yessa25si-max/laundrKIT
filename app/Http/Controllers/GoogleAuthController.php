<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class GoogleAuthController extends Controller
{
    /**
     * Arahkan pengguna ke halaman persetujuan Google OAuth 2.0.
     */
    public function redirectToGoogle(Request $request): RedirectResponse
    {
        $clientId = config('services.google.client_id');
        $clientSecret = config('services.google.client_secret');

        if (empty($clientId) || empty($clientSecret)) {
            return redirect()->route('login')
                ->with('error', 'Konfigurasi Google OAuth 2.0 (GOOGLE_CLIENT_ID & GOOGLE_CLIENT_SECRET) belum diatur pada file .env.');
        }

        $state = Str::random(40);
        $request->session()->put('google_oauth_state', $state);

        $query = http_build_query([
            'client_id' => $clientId,
            'redirect_uri' => $this->resolveRedirectUri(),
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'state' => $state,
            'access_type' => 'online',
            'prompt' => 'select_account',
        ]);

        return redirect()->away('https://accounts.google.com/o/oauth2/v2/auth?'.$query);
    }

    /**
     * Tangani callback dari Google OAuth 2.0, verifikasi user, dan integrasikan ke Auth Laravel.
     */
    public function handleGoogleCallback(Request $request): RedirectResponse
    {
        if ($request->filled('error')) {
            return redirect()->route('login')
                ->with('error', 'Login dengan Google dibatalkan atau akses ditolak.');
        }

        $expectedState = (string) $request->session()->pull('google_oauth_state', '');
        $incomingState = (string) $request->input('state', '');

        if ($expectedState === '' || ! hash_equals($expectedState, $incomingState)) {
            return redirect()->route('login')
                ->with('error', 'Sesi otentikasi Google tidak valid atau kedaluwarsa. Silakan coba lagi.');
        }

        $code = $request->input('code');
        if (! is_string($code) || $code === '') {
            return redirect()->route('login')
                ->with('error', 'Kode otorisasi Google tidak ditemukan.');
        }

        $clientId = config('services.google.client_id');
        $clientSecret = config('services.google.client_secret');

        if (empty($clientId) || empty($clientSecret)) {
            return redirect()->route('login')
                ->with('error', 'Konfigurasi Google OAuth 2.0 belum lengkap.');
        }

        try {
            $tokenResponse = Http::asForm()
                ->timeout(15)
                ->post('https://oauth2.googleapis.com/token', [
                    'code' => $code,
                    'client_id' => $clientId,
                    'client_secret' => $clientSecret,
                    'redirect_uri' => $this->resolveRedirectUri(),
                    'grant_type' => 'authorization_code',
                ]);

            if ($tokenResponse->failed()) {
                Log::warning('Google OAuth token exchange failed', [
                    'status' => $tokenResponse->status(),
                    'body' => $tokenResponse->body(),
                ]);

                return redirect()->route('login')
                    ->with('error', 'Gagal menukarkan kode otorisasi Google. Pastikan Client ID, Client Secret, dan Redirect URI sudah sesuai.');
            }

            $accessToken = $tokenResponse->json('access_token');
            if (! is_string($accessToken) || $accessToken === '') {
                return redirect()->route('login')
                    ->with('error', 'Access token dari Google tidak ditemukan.');
            }

            $userInfoResponse = Http::withToken($accessToken)
                ->timeout(15)
                ->get('https://openidconnect.googleapis.com/v1/userinfo');

            if ($userInfoResponse->failed()) {
                Log::warning('Google OAuth userinfo fetch failed', [
                    'status' => $userInfoResponse->status(),
                ]);

                return redirect()->route('login')
                    ->with('error', 'Gagal mengambil data profil akun Google Anda.');
            }

            $profile = $userInfoResponse->json();
            $googleId = isset($profile['sub']) ? (string) $profile['sub'] : '';
            $email = isset($profile['email']) ? Str::lower(trim((string) $profile['email'])) : '';
            $name = isset($profile['name']) ? trim((string) $profile['name']) : '';
            $avatar = isset($profile['picture']) ? (string) $profile['picture'] : null;
            $emailVerified = $profile['email_verified'] ?? true;

            if ($googleId === '' || $email === '') {
                return redirect()->route('login')
                    ->with('error', 'Data email atau ID akun Google tidak lengkap.');
            }

            if ($emailVerified === false) {
                return redirect()->route('login')
                    ->with('error', 'Email pada akun Google Anda belum terverifikasi.');
            }

            $user = User::where('google_id', $googleId)
                ->orWhere('email', $email)
                ->first();

            if ($user) {
                $user->forceFill([
                    'google_id' => $user->google_id ?: $googleId,
                    'avatar' => $avatar ?: $user->avatar,
                    'email_verified_at' => $user->email_verified_at ?: now(),
                ])->save();
            } else {
                $user = User::create([
                    'name' => $name !== '' ? $name : Str::before($email, '@'),
                    'email' => $email,
                    'google_id' => $googleId,
                    'avatar' => $avatar,
                    'password' => null,
                    'role' => 'Pelanggan',
                    'email_verified_at' => now(),
                ]);
            }

            Auth::login($user, true);
            $request->session()->regenerate();

            if ($user->role === 'Admin') {
                return redirect()->route('admin.dashboard')
                    ->with('success', "Login Google berhasil sebagai Administrator! Selamat datang, {$user->name}.");
            }

            return redirect()->route('home')
                ->with('success', "Login Google berhasil! Selamat datang di LaundrKIT, {$user->name}.");
        } catch (\Throwable $e) {
            Log::error('Google OAuth callback error', [
                'message' => $e->getMessage(),
            ]);

            return redirect()->route('login')
                ->with('error', 'Terjadi kendala saat menghubungkan ke Google OAuth. Silakan coba beberapa saat lagi.');
        }
    }

    /**
     * Tentukan URL callback penuh untuk Google OAuth 2.0.
     */
    private function resolveRedirectUri(): string
    {
        $configured = (string) config('services.google.redirect');

        if ($configured === '') {
            return route('auth.google.callback');
        }

        if (Str::startsWith($configured, ['http://', 'https://'])) {
            return $configured;
        }

        return url($configured);
    }
}
