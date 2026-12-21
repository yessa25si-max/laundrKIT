@extends(auth()->user()->isAdmin() ? 'admin.layouts.app' : 'guest.layouts.app')

@section('title', 'Profil Saya - Foto Profil')
@section('page_title', 'Profil & Foto Profil')

@section('content')
<div class="{{ auth()->user()->isAdmin() ? '' : 'container py-5' }}">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h3 class="fw-bold mb-1 text-dark">Pengaturan Profil & Foto Profil</h3>
            <p class="text-muted small mb-0">Perbarui informasi akun dan foto profil Anda (Single File Upload).</p>
        </div>
        <div>
            <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('home') }}" class="btn btn-outline-secondary">
                <i class="fa-solid fa-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 text-center h-100 bg-white">
                <div class="mb-3">
                    @if($user->profile_image_url)
                        <img id="profilePreview"
                             src="{{ $user->profile_image_url }}"
                             alt="Foto Profil {{ $user->name }}"
                             class="rounded-circle object-fit-cover border shadow-sm"
                             style="width: 132px; height: 132px;">
                    @else
                        <div id="profilePlaceholder"
                             class="rounded-circle bg-light border text-danger d-inline-flex align-items-center justify-content-center fw-bold shadow-sm"
                             style="width: 132px; height: 132px; font-size: 3rem;">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <img id="profilePreview"
                             src=""
                             alt="Preview Foto Profil"
                             class="rounded-circle object-fit-cover border shadow-sm d-none"
                             style="width: 132px; height: 132px;">
                    @endif
                </div>
                <h5 class="fw-bold text-dark mb-1">{{ $user->name }}</h5>
                <p class="text-muted small mb-2">{{ $user->email }}</p>
                <div>
                    <span class="badge {{ $user->isAdmin() ? 'bg-danger' : 'bg-primary-subtle text-primary border border-primary-subtle' }} px-3 py-2 rounded-pill">
                        <i class="fa-solid {{ $user->isAdmin() ? 'fa-shield-halved' : 'fa-user' }} me-1"></i> Role: {{ $user->role }}
                    </span>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                <h5 class="fw-bold text-dark mb-3 border-bottom pb-2">
                    <i class="fa-solid fa-camera text-danger me-2"></i>Update Profil & Foto
                </h5>

                <form action="{{ route('profile.update') }}"
                method="POST"
                enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text"
                                   class="form-control @error('name') is-invalid @enderror"
                                   id="name"
                                   name="name"
                                   value="{{ old('name', $user->name) }}"
                                   required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label fw-semibold">Alamat Email <span class="text-danger">*</span></label>
                            <input type="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   id="email"
                                   name="email"
                                   value="{{ old('email', $user->email) }}"
                                   required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="profile_image" class="form-label fw-semibold">Foto Profil Baru</label>
                            <input type="file"
                                   class="form-control @error('profile_image') is-invalid @enderror"
                                   id="profile_image"
                                   name="profile_image"
                                   accept="image/jpeg,image/png,image/webp">
                            @error('profile_image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text text-muted">
                                Format yang didukung: JPG, JPEG, PNG, atau WEBP. Ukuran maksimal 2 MB.
                            </div>
                        </div>

                        @if($user->profile_image)
                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="1" id="remove_profile_image" name="remove_profile_image">
                                    <label class="form-check-label text-danger small fw-semibold" for="remove_profile_image">
                                        Hapus foto profil tersimpan saat ini
                                    </label>
                                </div>
                            </div>
                        @endif

                        <div class="col-12 pt-3 border-top d-flex justify-content-end gap-2">
                            <button type="submit" class="btn btn-danger px-4 fw-semibold">
                                <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Perubahan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('profile_image')?.addEventListener('change', function (event) {
        const file = event.target.files[0];
        if (!file) {
            return;
        }
        const preview = document.getElementById('profilePreview');
        const placeholder = document.getElementById('profilePlaceholder');
        const reader = new FileReader();
        reader.onload = function (e) {
            if (preview) {
                preview.src = e.target.result;
                preview.classList.remove('d-none');
            }
            if (placeholder) {
                placeholder.classList.add('d-none');
            }
        };
        reader.readAsDataURL(file);
    });
</script>
@endpush
