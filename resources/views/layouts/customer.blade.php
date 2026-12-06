@php
    $activeNav = $activeNav ?? 'home';
    $customer = $customer ?? null;
    $toast = session('toast');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Studio Positif — StudioKu')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/studioku.css') }}">
</head>
<body>
<div class="app-shell">
    <header class="customer-navbar">
        <a href="{{ route('home') }}" class="brand-link">
            <img src="{{ asset('icons/audio-lines.svg') }}" alt="" width="24" height="24">
            <span class="brand-text brand-text--navy">Studio Positif</span>
        </a>

        <nav class="nav-links" aria-label="Navigasi utama">
            <a href="{{ route('home') }}" class="nav-link {{ $activeNav === 'home' ? 'is-active' : '' }}">Beranda</a>
            <a href="{{ route('studios.index') }}" class="nav-link {{ $activeNav === 'studios' ? 'is-active' : '' }}">Studio</a>
            <a href="{{ route('calendar.index') }}" class="nav-link {{ $activeNav === 'calendar' ? 'is-active' : '' }}">Kalender</a>
            <a href="{{ route('reservations.index') }}" class="nav-link {{ $activeNav === 'reservations' ? 'is-active' : '' }}">Reservasi Saya</a>
            <a href="{{ route('damage-reports.index') }}" class="nav-link {{ $activeNav === 'damage-reports' ? 'is-active' : '' }}">Lapor Kerusakan</a>
        </nav>

        <div class="nav-actions">
            @if($customer)
                <button type="button" class="avatar-trigger" data-dropdown-trigger="customer-account-menu" aria-expanded="false">
                    <span class="avatar-circle">{{ $customer['initials'] }}</span>
                    <span class="avatar-name">{{ $customer['name'] }}</span>
                    <img src="{{ asset('icons/chevron-down.svg') }}" alt="" width="16" height="16" class="avatar-chevron">
                </button>
                <div id="customer-account-menu" class="account-dropdown" role="menu">
                    <div class="account-dropdown__header">
                        <p class="account-dropdown__name">{{ $customer['name'] }}</p>
                        <p class="account-dropdown__email">{{ $customer['email'] }}</p>
                    </div>
                    <a href="{{ route('profile.index') }}" class="account-dropdown__item">
                        <img src="{{ asset('icons/user.svg') }}" alt="" width="20" height="20">
                        <span>Profil</span>
                    </a>
                    <a href="{{ route('admin.dashboard') }}" class="account-dropdown__item">
                        <img src="{{ asset('icons/layout-dashboard-dark.svg') }}" alt="" width="20" height="20">
                        <span>Panel Admin</span>
                    </a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="account-dropdown__item">
                            <img src="{{ asset('icons/log-out-20.svg') }}" alt="" width="20" height="20">
                            <span>Logout</span>
                        </button>
                    </form>
                </div>
            @else
                <div class="nav-actions nav-actions--guest">
                    <a href="{{ route('login') }}" class="btn btn--secondary btn--sm">Login</a>
                    <a href="{{ route('register') }}" class="btn btn--primary btn--sm">Daftar</a>
                </div>
            @endif

            <button type="button" class="mobile-menu-btn" data-drawer-open="customer-mobile-drawer" aria-label="Buka menu">
                <img src="{{ asset('icons/menu-24.svg') }}" alt="" width="24" height="24">
            </button>
        </div>
    </header>

    @if($toast)
        <div class="toast-stack" aria-live="polite">
            <div class="toast-card">
                <img src="{{ asset($toast['icon'] ?? 'icons/circle-check-20.svg') }}" alt="" width="20" height="20">
                <div class="toast-card__content">
                    <p class="toast-card__title">{{ $toast['title'] }}</p>
                    <p class="toast-card__desc">{{ $toast['message'] }}</p>
                </div>
                <button type="button" class="modal-close" data-toast-close aria-label="Tutup">
                    <img src="{{ asset('icons/x-16.svg') }}" alt="" width="16" height="16">
                </button>
            </div>
        </div>
    @endif

    <main class="page-content">
        @yield('content')
    </main>

    @hasSection('footer')
        @yield('footer')
    @else
        <footer class="footer-compact">
            © 2026 StudioKu · Bantuan: halo@studioku.id
        </footer>
    @endif
</div>

<!-- Mobile Drawer -->
<div id="customer-mobile-drawer" class="mobile-drawer" aria-hidden="true">
    <div class="mobile-drawer__panel">
        <div style="display:flex;align-items:center;justify-content:space-between;">
            <span style="font-size:22px;font-weight:700;">Menu</span>
            <button type="button" class="modal-close" data-drawer-close="customer-mobile-drawer" aria-label="Tutup menu">
                <img src="{{ asset('icons/x-20.svg') }}" alt="" width="20" height="20">
            </button>
        </div>

        <a href="{{ route('home') }}" class="mobile-drawer__item {{ $activeNav === 'home' ? 'is-active' : '' }}">Beranda</a>
        <a href="{{ route('studios.index') }}" class="mobile-drawer__item {{ $activeNav === 'studios' ? 'is-active' : '' }}">Studio</a>
        <a href="{{ route('calendar.index') }}" class="mobile-drawer__item {{ $activeNav === 'calendar' ? 'is-active' : '' }}">Kalender</a>
        <a href="{{ route('reservations.index') }}" class="mobile-drawer__item {{ $activeNav === 'reservations' ? 'is-active' : '' }}">Reservasi Saya</a>
        <a href="{{ route('damage-reports.index') }}" class="mobile-drawer__item {{ $activeNav === 'damage-reports' ? 'is-active' : '' }}">Lapor Kerusakan</a>

        @if($customer)
            <a href="{{ route('profile.index') }}" class="btn btn--primary btn--lg btn--block">Profil ({{ $customer['initials'] }})</a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn--secondary btn--lg btn--block">Logout</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="btn btn--primary btn--lg btn--block">Login</a>
            <a href="{{ route('register') }}" class="btn btn--secondary btn--lg btn--block">Daftar akun</a>
        @endif
    </div>
</div>

<!-- Mobile Bottom Navigation -->
<nav class="mobile-bottom-nav" aria-label="Navigasi bawah">
    <a href="{{ route('home') }}" class="mobile-bottom-nav__item {{ $activeNav === 'home' ? 'is-active' : '' }}">
        <img src="{{ asset('icons/house.svg') }}" alt="" width="20" height="20">
        <span>Beranda</span>
    </a>
    <a href="{{ route('studios.index') }}" class="mobile-bottom-nav__item {{ $activeNav === 'studios' ? 'is-active' : '' }}">
        <img src="{{ asset('icons/door-open.svg') }}" alt="" width="20" height="20">
        <span>Studio</span>
    </a>
    <a href="{{ route('calendar.index') }}" class="mobile-bottom-nav__item {{ $activeNav === 'calendar' ? 'is-active' : '' }}">
        <img src="{{ asset('icons/calendar-days.svg') }}" alt="" width="20" height="20">
        <span>Kalender</span>
    </a>
    <a href="{{ route('reservations.index') }}" class="mobile-bottom-nav__item {{ $activeNav === 'reservations' ? 'is-active' : '' }}">
        <img src="{{ asset('icons/ticket.svg') }}" alt="" width="20" height="20">
        <span>Reservasi</span>
    </a>
</nav>

<script src="{{ asset('js/studioku.js') }}"></script>
@stack('scripts')
</body>
</html>
