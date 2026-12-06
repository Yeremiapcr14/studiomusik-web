@extends('layouts.customer')

@section('title', 'Daftar Studio — Studio Positif')

@section('content')
    <div class="page-heading">
        <div class="title-group">
            <p class="eyebrow">STUDIO POSITIF</p>
            <h1 class="page-title">Daftar Studio</h1>
            <p class="page-copy">Temukan ruang latihan yang sesuai dengan kebutuhan bandmu.</p>
        </div>
    </div>

    <!-- Search & Category Filter Card -->
    <section class="section-card">
        <form action="{{ route('studios.index') }}" method="GET" style="display:flex;flex-direction:column;gap:20px;width:100%;">
            <input type="hidden" name="category" value="{{ $filters['category'] }}">
            <div class="grid-3">
                <div class="field">
                    <label class="field-label" for="search-studio">Cari studio</label>
                    <input id="search-studio"
                           type="text"
                           name="q"
                           value="{{ $filters['q'] }}"
                           placeholder="Cari nama studio atau fasilitas..."
                           class="input-control input-control--warm">
                </div>

                <div class="field">
                    <label class="field-label" for="filter-date">Tanggal</label>
                    <div class="select-wrap">
                        <select id="filter-date" name="date" class="select-control select-control--warm">
                            <option value="2 November 2026" @selected($filters['date'] === '2 November 2026')>2 November 2026</option>
                            <option value="3 November 2026" @selected($filters['date'] === '3 November 2026')>3 November 2026</option>
                            <option value="4 November 2026" @selected($filters['date'] === '4 November 2026')>4 November 2026</option>
                        </select>
                    </div>
                </div>

                <div class="field">
                    <label class="field-label" for="sort-studio">Urutkan</label>
                    <div class="select-wrap">
                        <select id="sort-studio" name="sort" class="select-control select-control--warm" onchange="this.form.submit()">
                            <option value="price_asc" @selected($filters['sort'] === 'price_asc')>Harga terendah</option>
                            <option value="price_desc" @selected($filters['sort'] === 'price_desc')>Harga tertinggi</option>
                            <option value="capacity_desc" @selected($filters['sort'] === 'capacity_desc')>Kapasitas terbesar</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="pill-tabs">
                @foreach(['Semua studio', 'Studio band', 'Studio latihan', 'Studio premium'] as $cat)
                    <a href="{{ route('studios.index', array_merge(request()->query(), ['category' => $cat])) }}"
                       class="btn btn--sm {{ $filters['category'] === $cat ? 'btn--primary' : 'btn--secondary' }}">
                        {{ $cat }}
                    </a>
                @endforeach
            </div>
        </form>
    </section>

    <!-- Sidebar Filters + Studio Results -->
    <div class="content-columns">
        <aside class="filter-sidebar">
            <form action="{{ route('studios.index') }}" method="GET" class="section-card">
                <input type="hidden" name="apply_filter" value="1">
                <input type="hidden" name="q" value="{{ $filters['q'] }}">
                <input type="hidden" name="category" value="{{ $filters['category'] }}">
                <input type="hidden" name="sort" value="{{ $filters['sort'] }}">

                <div class="section-heading">
                    <h2 class="section-title">Filter studio</h2>
                </div>

                <div class="field">
                    <label class="field-label" for="price-range">Rentang harga / jam</label>
                    <div class="select-wrap">
                        <select id="price-range" name="price_range" class="select-control select-control--warm">
                            <option value="all" @selected($filters['price_range'] === 'all')>Rp80.000 – Rp150.000</option>
                            <option value="under_100" @selected($filters['price_range'] === 'under_100')>Maksimal Rp100.000</option>
                            <option value="above_100" @selected($filters['price_range'] === 'above_100')>Di atas Rp100.000</option>
                        </select>
                    </div>
                </div>

                <div class="field">
                    <label class="field-label" for="capacity-filter">Kapasitas</label>
                    <div class="select-wrap">
                        <select id="capacity-filter" name="capacity" class="select-control select-control--warm">
                            <option value="all" @selected($filters['capacity'] === 'all')>Semua kapasitas</option>
                            <option value="4" @selected($filters['capacity'] === '4')>Minimal 4 orang</option>
                            <option value="6" @selected($filters['capacity'] === '6')>Minimal 6 orang</option>
                            <option value="8" @selected($filters['capacity'] === '8')>Minimal 8 orang</option>
                        </select>
                    </div>
                </div>

                <p class="field-label">Fasilitas</p>
                @foreach(['AC', 'Wi-Fi', 'Rekaman stereo', 'Parkir luas'] as $facility)
                    <label class="checkbox-row">
                        <input type="checkbox"
                               name="facilities[]"
                               value="{{ $facility }}"
                               class="checkbox-input"
                               @checked(in_array($facility, $filters['facilities'], true))>
                        <span>{{ $facility }}</span>
                    </label>
                @endforeach

                <button type="submit" class="btn btn--primary btn--lg">Terapkan filter</button>
                <a href="{{ route('studios.index') }}" class="btn btn--secondary btn--lg">Reset filter</a>
            </form>
        </aside>

        <div class="col-flex">
            <div style="display:flex;align-items:center;justify-content:space-between;width:100%;">
                <p style="font-size:14px;font-weight:700;color:#000000;">{{ count($studios) }} studio ditemukan</p>
            </div>

            @if(count($studios) > 0)
                <div class="grid-3">
                    @foreach($studios as $studio)
                        <x-studio-card :studio="$studio" />
                    @endforeach
                </div>
            @else
                <div class="section-card">
                    <div class="empty-state">
                        <img src="{{ asset('icons/calendar-x.svg') }}" alt="" width="48" height="48">
                        <h3 class="empty-state__title">Studio tidak ditemukan</h3>
                        <p class="empty-state__copy">
                            Tidak ada studio yang sesuai dengan filter. Coba kata kunci lain atau reset filter.
                        </p>
                        <a href="{{ route('studios.index') }}" class="btn btn--primary btn--lg">Reset filter</a>
                    </div>
                </div>
            @endif

            <x-inline-alert
                title="Jadwal selalu diperbarui"
                copy="Ketersediaan dapat berubah. Pilih studio untuk melihat jadwal dan fasilitas lengkap."
                :warm="true"
            />

            <div class="pagination">
                <a href="{{ route('studios.index') }}" class="btn btn--secondary btn--sm" aria-label="Halaman sebelumnya">←</a>
                <a href="{{ route('studios.index') }}" class="btn btn--primary btn--sm">1</a>
                <a href="{{ route('studios.index') }}" class="btn btn--secondary btn--sm" aria-label="Halaman berikutnya">→</a>
            </div>
        </div>
    </div>
@endsection
