@extends('guest.layouts.app')

@section('title', 'Lupa Password - Reset Password Akun LaundrKIT')

@section('content')
<div class="auth-container">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-5">
                <div class="auth-card">
                    <!-- Brand Icon Badge -->
                    <div class="auth-icon-badge">
                        <i class="fa-solid fa-key"></i>
                    </div>

                    <div class="text-center mb-4">
                        <h3 class="fw-bold text-dark mb-1">Lupa Password?</h3>
                        <p class="text-muted small">Masukkan alamat email Anda yang terdaftar dan atur password baru.</p>
                    </div>

                    <!-- Alert Notifikasi Error / Sukses -->
                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-3 d-flex align-items-center" role="alert">
                            <i class="fa-solid fa-triangle-exclamation me-2 fs-5 text-danger"></i>
                            <div><strong>Gagal!</strong> {{ session('error') }}</div>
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

                    <!-- Formulir Reset Password -->
                    <form action="{{ route('password.update') }}" method="POST">
                        @csrf

                        <!-- Inputan 1: Email Terdaftar -->
                        <div class="mb-3">
                            <label for="email" class="form-label">
                                <i class="fa-solid fa-envelope me-1 text-danger"></i> Alamat Email Terdaftar
                            </label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa-solid fa-at"></i></span>
                                <input type="email"
                                       name="email"
                                       id="email"
                                       class="form-control form-control-guest @error('email') is-invalid @enderror"
                                       placeholder="contoh: nama@email.com"
                                       value="{{ old('email') }}"
                                       required
                                       autofocus>
                                @error('email')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Inputan 2: Password Baru -->
                        <div class="mb-3">
                            <label for="password" class="form-label">
                                <i class="fa-solid fa-lock me-1 text-danger"></i> Password Baru
                            </label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa-solid fa-key"></i></span>
                                <input type="password"
                                       name="password"
                                       id="password"
                                       class="form-control form-control-guest @error('password') is-invalid @enderror"
                                       placeholder="Minimal 6 karakter"
                                       required>
                                @error('password')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Inputan 3: Konfirmasi Password Baru -->
                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label">
                                <i class="fa-solid fa-shield-halved me-1 text-danger"></i> Konfirmasi Password Baru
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

                        <!-- Tombol Submit Reset Password -->
                        <div class="d-grid mb-3">
                            <button type="submit" class="btn-brand-primary btn-lg">
                                <i class="fa-solid fa-rotate-left me-1"></i> Simpan Password Baru
                            </button>
                        </div>

                        <!-- Link Kembali ke Login -->
                        <div class="text-center pt-2">
                            <span class="text-muted small">Ingat password Anda?</span>
                            <a href="{{ url('/auth') }}" class="text-danger fw-bold small text-decoration-none ms-1">
                                Kembali ke Halaman Login (/auth)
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
