<?php

namespace App\Services;

use App\Mail\PasswordSetupMail;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class PasswordSetupService
{
    /**
     * Buat token aman berbatas waktu dan kirimkan email link pengaturan password ke pengguna.
     *
     * @return array{sent: bool, token: string, expires_at: Carbon, error: ?string}
     */
    public function sendSetupLink(User $user, int $expiresInMinutes = 60): array
    {
        $plainToken = Str::random(64);
        $expiresAt = now()->addMinutes($expiresInMinutes);
        $email = Str::lower(trim($user->email));

        // Hapus token lama yang belum terpakai agar hanya link terbaru yang aktif
        DB::table('password_setup_tokens')
            ->where('email', $email)
            ->whereNull('used_at')
            ->delete();

        DB::table('password_setup_tokens')->insert([
            'email' => $email,
            'token' => hash('sha256', $plainToken),
            'expires_at' => $expiresAt,
            'used_at' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $setupUrl = route('password.setup.form', ['token' => $plainToken]).'?email='.urlencode($email);

        try {
            Mail::to($email)->send(new PasswordSetupMail($user, $setupUrl, $expiresInMinutes));

            return [
                'sent' => true,
                'token' => $plainToken,
                'expires_at' => $expiresAt,
                'error' => null,
            ];
        } catch (\Throwable $e) {
            Log::error('Gagal mengirim email pengaturan password', [
                'email' => $email,
                'message' => $e->getMessage(),
            ]);

            return [
                'sent' => false,
                'token' => $plainToken,
                'expires_at' => $expiresAt,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Verifikasi token dan masa berlaku dari database.
     *
     * @return array{valid: bool, reason: ?string, record: ?object, user: ?User}
     */
    public function verifyToken(string $email, string $plainToken): array
    {
        $normalizedEmail = Str::lower(trim($email));

        if ($normalizedEmail === '' || $plainToken === '') {
            return [
                'valid' => false,
                'reason' => 'Parameter email atau token tidak lengkap.',
                'record' => null,
                'user' => null,
            ];
        }

        $user = User::where('email', $normalizedEmail)->first();
        if (! $user) {
            return [
                'valid' => false,
                'reason' => 'Akun pengguna dengan email tersebut tidak ditemukan.',
                'record' => null,
                'user' => null,
            ];
        }

        $hashedToken = hash('sha256', $plainToken);

        $record = DB::table('password_setup_tokens')
            ->where('email', $normalizedEmail)
            ->where('token', $hashedToken)
            ->orderByDesc('id')
            ->first();

        if (! $record) {
            return [
                'valid' => false,
                'reason' => 'Token pengaturan password tidak valid atau tidak dikenali.',
                'record' => null,
                'user' => $user,
            ];
        }

        if ($record->used_at !== null) {
            return [
                'valid' => false,
                'reason' => 'Link pengaturan password ini sudah pernah digunakan.',
                'record' => $record,
                'user' => $user,
            ];
        }

        if (now()->greaterThan(Carbon::parse($record->expires_at))) {
            return [
                'valid' => false,
                'reason' => 'Link pengaturan password sudah kedaluwarsa. Silakan kirim ulang link baru.',
                'record' => $record,
                'user' => $user,
            ];
        }

        return [
            'valid' => true,
            'reason' => null,
            'record' => $record,
            'user' => $user,
        ];
    }
}
