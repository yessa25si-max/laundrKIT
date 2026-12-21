<header class="top-navbar">
    <div class="d-flex align-items-center gap-2">
        <span class="text-muted small">Panel Pengelolaan:</span>
        <span class="fw-semibold text-dark">@yield('page_title', 'Admin Panel')</span>
    </div>
    <div class="d-flex align-items-center gap-3">
        <div class="text-end d-none d-sm-block">
            <div class="fw-bold text-dark small">{{ Auth::user()->name ?? 'Administrator' }}</div>
            <span class="badge bg-danger-subtle text-danger border border-danger-subtle" style="font-size: 0.72rem;">
                <i class="fa-solid fa-shield-halved me-1"></i> Role: {{ Auth::user()->role ?? 'Admin' }}
            </span>
        </div>
        <div class="dropdown">
            <button class="btn p-0 border-0" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                @if(Auth::user()?->profile_image_url)
                    <img src="{{ Auth::user()->profile_image_url }}" alt="Foto {{ Auth::user()->name }}" class="rounded-circle object-fit-cover border shadow-sm" style="width: 40px; height: 40px;">
                @else
                    <div class="rounded-circle bg-danger text-white d-flex align-items-center justify-content-center fw-bold shadow-sm" style="width: 40px; height: 40px;">
                        {{ substr(Auth::user()->name ?? 'A', 0, 1) }}
                    </div>
                @endif
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                <li class="px-3 py-2 bg-light border-bottom">
                    <div class="fw-bold small">{{ Auth::user()->name ?? 'Administrator' }}</div>
                    <div class="text-muted small" style="font-size: 0.75rem;">Role: {{ Auth::user()->role ?? 'Admin' }}</div>
                </li>
                @auth
                    <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="fa-solid fa-camera me-2 text-danger"></i> Profil & Foto</a></li>
                @endauth
                <li><a class="dropdown-item" href="{{ url('/') }}" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-primary"></i> Halaman Depan</a></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger"><i class="fa-solid fa-right-from-bracket me-2"></i> Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>
