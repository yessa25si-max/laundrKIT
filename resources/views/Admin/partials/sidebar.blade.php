<aside class="sidebar">
    <a href="{{ route('admin.dashboard') }}" class="sidebar-brand d-flex align-items-center justify-content-center py-2 px-3 rounded-3 bg-white mb-3 text-decoration-none shadow-sm">
        <img src="{{ asset('assets-admin/assets/img/logo/logo.png') }}" alt="laundryKIT" style="height: 36px; width: auto; object-fit: contain;">
    </a>

    <!-- Informasi Akun & Tampilan Name Role di Sidebar Sesuai Perintah Tugas -->
    <div class="p-2 mb-3 rounded-3 bg-white bg-opacity-10 text-white border border-white border-opacity-10">
        <div class="d-flex align-items-center gap-2">
            @if(Auth::user()?->profile_image_url)
                <img src="{{ Auth::user()->profile_image_url }}" alt="Foto {{ Auth::user()->name }}" class="rounded-circle object-fit-cover border shadow-sm" style="width: 36px; height: 36px; min-width: 36px;">
            @else
                <div class="rounded-circle bg-danger text-white d-flex align-items-center justify-content-center fw-bold shadow-sm" style="width: 36px; height: 36px; min-width: 36px;">
                    {{ substr(Auth::user()->name ?? 'A', 0, 1) }}
                </div>
            @endif
            <div class="overflow-hidden">
                <div class="fw-bold text-white small text-truncate">{{ Auth::user()->name ?? 'Administrator' }}</div>
                <span class="badge bg-warning text-dark font-monospace" style="font-size: 0.7rem;">
                    <i class="fa-solid fa-shield-halved me-1"></i> Role: {{ Auth::user()->role ?? 'Admin' }}
                </span>
            </div>
        </div>
    </div>

    <ul class="sidebar-nav">
        <li class="nav-category">Navigasi Utama</li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.dashboard') || request()->is('admin') || request()->is('admin-home') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                <i class="fa-solid fa-gauge"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <li class="nav-category">Manajemen Akun</li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('user.*') || request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('user.index') }}">
                <i class="fa-solid fa-user-shield"></i>
                <span>Data Pengguna (User)</span>
            </a>
        </li>

        <li class="nav-category">Transaksi & Ulasan (2 CRUD Baru)</li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('transaksi.*') ? 'active' : '' }}" href="{{ route('transaksi.index') }}">
                <i class="fa-solid fa-receipt"></i>
                <span>Data Transaksi (Eloquent)</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('testimoni.*') ? 'active' : '' }}" href="{{ route('testimoni.index') }}">
                <i class="fa-solid fa-comments"></i>
                <span>Data Testimoni (Query Builder)</span>
            </a>
        </li>

        <li class="nav-category">Master Data Laundry</li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('pelanggan.*') ? 'active' : '' }}" href="{{ route('pelanggan.index') }}">
                <i class="fa-solid fa-users"></i>
                <span>Data Pelanggan</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('layanan.*') ? 'active' : '' }}" href="{{ route('layanan.index') }}">
                <i class="fa-solid fa-jug-detergent"></i>
                <span>Data Layanan Cuci</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('barang.*') ? 'active' : '' }}" href="{{ route('barang.index') }}">
                <i class="fa-solid fa-boxes-stacked"></i>
                <span>Data Perlengkapan</span>
            </a>
        </li>

        <li class="nav-category">Website Publik</li>
        <li class="nav-item">
            <a class="nav-link" href="{{ url('/') }}" target="_blank">
                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                <span>Halaman Depan</span>
            </a>
        </li>
    </ul>

    <div class="pt-3 border-top border-secondary text-secondary small d-flex justify-content-between align-items-center">
        <div>
            <i class="fa-regular fa-circle-check text-success me-1"></i> Role: <strong class="text-white">{{ Auth::user()->role ?? 'Admin' }}</strong>
        </div>
        <form action="{{ route('logout') }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-link text-danger p-0 text-decoration-none small" title="Keluar">
                <i class="fa-solid fa-right-from-bracket"></i>
            </button>
        </form>
    </div>
</aside>
