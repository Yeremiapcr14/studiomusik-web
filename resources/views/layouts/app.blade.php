<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Studio Positif')</title>

    {{-- Font Inter --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Tailwind lewat CDN (tanpa npm) --}}
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#d4d4bd] text-[#1b2a41] antialiased" style="font-family: 'Inter', sans-serif;">

    {{-- ===== NAVBAR ===== --}}
    @php
        // [label, url, apakah menu ini sedang aktif?]
        $nav = [
            ['Beranda',         route('home'),          request()->routeIs('home')],
            ['Studio',          route('studios.index'), request()->routeIs('studios.*')],
            ['Kalender',        '#',                    false],
            ['Reservasi Saya',  '#',                    false],
            ['Lapor Kerusakan', '#',                    false],
        ];
    @endphp

    <header class="bg-white">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-6 py-3">
            <a href="{{ route('home') }}" class="flex items-center gap-2 text-sm font-extrabold">
                {{-- Ikon logo (batang audio) --}}
                <svg width="18" height="18" viewBox="0 0 18 18" fill="none" stroke="#0f1f3d" stroke-width="1.8" stroke-linecap="round">
                    <path d="M2 7v4M5.5 4v10M9 2v14M12.5 5v8M16 7.5v3"/>
                </svg>
                Studio Positif
            </a>

            <nav class="hidden items-center gap-7 text-[11px] md:flex">
                @foreach ($nav as [$label, $url, $active])
                    <a href="{{ $url }}" class="{{ $active ? 'font-bold text-[#0f1f3d]' : 'text-gray-500 hover:text-[#0f1f3d]' }}">{{ $label }}</a>
                @endforeach
            </nav>

            <div class="flex items-center gap-2 text-[11px] font-semibold">
                <a href="#" class="rounded-full border border-[#0f1f3d] px-4 py-1.5 hover:bg-gray-50">Login</a>
                <a href="#" class="rounded-full bg-[#0f1f3d] px-4 py-1.5 text-white hover:bg-[#1b2f57]">Daftar</a>
            </div>
        </div>
    </header>

    {{-- Isi halaman --}}
    <main class="mx-auto max-w-6xl px-6 py-8">
        @yield('content')
    </main>

    {{-- ===== FOOTER ===== --}}
    {{-- Halaman yang memakai @section('simple_footer', true) akan mendapat footer sederhana --}}
    @hasSection('simple_footer')
        <footer class="pb-8 pt-2 text-center text-[11px] text-gray-500">
            © {{ date('Y') }} StudioKu · Bantuan: halo@studioku.id
        </footer>
    @else
        <footer class="bg-white">
            <div class="mx-auto grid max-w-6xl gap-8 px-6 py-8 text-xs md:grid-cols-3">
                <div>
                    <p class="text-sm font-bold">StudioKu</p>
                    <p class="mt-2 max-w-xs text-gray-500">Ruang latihan musik yang nyaman. Tentukan studio, pilih jadwal, dan datang untuk bermain.</p>
                </div>
                <div>
                    <p class="font-semibold">Jelajahi</p>
                    <ul class="mt-2 space-y-1 text-gray-500">
                        <li><a href="{{ route('home') }}#cari" class="hover:text-[#0f1f3d]">Reservasi</a></li>
                        <li><a href="{{ route('studios.index') }}" class="hover:text-[#0f1f3d]">Studio</a></li>
                        <li>Kalender</li>
                        <li>Reservasi Saya</li>
                        <li>Lapor Kerusakan</li>
                    </ul>
                </div>
                <div>
                    <p class="font-semibold">Hubungi Kami</p>
                    <ul class="mt-2 space-y-1 text-gray-500">
                        <li>Jl. Merdeka No. 12, Bandung</li>
                        <li>(022) 0000 0000 · halo@studioku.id</li>
                    </ul>
                </div>
            </div>
            <div class="mx-auto max-w-6xl border-t border-gray-100 px-6 py-3 text-[11px] text-gray-400">
                © {{ date('Y') }} StudioKu. Semua hak dilindungi.
            </div>
        </footer>
    @endif
</body>
</html>
