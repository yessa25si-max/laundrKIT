<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PasswordSetupController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TestimoniController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// ==========================================
// SOAL 1: TAMPILAN GUEST DENGAN PARTIAL VIEW
// ==========================================

// 1. Halaman Home ( / )
Route::get('/', [GuestController::class, 'home'])->name('home');
Route::get('/home', [GuestController::class, 'home']);
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// ==========================================
// SOAL 2: ROUTE & CONTROLLER FORM LOGIN
// ==========================================
// Menampilkan form login (GET)
Route::get('/auth', [LoginController::class, 'showLoginForm'])->name('login');
Route::get('/login', [LoginController::class, 'showLoginForm']);

// Menangani form login dengan logika sederhana (POST):
// - Jika username dan password sama -> Dashboard Admin
// - Jika salah -> Kembali ke Login dengan Alert
Route::post('/auth', [LoginController::class, 'login'])->name('login.process');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/authenticate', [LoginController::class, 'login'])->name('login.authenticate');

// Google OAuth 2.0 Authentication
Route::get('/auth/google', [GoogleAuthController::class, 'redirectToGoogle'])->name('auth.google.redirect');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');

// ==========================================
// HALAMAN REGISTER, ATUR PASSWORD & LOGOUT
// ==========================================

// Halaman Register ( /register )
Route::get('/register', [GuestController::class, 'register'])->name('register');
Route::post('/register', [GuestController::class, 'storeRegister'])->name('register.store');

// Pengaturan Password via Token Link Email Registrasi
Route::get('/setup-password/{token}', [PasswordSetupController::class, 'showSetupForm'])->name('password.setup.form');
Route::post('/setup-password', [PasswordSetupController::class, 'storePassword'])->name('password.setup.store');
Route::post('/setup-password/resend', [PasswordSetupController::class, 'resendLink'])->name('password.setup.resend');

// ==========================================
// HALAMAN LUPA PASSWORD (RESET PASSWORD)
// ==========================================
Route::get('/forgot-password', [LoginController::class, 'showForgotPasswordForm'])->name('password.request');
Route::get('/lupa-password', [LoginController::class, 'showForgotPasswordForm']);
Route::post('/forgot-password', [LoginController::class, 'resetPassword'])->name('password.update');
Route::post('/lupa-password', [LoginController::class, 'resetPassword']);

// Logout Pengguna
Route::match(['get', 'post'], '/logout', [LoginController::class, 'logout'])->name('logout');

// Profil & Update Foto Profil Pengguna (Single File Upload)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

// ==========================================
// TAMPILAN ADMIN & CRUD MASTER DATA
// ==========================================

// Halaman Admin Dashboard dilindungi dengan Authorization Role Middleware (Hanya role Admin)
Route::middleware(['role:Admin'])->group(function () {
    Route::get('/admin-home', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
    Route::get('/admin/home', [AdminController::class, 'index']);
    Route::get('/admin/dashboard', [AdminController::class, 'index']);
    Route::get('/adminhome', [AdminController::class, 'index']);

    // Modul CRUD User (Pengguna) Lengkap
    Route::resource('user', UserController::class);
    Route::resource('users', UserController::class);
});

// 3 Modul Master Data (Tanpa Relasi) dengan CRUD Lengkap
Route::resource('pelanggan', PelangganController::class);
Route::resource('layanan', LayananController::class);
Route::resource('barang', BarangController::class);

// 2 Modul CRUD Baru Sesuai Arahan Tugas:
// 1. Modul Transaksi (Menggunakan Eloquent ORM & Berelasi dengan Pelanggan & Layanan)
Route::resource('transaksi', TransaksiController::class);

// 2. Modul Testimoni (Menggunakan Query Builder DB::table & Berelasi dengan Pelanggan, Layanan, dan Transaksi)
Route::resource('testimoni', TestimoniController::class);
