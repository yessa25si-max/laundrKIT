<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\PasswordSetupService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PasswordSetupController extends Controller
{
    public function __construct(
        private readonly PasswordSetupService $passwordSetupService,
    ) {}

    /**
     * Tampilkan halaman untuk membuat / mengatur password melalui link token email.
     */
    public function showSetupForm(Request $request, string $token): View
    {
        $email = Str::lower(trim((string) $request->query('email', '')));
        $verification = $this->passwordSetupService->verifyToken($email, $token);

        return view('guest.setup-password', [
            'token' => $token,
            'email' => $email,
            'isValid' => $verification['valid'],
            'errorReason' => $verification['reason'],
            'user' => $verification['user'],
        ]);
    }

    /**
     * Simpan password baru yang diatur pengguna dari halaman setup password.
     */
    public function storePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'string', 'email', 'max:255', 'exists:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'token.required' => 'Token pengaturan password tidak ditemukan.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.exists' => 'Akun dengan email tersebut tidak ditemukan.',
            'password.required' => 'Kolom Password wajib diisi.',
            'password.min' => 'Password minimal terdiri dari 6 karakter.',
            'password.confirmed' => 'Konfirmasi Password tidak cocok.',
        ]);

        $verification = $this->passwordSetupService->verifyToken(
            $validated['email'],
            $validated['token'],
        );

        if (! $verification['valid'] || ! $verification['user'] || ! $verification['record']) {
            return redirect()->route('password.setup.form', [
                'token' => $validated['token'],
                'email' => $validated['email'],
            ])->with('error', $verification['reason'] ?? 'Link pengaturan password tidak valid.');
        }

        $user = $verification['user'];
        $user->forceFill([
            'password' => Hash::make($validated['password']),
            'email_verified_at' => $user->email_verified_at ?: now(),
        ])->save();

        DB::table('password_setup_tokens')
            ->where('id', $verification['record']->id)
            ->update([
                'used_at' => now(),
                'updated_at' => now(),
            ]);

        return redirect()->route('login')
            ->with('success', "Password untuk akun {$user->email} berhasil dibuat! Silakan login menggunakan email dan password Anda.");
    }

    /**
     * Kirim ulang link pengaturan password ke email pengguna.
     */
    public function resendLink(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255', 'exists:users,email'],
        ], [
            'email.required' => 'Masukkan alamat email yang terdaftar.',
            'email.email' => 'Format email tidak valid.',
            'email.exists' => 'Email tersebut belum terdaftar di sistem LaundrKIT.',
        ]);

        $user = User::where('email', Str::lower(trim($validated['email'])))->firstOrFail();
        $result = $this->passwordSetupService->sendSetupLink($user);

        if ($result['sent']) {
            return redirect()->route('login')
                ->with('success', "Link pengaturan password baru berhasil dikirim ke {$user->email} (berlaku 60 menit).");
        }

        return back()
            ->withInput($request->only('email'))
            ->with('error', "Gagal mengirim email ke {$user->email}. Pastikan konfigurasi SMTP pada .env sudah benar.");
    }
}
