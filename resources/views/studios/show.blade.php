@extends('layouts.customer')

@section('title', $studio['name'].' — Detail Studio')

@section('content')
    <div class="page-heading">
        <div class="title-group">
            <p class="eyebrow">STUDIO POSITIF</p>
            <h1 class="page-title">Detail Studio</h1>
            <p class="page-copy">
                <a href="{{ route('home') }}">Beranda</a> /
                <a href="{{ route('studios.index') }}">Studio</a> /
                {{ $studio['name'] }}
            </p>
        </div>
        <a href="{{ route('studios.index') }}" class="btn btn--secondary btn--lg">Kembali ke studio</a>
    </div>

    <!-- Studio Gallery + Overview -->
    <section class="section-card">
        <div class="content-columns">
            <div class="carousel-box"
                 data-carousel
                 data-slides='@json([asset($studio["image"]), asset("images/hero-studio.png"), asset("images/studio-c.png")])'>
                <div class="carousel-stage carousel-stage--tall">
                    <img src="{{ asset($studio['image']) }}" alt="{{ $studio['name'] }}" data-carousel-img>
                </div>
                <div class="carousel-controls">
                    <div class="carousel-dots">
                        <button type="button" class="carousel-dot is-active" data-carousel-dot aria-label="Foto 1"></button>
                        <button type="button" class="carousel-dot" data-carousel-dot aria-label="Foto 2"></button>
                        <button type="button" class="carousel-dot" data-carousel-dot aria-label="Foto 3"></button>
                    </div>
                    <div class="carousel-arrows">
                        <button type="button" class="btn btn--secondary btn--sm" data-carousel-prev aria-label="Foto sebelumnya">←</button>
                        <button type="button" class="btn btn--secondary btn--sm" data-carousel-next aria-label="Foto berikutnya">→</button>
                    </div>
                </div>
            </div>

            <div class="col-flex" style="gap:20px;">
                <div>
                    <span class="badge badge--tersedia">{{ $studio['status'] }}</span>
                </div>

                <h2 style="font-size:36px;font-weight:700;line-height:1.3;color:#000000;">{{ $studio['name'] }}</h2>

                <p style="font-size:14px;line-height:1.5;color:#686868;">
                    {{ $studio['description'] }}
                </p>

                <p class="kv-line">
                    <span class="kv-line__key">Kapasitas &nbsp;/&nbsp; </span>
                    <span class="kv-line__val">Maksimal {{ $studio['capacity'] }} orang</span>
                </p>
                <p class="kv-line">
                    <span class="kv-line__key">Luas ruangan &nbsp;/&nbsp; </span>
                    <span class="kv-line__val">{{ $studio['area'] }}</span>
                </p>
                <p class="kv-line">
                    <span class="kv-line__key">Fasilitas &nbsp;/&nbsp; </span>
                    <span class="kv-line__val">{{ $studio['facilities_text'] }}</span>
                </p>
                <p class="kv-line">
                    <span class="kv-line__key">Jam operasional &nbsp;/&nbsp; </span>
                    <span class="kv-line__val">{{ $studio['hours'] }}</span>
                </p>

                <div>
                    <p class="big-price">Rp{{ number_format($studio['price'], 0, ',', '.') }}</p>
                    <p class="field-hint">per jam · minimal reservasi 1 jam</p>
                </div>

                <div>
                    <a href="{{ route('reservations.create', ['studio' => $studio['slug']]) }}" class="btn btn--primary btn--lg">
                        <span>Reservasi studio ini</span>
                        <img src="{{ asset('icons/arrow-right-white.svg') }}" alt="" width="16" height="16">
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Peralatan studio & Cek ketersediaan -->
    <div class="content-columns">
        <section class="section-card" style="flex:1;">
            <div class="section-heading">
                <h2 class="section-title">Peralatan studio</h2>
                <p class="section-subtitle">Peralatan siap pakai, sudah termasuk dalam harga.</p>
            </div>

            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Peralatan</th>
                            <th>Spesifikasi</th>
                            <th>Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($studio['equipment'] as $item)
                            <tr>
                                <td style="font-weight:600;">{{ $item['name'] }}</td>
                                <td>{{ $item['spec'] }}</td>
                                <td>{{ $item['qty'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <section class="section-card" style="flex:1;">
            <div class="section-heading">
                <h2 class="section-title">Cek ketersediaan</h2>
                <p class="section-subtitle">Senin, 2 November 2026</p>
            </div>

            <form action="{{ route('studios.show', $studio['slug']) }}" method="GET" class="field">
                <label class="field-label" for="detail-date">Tanggal latihan</label>
                <div class="select-wrap">
                    <select id="detail-date" name="date" class="select-control" onchange="this.form.submit()">
                        <option value="2 November 2026" @selected($selectedDate === '2 November 2026')>2 November 2026</option>
                        <option value="3 November 2026" @selected($selectedDate === '3 November 2026')>3 November 2026</option>
                        <option value="4 November 2026" @selected($selectedDate === '4 November 2026')>4 November 2026</option>
                    </select>
                </div>
            </form>

            <div class="pill-tabs">
                @foreach(['10.00', '12.00', '14.00', '16.00', '18.00'] as $time)
                    @php
                        $slotStatus = $slots[$time] ?? 'Tersedia';
                        $isBooked = $slotStatus === 'Dipesan';
                    @endphp
                    @if($isBooked)
                        <span class="btn btn--primary btn--sm">{{ $time }} · Dipesan</span>
                    @else
                        <a href="{{ route('reservations.create', ['studio' => $studio['slug'], 'date' => $selectedDate, 'start_time' => $time]) }}"
                           class="btn btn--secondary btn--sm">
                            {{ $time }}
                        </a>
                    @endif
                @endforeach
            </div>

            <x-inline-alert
                title="Slot 16.00 masih tersedia"
                copy="Pilih jadwal di kalender untuk menentukan durasi latihan."
            />

            <div>
                <a href="{{ route('calendar.index', ['studio' => $studio['slug']]) }}" class="btn btn--secondary btn--lg">
                    Lihat kalender lengkap
                </a>
            </div>

            <p class="field-hint">
                Datang 10 menit sebelum sesi. Pembatalan paling lambat 6 jam sebelum jadwal dimulai.
            </p>
        </section>
    </div>
@endsection
