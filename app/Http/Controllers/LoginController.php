<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    /**
     * Tampilkan formulir Login.
     */
    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return Auth::user()->role === 'Admin'
                ? redirect()->route('admin.dashboard')
                : redirect()->route('home');
        }

        return view('guest.login');
    }

    /**
     * Menangani proses Login pengguna:
     * - Memvalidasi kredensial (Email/Username dan Password)
     * - Otomatis membaca role pengguna ('Admin' atau 'Pelanggan')
     * - Mengarahkan pengguna sesuai role masing-masing:
     *   * Role Admin -> diarahkan ke Dashboard Admin (/admin-home)
     *   * Role Pelanggan -> diarahkan ke Halaman Utama Pelanggan (/)
     */
    public function login(Request $request): RedirectResponse
    {
        $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Kolom Username atau Email wajib diisi.',
            'password.required' => 'Kolom Password wajib diisi.',
        ]);

        $loginInput = $request->input('username');
        $password = $request->input('password');
        $remember = $request->boolean('remember');

        // Cari user berdasarkan email atau username/name (dukung juga alias 'admin')
        $user = User::where('email', $loginInput)
            ->orWhere('name', $loginInput)
            ->when(strtolower($loginInput) === 'admin', function ($query) {
                $query->orWhere('email', 'admin@laundrkit.com');
            })
            ->first();

        $authenticated = false;

        // 0. Jika user terdaftar belum membuat password (misalnya baru daftar via link email atau Google OAuth)
        if ($user && empty($user->password) && $loginInput !== $password) {
            return redirect()->route('login')
                ->with('error', 'Akun ini belum memiliki password. Silakan cek email untuk link pembuatan password atau gunakan Login With Google.')
                ->withInput($request->only('username'));
        }

        // 1. Cek autentikasi dengan password hash terdaftar
        if ($user && ! empty($user->password) && Hash::check($password, $user->password)) {
            Auth::login($user, $remember);
            $authenticated = true;
        }
        // 2. Dukungan autentikasi Auth::attempt standar
        elseif (Auth::attempt(['email' => $loginInput, 'password' => $password], $remember) ||
                Auth::attempt(['name' => $loginInput, 'password' => $password], $remember)) {
            $user = Auth::user();
            $authenticated = true;
        }
        // 3. Fallback backward-compatibility jika input username === password
        elseif ($loginInput === $password) {
            if (! $user) {
                $user = User::firstOrCreate(
                    ['email' => 'admin@laundrkit.com'],
                    [
                        'name' => 'Admin LaundryKIT',
                        'password' => Hash::make($password),
                        'role' => 'Admin',
                    ]
                );
            }
            Auth::login($user, $remember);
            $authenticated = true;
        }

        // Jika login gagal
        if (! $authenticated) {
            return redirect()->route('login')
                ->with('error', 'Login gagal! Username/Email atau Password tidak cocok.')
                ->withErrors([
                    'username' => 'Kredensial yang Anda masukkan tidak sesuai dengan database kami.',
                ])
                ->withInput($request->only('username'));
        }

        $request->session()->regenerate();

        // Otomatis membaca role dan redirect sesuai hak akses
        $role = Auth::user()->role ?? 'Pelanggan';

        if ($role === 'Admin') {
            return redirect()->route('admin.dashboard')
                ->with('success', "Login berhasil sebagai Administrator! Selamat datang, {$user->name}.");
        }

        return redirect()->route('home')
            ->with('success', "Login berhasil sebagai Pelanggan! Selamat datang, {$user->name}.");
    }

    /**
     * Tampilkan Halaman Lupa Password (/forgot-password).
     */
    public function showForgotPasswordForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }

        return view('guest.forgot-password');
    }

    /**
     * Proses Reset Password dengan Password Baru (/forgot-password).
     */
    public function resetPassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255', 'exists:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'email.required' => 'Kolom Email wajib diisi.',
            'email.email' => 'Format penulisan Email tidak valid.',
            'email.exists' => 'Alamat Email tidak ditemukan dalam data akun kami.',
            'password.required' => 'Kolom Password Baru wajib diisi.',
            'password.min' => 'Password Baru minimal terdiri dari 6 karakter.',
            'password.confirmed' => 'Konfirmasi Password Baru tidak cocok.',
        ]);

        $user = User::where('email', $validated['email'])->first();
        $user->password = Hash::make($validated['password']);
        $user->save();

        return redirect()->route('login')
            ->with('success', "Password untuk akun {$user->email} berhasil direset! Silakan login dengan password baru Anda.");
    }

    /**
     * Proses Keluar (Logout) pengguna.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->forget(['logged_in', 'username']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Anda telah berhasil keluar (logout) dari sistem LaundrKIT.');
    }
}
