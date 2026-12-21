<!-- Top Bar Informasi Publik -->
<div class="py-2 text-white small" style="background: linear-gradient(90deg, #D95F91 0%, #B83267 100%);">
    <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div class="d-flex align-items-center gap-3">
            <span><i class="fa-solid fa-phone me-1"></i> (08) 728 256 266</span>
            <span class="d-none d-md-inline"><i class="fa-solid fa-envelope me-1"></i> info@laundrkit.id</span>
            <span class="d-none d-lg-inline"><i class="fa-solid fa-clock me-1"></i> Buka: 07.00 - 21.00 WIB</span>
        </div>
        <div class="d-flex align-items-center gap-3">
            <span class="fw-semibold"><i class="fa-solid fa-sparkles me-1"></i> Layanan Laundry Modern & Higienis</span>
        </div>
    </div>
</div>

<!-- Guest Navigation Partial View -->
<nav class="navbar navbar-expand-lg guest-navbar sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">
            <img src="{{ asset('assets-admin/assets/img/logo/logo.png') }}" alt="LaundryKIT Logo" onerror="this.onerror=null; this.src='{{ asset('logo.png') }}';">
            <span>Laundr<strong style="color: #B83267;">KIT</strong></span>
        </a>

        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#guestNavbarNav" aria-controls="guestNavbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="guestNavbarNav">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">
                        <i class="fa-solid fa-house me-1"></i> Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/#tracking') }}">
                        <i class="fa-solid fa-receipt me-1"></i> Tracking Status
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/#testimoni') }}">
                        <i class="fa-solid fa-star me-1"></i> Testimoni
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('layanan.*') ? 'active' : '' }}" href="{{ route('layanan.index') }}">
                        <i class="fa-solid fa-jug-detergent me-1"></i> Layanan Cuci
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('pelanggan.*') ? 'active' : '' }}" href="{{ route('pelanggan.index') }}">
                        <i class="fa-solid fa-users me-1"></i> Pelanggan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('barang.*') ? 'active' : '' }}" href="{{ route('barang.index') }}">
                        <i class="fa-solid fa-boxes-stacked me-1"></i> Perlengkapan
                    </a>
                </li>
                @auth
                    @if(Auth::user()->isAdmin())
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.*') || request()->is('admin*') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                                <i class="fa-solid fa-gauge me-1"></i> Admin Panel
                            </a>
                        </li>
                    @endif
                @endauth
            </ul>

            <div class="d-flex align-items-center gap-2 flex-wrap">
                @auth
                    <!-- Tampilan Name Role di Header Sesuai Perintah Tugas -->
                    <span class="badge {{ Auth::user()->role === 'Admin' ? 'bg-danger text-white' : 'bg-primary-subtle text-primary border border-primary-subtle' }} px-2 py-1">
                        <i class="fa-solid {{ Auth::user()->role === 'Admin' ? 'fa-shield-halved' : 'fa-user' }} me-1"></i> Role: {{ Auth::user()->role ?? 'Pelanggan' }}
                    </span>

                    <div class="dropdown">
                        <button class="btn btn-brand-outline dropdown-toggle btn-sm d-inline-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            @if(Auth::user()->profile_image_url)
                                <img src="{{ Auth::user()->profile_image_url }}" alt="Foto {{ Auth::user()->name }}" class="rounded-circle object-fit-cover" style="width: 22px; height: 22px;">
                            @else
                                <i class="fa-solid fa-circle-user"></i>
                            @endif
                            <span>{{ Auth::user()->name }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                            <li class="px-3 py-2 bg-light border-bottom">
                                <div class="fw-bold small text-dark">{{ Auth::user()->name }}</div>
                                <div class="text-muted small" style="font-size: 0.75rem;">{{ Auth::user()->email }}</div>
                                <span class="badge bg-secondary mt-1">Role: {{ Auth::user()->role ?? 'Pelanggan' }}</span>
                            </li>
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="fa-solid fa-camera me-2 text-danger"></i> Profil & Foto</a></li>
                            @if(Auth::user()->isAdmin())
                                <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-gauge me-2 text-primary"></i> Dashboard Admin</a></li>
                                <li><hr class="dropdown-divider"></li>
                            @else
                                <li><hr class="dropdown-divider"></li>
                            @endif
                            <li>
                                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger"><i class="fa-solid fa-right-from-bracket me-2"></i> Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <a href="{{ url('/auth') }}" class="btn btn-brand-outline btn-sm {{ request()->is('auth') || request()->is('login') ? 'active' : '' }}">
                        <i class="fa-solid fa-right-to-bracket me-1"></i> Login (/auth)
                    </a>
                    <a href="{{ url('/register') }}" class="btn btn-brand-primary btn-sm {{ request()->is('register') ? 'active' : '' }}">
                        <i class="fa-solid fa-user-plus me-1"></i> Register (/register)
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>

