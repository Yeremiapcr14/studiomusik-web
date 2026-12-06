@extends('layouts.admin')

@section('title', 'Data Studio — Admin StudioKu')
@section('workspace', 'Data Studio')

@section('content')
    <div class="page-heading">
        <div class="title-group">
            <p class="eyebrow">ADMIN / 13</p>
            <h1 class="page-title">Data Studio</h1>
            <p class="page-copy">Kelola profil, harga, dan fasilitas seluruh studio.</p>
        </div>
        <a href="{{ route('admin.studios.create') }}" class="btn btn--primary btn--lg">
            <span>Tambah studio</span>
            <img src="{{ asset('icons/plus.svg') }}" alt="" width="16" height="16">
        </a>
    </div>

    <!-- Filter Bar -->
    <section class="section-card">
        <form action="{{ route('admin.studios.index') }}" method="GET" class="grid-3">
            <div class="field">
                <label class="field-label" for="admin-studio-q">Cari studio</label>
                <input id="admin-studio-q" type="text" name="q" value="{{ $filters['q'] }}" placeholder="Cari nama studio..." class="input-control">
            </div>

            <div class="field">
                <label class="field-label" for="admin-studio-status">Status</label>
                <div class="select-wrap">
                    <select id="admin-studio-status" name="status" class="select-control" onchange="this.form.submit()">
                        <option value="all" @selected($filters['status'] === 'all')>Semua status</option>
                        <option value="Tersedia" @selected($filters['status'] === 'Tersedia')>Tersedia</option>
                        <option value="Dipesan" @selected($filters['status'] === 'Dipesan')>Dipesan</option>
                    </select>
                </div>
            </div>

            <div class="field">
                <label class="field-label" for="admin-studio-sort">Urutkan</label>
                <div class="select-wrap">
                    <select id="admin-studio-sort" name="sort" class="select-control" onchange="this.form.submit()">
                        <option value="name_asc" @selected($filters['sort'] === 'name_asc')>Nama studio A–Z</option>
                        <option value="price_asc" @selected($filters['sort'] === 'price_asc')>Harga terendah</option>
                        <option value="price_desc" @selected($filters['sort'] === 'price_desc')>Harga tertinggi</option>
                    </select>
                </div>
            </div>
        </form>
    </section>

    <!-- Daftar studio -->
    <section class="section-card">
        <div class="section-heading">
            <h2 class="section-title">Daftar studio</h2>
            <p class="section-subtitle">{{ $activeCount }} studio aktif · Semua harga dihitung per jam.</p>
        </div>

        <div class="grid-3">
            @foreach($studios as $studio)
                <article class="studio-card">
                    <div class="studio-card__media" style="height:168px;">
                        <img src="{{ asset($studio['image']) }}" alt="{{ $studio['name'] }}">
                    </div>

                    <div>
                        <span class="badge {{ $studio['status'] === 'Dipesan' ? 'badge--active' : 'badge--tersedia' }}">
                            {{ $studio['status'] }}
                        </span>
                    </div>

                    <h3 class="studio-card__title studio-card__title--black">{{ $studio['name'] }}</h3>

                    <div class="studio-card__specs">
                        <p>{{ $studio['category'] }} · {{ $studio['capacity'] }} orang</p>
                        <p>{{ $studio['summary_line_2'] }}</p>
                    </div>

                    <p class="kv-line">
                        <span class="kv-line__key">Harga / jam &nbsp;/&nbsp; </span>
                        <span class="kv-line__val">Rp{{ number_format($studio['price'], 0, ',', '.') }}</span>
                    </p>
                    <p class="kv-line">
                        <span class="kv-line__key">Operasional &nbsp;/&nbsp; </span>
                        <span class="kv-line__val">10.00–22.00</span>
                    </p>

                    <div style="display:flex;flex-wrap:wrap;gap:8px;margin-top:auto;">
                        <a href="{{ route('admin.studios.edit', $studio['slug']) }}" class="btn btn--primary btn--sm">
                            <span>Edit studio</span>
                            <img src="{{ asset('icons/pencil.svg') }}" alt="" width="16" height="16">
                        </a>
                        <a href="{{ route('admin.schedule.index', ['studio' => $studio['slug']]) }}" class="btn btn--secondary btn--sm">
                            Jadwal
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <x-inline-alert
        title="Data studio terhubung ke reservasi"
        copy="Perubahan harga berlaku untuk reservasi baru. Jadwal dan harga reservasi yang sudah dikonfirmasi tidak berubah."
    />

    <section class="section-card">
        <div class="section-heading">
            <h2 class="section-title">Ringkasan fasilitas</h2>
        </div>

        <div class="grid-3">
            <p class="kv-line">
                <span class="kv-line__key">Kapasitas total &nbsp;/&nbsp; </span>
                <span class="kv-line__val">{{ $totalCapacity }} orang</span>
            </p>
            <p class="kv-line">
                <span class="kv-line__key">Rentang harga &nbsp;/&nbsp; </span>
                <span class="kv-line__val">Rp{{ number_format($minPrice, 0, ',', '.') }}–{{ number_format($maxPrice, 0, ',', '.') }}/jam</span>
            </p>
            <p class="kv-line">
                <span class="kv-line__key">Studio aktif &nbsp;/&nbsp; </span>
                <span class="kv-line__val">{{ $activeCount }} studio</span>
            </p>
        </div>
    </section>
@endsection
