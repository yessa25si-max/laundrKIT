@extends('guest.layouts.app')

@section('title', 'Atur Password Akun - LaundrKIT')

@section('content')
<div class="auth-container">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-5">
                <div class="auth-card">
                    <div class="auth-icon-badge">
                        <i class="fa-solid {{ $isValid ? 'fa-shield-halved' : 'fa-clock' }}"></i>
                    </div>

                    <div class="text-center mb-4">
                        <h3 class="fw-bold text-dark mb-1">
                            {{ $isValid ? 'Atur Password Akun' : 'Link Tidak Valid / Kedaluwarsa' }}
                        </h3>
                        <p class="text-muted small mb-0">
                            @if ($isValid)
                                Halo <strong>{{ $user->name }}</strong>, silakan buat password baru untuk akun <strong>{{ $email }}</strong>.
                            @else
                                {{ $errorReason }}
                            @endif
                        </p>
                    </div>

                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-3 d-flex align-items-center" role="alert">
                            <i class="fa-solid fa-triangle-exclamation me-2 fs-5 text-danger"></i>
                            <div>{{ session('error') }}</div>
                            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-3 d-flex align-items-center" role="alert">
                            <i class="fa-solid fa-circle-check me-2 fs-5 text-success"></i>
                            <div>{{ session('success') }}</div>
                            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if ($isValid)
                        <form action="{{ route('password.setup.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="token" value="{{ $token }}">
                            <input type="hidden" name="email" value="{{ $email }}">

                            <div class="mb-3">
                                <label for="display_email" class="form-label">
                                    <i class="fa-solid fa-envelope me-1 text-danger"></i> Email Akun
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-solid fa-at"></i></span>
                                    <input type="email"
                                           id="display_email"
                                           class="form-control form-control-guest bg-light"
                                           value="{{ $email }}"
                                           readonly>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">
                                    <i class="fa-solid fa-key me-1 text-danger"></i> Password Baru
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                                    <input type="password"
                                           name="password"
                                           id="password"
                                           class="form-control form-control-guest @error('password') is-invalid @enderror"
                                           placeholder="Minimal 6 karakter"
                                           required
                                           autofocus>
                                    @error('password')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="password_confirmation" class="form-label">
                                    <i class="fa-solid fa-shield-halved me-1 text-danger"></i> Konfirmasi Password
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-solid fa-check-double"></i></span>
                                    <input type="password"
                                           name="password_confirmation"
                                           id="password_confirmation"
                                           class="form-control form-control-guest @error('password_confirmation') is-invalid @enderror"
                                           placeholder="Ulangi password baru Anda"
                                           required>
                                    @error('password_confirmation')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="d-grid mb-3">
                                <button type="submit" class="btn-brand-primary btn-lg">
                                    <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Password
                                </button>
                            </div>
                        </form>
                    @else
                        <div class="alert alert-warning border-0 shadow-sm mb-4 small">
                            <i class="fa-solid fa-circle-info me-1"></i>
                            Masukkan alamat email yang Anda daftarkan untuk menerima link pengaturan password yang baru.
                        </div>

                        <form action="{{ route('password.setup.resend') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="resend_email" class="form-label">
                                    <i class="fa-solid fa-envelope me-1 text-danger"></i> Email Terdaftar
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-solid fa-at"></i></span>
                                    <input type="email"
                                           name="email"
                                           id="resend_email"
                                           class="form-control form-control-guest @error('email') is-invalid @enderror"
                                           value="{{ old('email', $email) }}"
                                           placeholder="contoh: nama@email.com"
                                           required>
                                    @error('email')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="d-grid mb-3">
                                <button type="submit" class="btn-brand-primary btn-lg">
                                    <i class="fa-solid fa-paper-plane me-1"></i> Kirim Ulang Link Atur Password
                                </button>
                            </div>
                        </form>
                    @endif

                    <div class="text-center pt-2">
                        <a href="{{ route('login') }}" class="text-danger fw-bold small text-decoration-none">
                            <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Halaman Login
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
