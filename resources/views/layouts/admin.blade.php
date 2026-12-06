@php
    $activeAdminNav = $activeAdminNav ?? 'dashboard';
    $toast = session('toast');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin StudioKu — Studio Positif')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/studioku.css') }}">
</head>
<body>
<div class="admin-shell">
    <aside class="admin-sidebar">
        <a href="{{ route('admin.dashboard') }}" class="brand-link">
            <img src="{{ asset('icons/audio-lines-lg.svg') }}" alt="" width="28" height="28" class="admin-nav-item__icon">
            <span class="brand-text">Studio Positif</span>
        </a>

        <p class="admin-sidebar__section-label">RUANG ADMIN</p>

        <nav class="admin-sidebar__links" aria-label="Menu Admin">
            <a href="{{ route('admin.dashboard') }}" class="admin-nav-item {{ $activeAdminNav === 'dashboard' ? 'is-active' : '' }}">
                <img src="{{ asset($activeAdminNav === 'dashboard' ? 'icons/layout-dashboard.svg' : 'icons/layout-dashboard-dark.svg') }}" alt="" width="20" height="20" class="admin-nav-item__icon">
                <span class="admin-nav-item__text">Dashboard</span>
            </a>
            <a href="{{ route('admin.studios.index') }}" class="admin-nav-item {{ $activeAdminNav === 'studios' ? 'is-active' : '' }}">
                <img src="{{ asset('icons/door-open.svg') }}" alt="" width="20" height="20" class="admin-nav-item__icon">
                <span class="admin-nav-item__text">Data Studio</span>
            </a>
            <a href="{{ route('admin.schedule.index') }}" class="admin-nav-item {{ $activeAdminNav === 'schedule' ? 'is-active' : '' }}">
                <img src="{{ asset('icons/calendar-days.svg') }}" alt="" width="20" height="20" class="admin-nav-item__icon">
                <span class="admin-nav-item__text">Jadwal &amp; Ketersediaan</span>
            </a>
            <a href="{{ route('admin.reservations.index') }}" class="admin-nav-item {{ $activeAdminNav === 'reservations' ? 'is-active' : '' }}">
                <img src="{{ asset('icons/clipboard-list.svg') }}" alt="" width="20" height="20" class="admin-nav-item__icon">
                <span class="admin-nav-item__text">Reservasi</span>
            </a>
            <a href="{{ route('admin.inventory.index') }}" class="admin-nav-item {{ $activeAdminNav === 'inventory' ? 'is-active' : '' }}">
                <img src="{{ asset('icons/guitar.svg') }}" alt="" width="20" height="20" class="admin-nav-item__icon">
                <span class="admin-nav-item__text">Inventaris Alat</span>
            </a>
            <a href="{{ route('admin.reports.index') }}" class="admin-nav-item {{ $activeAdminNav === 'reports' ? 'is-active' : '' }}">
                <img src="{{ asset('icons/wrench.svg') }}" alt="" width="20" height="20" class="admin-nav-item__icon">
                <span class="admin-nav-item__text">Laporan Kerusakan</span>
            </a>
        </nav>

        <div class="admin-sidebar__session">
            <div class="admin-sidebar__user">
                <p>Admin StudioKu</p>
                <p>admin@studioku.id</p>
            </div>
            <form action="{{ route('home') }}" method="GET">
                <button type="submit" class="admin-sidebar__logout">
                    <img src="{{ asset('icons/log-out-20.svg') }}" alt="" width="20" height="20">
                    <span class="admin-sidebar__logout-text">Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <div class="admin-main">
        <header class="admin-appbar">
            <div class="admin-appbar__left">
                <button type="button" class="mobile-menu-btn" data-drawer-open="admin-mobile-drawer" aria-label="Buka menu admin">
                    <img src="{{ asset('icons/menu-20.svg') }}" alt="" width="20" height="20">
                </button>
                <span class="admin-appbar__crumb">Workspace / @yield('workspace', 'Dashboard')</span>
            </div>
            <div class="admin-appbar__right">
                <img src="{{ asset('icons/bell.svg') }}" alt="" width="20" height="20">
                <button type="button" class="avatar-trigger" data-dropdown-trigger="admin-account-menu">
                    <span style="font-size:13px;color:#000000;">Admin StudioKu &nbsp;▾</span>
                </button>
                <div id="admin-account-menu" class="account-dropdown" role="menu">
                    <div class="account-dropdown__header">
                        <p class="account-dropdown__name">Admin StudioKu</p>
                        <p class="account-dropdown__email">admin@studioku.id</p>
                    </div>
                    <a href="{{ route('home') }}" class="account-dropdown__item">
                        <img src="{{ asset('icons/house.svg') }}" alt="" width="20" height="20">
                        <span>Lihat Situs Pelanggan</span>
                    </a>
                    <a href="{{ route('login') }}" class="account-dropdown__item">
                        <img src="{{ asset('icons/log-out-20.svg') }}" alt="" width="20" height="20">
                        <span>Logout</span>
                    </a>
                </div>
            </div>
        </header>

        @if($toast)
            <div class="toast-stack" aria-live="polite">
                <div class="toast-card">
                    <img src="{{ asset($toast['icon'] ?? 'icons/check-20.svg') }}" alt="" width="20" height="20">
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

        <main class="admin-page-content">
            @yield('content')
        </main>

        <footer class="footer-compact">
            © 2026 StudioKu · Panel pengelolaan studio
        </footer>
    </div>
</div>

<!-- Admin Mobile Drawer -->
<div id="admin-mobile-drawer" class="mobile-drawer" aria-hidden="true">
    <div class="mobile-drawer__panel">
        <div style="display:flex;align-items:center;justify-content:space-between;">
            <span style="font-size:24px;font-weight:700;">StudioKu / Admin</span>
            <button type="button" class="modal-close" data-drawer-close="admin-mobile-drawer" aria-label="Tutup menu">
                <img src="{{ asset('icons/x-20.svg') }}" alt="" width="20" height="20">
            </button>
        </div>
        <p style="font-size:12px;color:#686868;">Admin StudioKu · admin@studioku.id</p>

        <a href="{{ route('admin.dashboard') }}" class="mobile-drawer__item mobile-drawer__item--admin {{ $activeAdminNav === 'dashboard' ? 'is-active' : '' }}">
            <img src="{{ asset($activeAdminNav === 'dashboard' ? 'icons/layout-dashboard.svg' : 'icons/layout-dashboard-dark.svg') }}" alt="" width="20" height="20">
            <span>Dashboard</span>
        </a>
        <a href="{{ route('admin.studios.index') }}" class="mobile-drawer__item mobile-drawer__item--admin {{ $activeAdminNav === 'studios' ? 'is-active' : '' }}">
            <img src="{{ asset('icons/door-open.svg') }}" alt="" width="20" height="20">
            <span>Data Studio</span>
        </a>
        <a href="{{ route('admin.schedule.index') }}" class="mobile-drawer__item mobile-drawer__item--admin {{ $activeAdminNav === 'schedule' ? 'is-active' : '' }}">
            <img src="{{ asset('icons/calendar-days.svg') }}" alt="" width="20" height="20">
            <span>Jadwal &amp; Ketersediaan</span>
        </a>
        <a href="{{ route('admin.reservations.index') }}" class="mobile-drawer__item mobile-drawer__item--admin {{ $activeAdminNav === 'reservations' ? 'is-active' : '' }}">
            <img src="{{ asset('icons/clipboard-list.svg') }}" alt="" width="20" height="20">
            <span>Reservasi</span>
        </a>
        <a href="{{ route('admin.inventory.index') }}" class="mobile-drawer__item mobile-drawer__item--admin {{ $activeAdminNav === 'inventory' ? 'is-active' : '' }}">
            <img src="{{ asset('icons/guitar.svg') }}" alt="" width="20" height="20">
            <span>Inventaris Alat</span>
        </a>
        <a href="{{ route('admin.reports.index') }}" class="mobile-drawer__item mobile-drawer__item--admin {{ $activeAdminNav === 'reports' ? 'is-active' : '' }}">
            <img src="{{ asset('icons/wrench.svg') }}" alt="" width="20" height="20">
            <span>Laporan Kerusakan</span>
        </a>

        <a href="{{ route('home') }}" class="btn btn--secondary btn--lg btn--block" style="margin-top:auto;">
            <span>Logout</span>
            <img src="{{ asset('icons/log-out-16.svg') }}" alt="" width="16" height="16">
        </a>
    </div>
</div>

<!-- Admin Mobile Bottom Navigation -->
<nav class="mobile-bottom-nav" aria-label="Navigasi admin bawah">
    <a href="{{ route('admin.dashboard') }}" class="mobile-bottom-nav__item {{ $activeAdminNav === 'dashboard' ? 'is-active' : '' }}">
        <img src="{{ asset('icons/layout-dashboard-dark.svg') }}" alt="" width="20" height="20">
        <span>Dashboard</span>
    </a>
    <a href="{{ route('admin.schedule.index') }}" class="mobile-bottom-nav__item {{ $activeAdminNav === 'schedule' ? 'is-active' : '' }}">
        <img src="{{ asset('icons/calendar-days.svg') }}" alt="" width="20" height="20">
        <span>Jadwal</span>
    </a>
    <a href="{{ route('admin.reservations.index') }}" class="mobile-bottom-nav__item {{ $activeAdminNav === 'reservations' ? 'is-active' : '' }}">
        <img src="{{ asset('icons/clipboard-list.svg') }}" alt="" width="20" height="20">
        <span>Reservasi</span>
    </a>
    <button type="button" class="mobile-bottom-nav__item" style="background:transparent;border:0;cursor:pointer;" data-drawer-open="admin-mobile-drawer">
        <img src="{{ asset('icons/menu-20.svg') }}" alt="" width="20" height="20">
        <span>Lainnya</span>
    </button>
</nav>

<script src="{{ asset('js/studioku.js') }}"></script>
@stack('scripts')
</body>
</html>
