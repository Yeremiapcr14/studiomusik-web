@extends('layouts.customer')

@section('title', 'Studio Positif — Beranda')

@section('content')
    <!-- Page Heading -->
    <div class="page-heading">
        <div class="title-group">
            <p class="eyebrow">STUDIO POSITIF</p>
            <h1 class="page-title page-title--navy">Beranda</h1>
            <p class="page-copy">Selamat datang di Studio Positif. Tempat ide musikmu dimulai.</p>
        </div>
    </div>

    <!-- Hero Section Card -->
    <section class="section-card">
        <div class="content-columns">
            <div class="hero-intro">
                <p class="hero-eyebrow">RESERVASI STUDIO MUSIK</p>
                <h2 class="hero-title">Ruang untuk<br>musik terbaikmu.</h2>
                <p class="hero-copy">
                    Pilih studio favorit, temukan waktu yang pas, dan fokus pada karya. Jadwal real-time, reservasi lebih mudah.
                </p>
                <div class="hero-actions">
                    <a href="{{ route('studios.index') }}" class="btn btn--primary btn--lg">
                        <span>Temukan studio</span>
                        <img src="{{ asset('icons/arrow-right-white.svg') }}" alt="" width="16" height="16">
                    </a>
                    <a href="{{ route('calendar.index') }}" class="btn btn--secondary btn--lg">
                        Lihat kalender
                    </a>
                </div>
                <p class="hero-meta">3 studio · Peralatan lengkap · Mulai Rp80.000/jam</p>
            </div>

            <div class="carousel-box"
                 data-carousel
                 data-slides='@json([asset("images/hero-studio.png"), asset("images/studio-a.png"), asset("images/studio-c.png")])'>
                <div class="carousel-stage">
                    <img src="{{ asset('images/hero-studio.png') }}" alt="Ruang Studio Positif" data-carousel-img>
                </div>
                <div class="carousel-controls">
                    <div class="carousel-dots">
                        <button type="button" class="carousel-dot is-active" data-carousel-dot aria-label="Slide 1"></button>
                        <button type="button" class="carousel-dot" data-carousel-dot aria-label="Slide 2"></button>
                        <button type="button" class="carousel-dot" data-carousel-dot aria-label="Slide 3"></button>
                    </div>
                    <div class="carousel-arrows">
                        <button type="button" class="btn btn--secondary btn--sm" data-carousel-prev aria-label="Sebelumnya">←</button>
                        <button type="button" class="btn btn--secondary btn--sm" data-carousel-next aria-label="Berikutnya">→</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Kapan mau latihan? -->
    <section class="section-card">
        <div class="section-heading">
            <h2 class="section-title section-title--navy">Kapan mau latihan?</h2>
            <p class="section-subtitle">Cek ruang dan waktu sebelum merencanakan sesi berikutnya.</p>
        </div>

        <form action="{{ route('calendar.index') }}" method="GET" style="display:flex;flex-direction:column;gap:20px;width:100%;">
            <div class="grid-3">
                <div class="field">
                    <label class="field-label field-label--navy" for="home-studio">Studio</label>
                    <div class="select-wrap">
                        <select id="home-studio" name="studio" class="select-control select-control--warm">
                            <option value="all">Semua studio</option>
                            @foreach($studios as $studio)
                                <option value="{{ $studio['slug'] }}">{{ $studio['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="field">
                    <label class="field-label field-label--navy" for="home-date">Tanggal latihan</label>
                    <div class="select-wrap">
                        <select id="home-date" name="day" class="select-control select-control--warm">
                            <option value="2026-11-02">2 November 2026</option>
                            <option value="2026-11-03">3 November 2026</option>
                            <option value="2026-11-04">4 November 2026</option>
                            <option value="2026-11-05">5 November 2026</option>
                            <option value="2026-11-06">6 November 2026</option>
                        </select>
                    </div>
                </div>

                <div class="field">
                    <label class="field-label field-label--navy" for="home-time">Jam mulai</label>
                    <div class="select-wrap">
                        <select id="home-time" name="start_time" class="select-control select-control--warm">
                            <option value="18.00">18.00 WIB</option>
                            <option value="10.00">10.00 WIB</option>
                            <option value="12.00">12.00 WIB</option>
                            <option value="14.00">14.00 WIB</option>
                            <option value="16.00">16.00 WIB</option>
                            <option value="20.00">20.00 WIB</option>
                        </select>
                    </div>
                </div>
            </div>

            <div>
                <button type="submit" class="btn btn--primary btn--lg">
                    <span>Cari ketersediaan</span>
                    <img src="{{ asset('icons/search-white.svg') }}" alt="" width="16" height="16">
                </button>
            </div>
        </form>
    </section>

    <!-- Studio pilihan untuk setiap sesi -->
    <section class="section-card">
        <div class="section-heading">
            <h2 class="section-title section-title--navy">Studio pilihan untuk setiap sesi</h2>
            <p class="section-subtitle">Dari latihan rutin sampai persiapan panggung.</p>
        </div>

        <div class="grid-3">
            @foreach($studios as $studio)
                <x-studio-card :studio="$studio" :use-home-lines="true" :navy-titles="true" />
            @endforeach
        </div>

        <div>
            <a href="{{ route('studios.index') }}" class="btn btn--secondary btn--lg">Lihat semua studio</a>
        </div>
    </section>

    <!-- Dari rencana jadi sesi latihan -->
    <section class="section-card">
        <div class="section-heading">
            <h2 class="section-title section-title--navy">Dari rencana jadi sesi latihan</h2>
            <p class="section-subtitle">Reservasi studio dalam tiga langkah sederhana.</p>
        </div>

        <div class="content-columns">
            <div class="col-flex">
                <div class="step-list">
                    <div class="step-item">
                        <div class="step-marker">
                            <div class="step-circle">01</div>
                            <div class="step-line"></div>
                        </div>
                        <div class="step-copy">
                            <p class="step-copy__title">Temukan studio yang cocok</p>
                            <p class="step-copy__desc">Bandingkan fasilitas, kapasitas, dan harga per jam.</p>
                        </div>
                    </div>

                    <div class="step-item">
                        <div class="step-marker">
                            <div class="step-circle">02</div>
                            <div class="step-line"></div>
                        </div>
                        <div class="step-copy">
                            <p class="step-copy__title">Pilih jadwal latihan</p>
                            <p class="step-copy__desc">Cek slot tersedia dan tentukan durasi sesimu.</p>
                        </div>
                    </div>

                    <div class="step-item">
                        <div class="step-marker">
                            <div class="step-circle">03</div>
                        </div>
                        <div class="step-copy">
                            <p class="step-copy__title">Konfirmasi dan mulai bermusik</p>
                            <p class="step-copy__desc">Isi data kontak, lalu lihat konfirmasi di Reservasi Saya.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-flex">
                <div class="helpful-box">
                    <h3 class="helpful-box__title">Latihan nyaman,<br>persiapan lebih tenang.</h3>
                    <p class="hero-copy">
                        Semua studio dilengkapi AC, Wi-Fi, dan peralatan yang dirawat secara berkala.
                    </p>
                    <div style="font-size:13px;line-height:1.5;color:#0a2947;">
                        <p>Jam operasional 10.00–22.00 WIB</p>
                        <p>Bantuan reservasi: 0812-3456-7890</p>
                    </div>
                    <div>
                        <a href="{{ route('reservations.create') }}" class="btn btn--primary btn--lg">Mulai reservasi</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('footer')
    <footer class="footer-full">
        <div class="footer-full__inner">
            <div class="grid-3">
                <div style="display:flex;flex-direction:column;gap:12px;">
                    <p class="footer-brand-title">StudioKu</p>
                    <div class="footer-text">
                        <p>Ruang terbaik untuk setiap nada.</p>
                        <p>Temukan studio, atur jadwal, dan bermusik tanpa ribet.</p>
                    </div>
                </div>

                <div style="display:flex;flex-direction:column;gap:12px;">
                    <p class="footer-col-title">Jelajahi</p>
                    <div class="footer-text">
                        <p>
                            <a href="{{ route('home') }}">Beranda</a> ·
                            <a href="{{ route('studios.index') }}">Studio</a> ·
                            <a href="{{ route('calendar.index') }}">Kalender</a>
                        </p>
                        <p>
                            <a href="{{ route('reservations.index') }}">Reservasi Saya</a> ·
                            <a href="{{ route('damage-reports.index') }}">Lapor Kerusakan</a>
                        </p>
                    </div>
                </div>

                <div style="display:flex;flex-direction:column;gap:12px;">
                    <p class="footer-col-title">Hubungi kami</p>
                    <div class="footer-text">
                        <p>Jl. Melodi No. 12, Bandung</p>
                        <p>0812-3456-7890 · halo@studioku.id</p>
                        <p>Setiap hari, 10.00–22.00 WIB</p>
                    </div>
                    <div class="social-links">
                        <a href="#instagram" aria-label="Instagram"><img src="{{ asset('icons/instagram.svg') }}" alt="" width="18" height="18"></a>
                        <a href="#facebook" aria-label="Facebook"><img src="{{ asset('icons/facebook.svg') }}" alt="" width="18" height="18"></a>
                        <a href="#youtube" aria-label="YouTube"><img src="{{ asset('icons/youtube.svg') }}" alt="" width="18" height="18"></a>
                    </div>
                </div>
            </div>

            <p class="footer-copyright">© 2026 StudioKu. Semua hak dilindungi. &nbsp;·&nbsp; Privasi &nbsp;·&nbsp; Syarat &amp; ketentuan</p>
        </div>
    </footer>
@endsection
