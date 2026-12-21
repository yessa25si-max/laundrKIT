@extends('guest.layouts.app')

@section('title', 'Login - Masuk ke LaundrKIT')

@section('content')
<div class="auth-container">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-5">
                <div class="auth-card">
                    <!-- Brand Icon Badge -->
                    <div class="auth-icon-badge">
                        <i class="fa-solid fa-lock"></i>
                    </div>

                    <div class="text-center mb-4">
                        <h3 class="fw-bold text-dark mb-1">Masuk ke LaundrKIT</h3>
                        <p class="text-muted small">Silakan masukkan Username dan Password Anda untuk login</p>
                    </div>

                    <!-- Alert Notifikasi Login Error / Sukses -->
                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-3 d-flex align-items-center" role="alert">
                            <i class="fa-solid fa-triangle-exclamation me-2 fs-5 text-danger"></i>
                            <div><strong>Gagal!</strong> {{ session('error') }}</div>
                            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if (session('warning'))
                        <div class="alert alert-warning alert-dismissible fade show border-0 shadow-sm mb-3 d-flex align-items-center" role="alert">
                            <i class="fa-solid fa-circle-exclamation me-2 fs-5 text-warning"></i>
                            <div>{{ session('warning') }}</div>
                            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-3 d-flex align-items-center" role="alert">
                            <i class="fa-solid fa-circle-check me-2 fs-5 text-success"></i>
                            <div><strong>Berhasil!</strong> {{ session('success') }}</div>
                            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <!-- Formulir Login (/auth) -->
                    <form action="{{ url('/auth') }}" method="POST">
                        @csrf

                        <!-- Inputan 1: Username -->
                        <div class="mb-3">
                            <label for="username" class="form-label">
                                <i class="fa-solid fa-user me-1 text-danger"></i> Username
                            </label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                                <input type="text"
                                       name="username"
                                       id="username"
                                       class="form-control form-control-guest @error('username') is-invalid @enderror"
                                       placeholder="Masukkan Username atau Password sama"
                                       value="{{ old('username') }}"
                                       required
                                       autofocus>
                                @error('username')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Inputan 2: Password -->
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label for="password" class="form-label mb-0">
                                    <i class="fa-solid fa-key me-1 text-danger"></i> Password
                                </label>
                            </div>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                                <input type="password"
                                       name="password"
                                       id="password"
                                       class="form-control form-control-guest @error('password') is-invalid @enderror"
                                       placeholder="Masukkan Password"
                                       required>
                                @error('password')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Info Petunjuk Soal 2 -->
                        <div class="p-2 mb-3 bg-light rounded text-muted small border">
                            <i class="fa-solid fa-circle-info text-primary me-1"></i>
                            <strong>Petunjuk Login:</strong> Masukkan <em>Username</em> dan <em>Password</em> yang <strong>sama</strong> (contoh: <code>admin</code> & <code>admin</code>) untuk masuk ke Dashboard Admin.
                        </div>

                        <!-- Remember Me & Forgot Password -->
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                <label class="form-check-label small text-muted" for="remember">
                                    Ingat saya
                                </label>
                            </div>
                            <a href="{{ route('password.request') }}" class="small text-danger text-decoration-none">
                                <i class="fa-solid fa-key me-1"></i> Lupa password?
                            </a>
                        </div>

                        <!-- Tombol Submit Login -->
                        <div class="d-grid mb-3">
                            <button type="submit" class="btn-brand-primary btn-lg">
                                <i class="fa-solid fa-right-to-bracket me-1"></i> Masuk (Login)
                            </button>
                        </div>

                        <!-- Pemisah OAuth -->
                        <div class="d-flex align-items-center my-3">
                            <hr class="flex-grow-1 text-muted">
                            <span class="px-3 text-muted small fw-semibold">ATAU</span>
                            <hr class="flex-grow-1 text-muted">
                        </div>

                        <!-- Tombol Login With Google -->
                        <div class="d-grid mb-3">
                            <a href="{{ route('auth.google.redirect') }}"
                               class="btn btn-outline-dark btn-lg d-flex align-items-center justify-content-center gap-2 fw-semibold"
                               style="border-radius: 10px; border-color: #CBD5E1; background-color: #FFFFFF;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 48 48" aria-hidden="true">
                                    <path fill="#FFC107" d="M43.611 20.083H42V20H24v8h11.303c-1.649 4.657-6.08 8-11.303 8-6.627 0-12-5.373-12-12s5.373-12 12-12c3.059 0 5.842 1.154 7.961 3.039l5.657-5.657C34.046 6.053 29.268 4 24 4 12.955 4 4 12.955 4 24s8.955 20 20 20 20-8.955 20-20c0-1.341-.138-2.65-.389-3.917z"/>
                                    <path fill="#FF3D00" d="m6.306 14.691 6.571 4.819C14.655 15.108 18.961 12 24 12c3.059 0 5.842 1.154 7.961 3.039l5.657-5.657C34.046 6.053 29.268 4 24 4 16.318 4 9.656 8.337 6.306 14.691z"/>
                                    <path fill="#4CAF50" d="M24 44c5.166 0 9.86-1.977 13.409-5.192l-6.19-5.238A11.91 11.91 0 0 1 24 36c-5.202 0-9.619-3.317-11.283-7.946l-6.522 5.025C9.505 39.556 16.227 44 24 44z"/>
                                    <path fill="#1976D2" d="M43.611 20.083H42V20H24v8h11.303a12.04 12.04 0 0 1-4.087 5.571l.003-.002 6.19 5.238C36.971 39.205 44 34 44 24c0-1.341-.138-2.65-.389-3.917z"/>
                                </svg>
                                <span>Login With Google</span>
                            </a>
                        </div>

                        <!-- Link ke Halaman Register -->
                        <div class="text-center pt-2">
                            <span class="text-muted small">Belum memiliki akun?</span>
                            <a href="{{ url('/register') }}" class="text-danger fw-bold small text-decoration-none ms-1">
                                Daftar di sini (/register)
                            </a>
                        </div>
                    </form>
                </div>

                <!-- Link kembali ke Home -->
                <div class="text-center mt-3">
                    <a href="{{ url('/') }}" class="text-muted small text-decoration-none">
                        <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Halaman Utama
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
