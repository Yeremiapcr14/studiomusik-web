@extends('layouts.app')

@section('title', 'Daftar Studio — Studio Positif')
@section('simple_footer', true) {{-- pakai footer sederhana seperti wireframe --}}

@section('content')

{{-- ===== JUDUL ===== --}}
<p class="text-[10px] font-semibold uppercase tracking-widest text-gray-500">Studio Positif</p>
<h1 class="mt-1 text-3xl font-extrabold">Daftar Studio</h1>
<p class="mb-5 text-xs text-gray-500">Temukan ruang latihan yang sesuai dengan kebutuhan bandmu.</p>

@php
    // Kelas yang dipakai berulang, supaya kode tidak panjang
    $field = 'w-full rounded-lg border border-[#c58a63] bg-white px-3 py-2.5 text-xs focus:outline-none focus:ring-2 focus:ring-[#c58a63]/40';
    $circle = 'flex h-7 w-7 items-center justify-center rounded-full border border-[#0f1f3d] text-xs font-semibold';
    $activeType = (string) request('type');
    $selectedFacilities = (array) request('facilities', []);
@endphp

{{-- Satu form GET untuk semua filter; hasilnya dibaca StudioController@index --}}
<form action="{{ route('studios.index') }}" method="GET">

    {{-- ===== KARTU PENCARIAN ===== --}}
    <section class="rounded-2xl bg-white p-6 shadow-sm">
        <div class="grid gap-4 md:grid-cols-3">
            <div>
                <label class="mb-1 block text-[11px] font-bold">Cari studio</label>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama studio atau fasilitas..." class="{{ $field }}">
            </div>
            <div>
                <label class="mb-1 block text-[11px] font-bold">Tanggal</label>
                {{-- onchange: otomatis kirim form saat tanggal diganti --}}
                <input type="date" name="date" value="{{ $date }}" min="{{ date('Y-m-d') }}" onchange="this.form.submit()" class="{{ $field }}">
            </div>
            <div>
                <label class="mb-1 block text-[11px] font-bold">Urutkan</label>
                <select name="sort" onchange="this.form.submit()" class="{{ $field }}">
                    <option value="price_asc"      @selected($sort === 'price_asc')>Harga terendah</option>
                    <option value="price_desc"     @selected($sort === 'price_desc')>Harga tertinggi</option>
                    <option value="capacity_desc"  @selected($sort === 'capacity_desc')>Kapasitas terbesar</option>
                    <option value="name"           @selected($sort === 'name')>Nama (A–Z)</option>
                </select>
            </div>
        </div>

        {{-- Tombol kategori (radio yang disamarkan; klik langsung memfilter) --}}
        <div class="mt-4 flex flex-wrap gap-2">
            @foreach (['' => 'Semua studio'] + array_combine($types, $types) as $value => $label)
                <label class="cursor-pointer">
                    <input type="radio" name="type" value="{{ $value }}" class="peer sr-only"
                           @checked($activeType === (string) $value) onchange="this.form.submit()">
                    <span class="block rounded-full border border-[#0f1f3d] px-3.5 py-1.5 text-[11px] font-semibold hover:bg-gray-50 peer-checked:bg-[#0f1f3d] peer-checked:text-white">
                        {{ $label }}
                    </span>
                </label>
            @endforeach
        </div>
    </section>

    {{-- ===== SIDEBAR FILTER + HASIL ===== --}}
    <div class="mt-5 grid items-start gap-5 md:grid-cols-[220px_1fr]">

        {{-- Sidebar filter --}}
        <aside class="rounded-2xl bg-white p-5 shadow-sm">
            <h2 class="text-base font-extrabold">Filter studio</h2>

            <label class="mb-1 mt-4 block text-[11px] font-bold">Rentang harga / jam</label>
            <select name="price" class="{{ $field }}">
                <option value="">Semua harga</option>
                <option value="0-80000"        @selected(request('price') === '0-80000')>Hingga Rp80.000</option>
                <option value="80000-150000"   @selected(request('price') === '80000-150000')>Rp80.000 – Rp150.000</option>
                <option value="150000-1000000" @selected(request('price') === '150000-1000000')>Di atas Rp150.000</option>
            </select>

            <label class="mb-1 mt-4 block text-[11px] font-bold">Kapasitas</label>
            <select name="capacity" class="{{ $field }}">
                <option value="">Semua kapasitas</option>
                @foreach ([4, 6, 8] as $cap)
                    <option value="{{ $cap }}" @selected((int) request('capacity') === $cap)>Min. {{ $cap }} orang</option>
                @endforeach
            </select>

            <p class="mb-2 mt-4 text-[11px] font-bold">Fasilitas</p>
            <div class="space-y-2">
                @foreach ($facilityOptions as $facility)
                    <label class="flex cursor-pointer items-center gap-2 text-[11px]">
                        <input type="checkbox" name="facilities[]" value="{{ $facility }}"
                               class="h-4 w-4 rounded border-gray-300 accent-[#0f1f3d]"
                               @checked(in_array($facility, $selectedFacilities))>
                        {{ $facility }}
                    </label>
                @endforeach
            </div>

            <button type="submit" class="mt-5 w-full rounded-full bg-[#0f1f3d] py-2.5 text-xs font-semibold text-white hover:bg-[#1b2f57]">
                Terapkan filter
            </button>
            {{-- Reset: kembali ke halaman tanpa query --}}
            <a href="{{ route('studios.index') }}" class="mt-2 block w-full rounded-full border border-[#0f1f3d] py-2.5 text-center text-xs font-semibold hover:bg-gray-50">
                Reset filter
            </a>
        </aside>

        {{-- Hasil --}}
        <div>
            <p class="mb-3 text-xs font-bold">{{ $studios->total() }} studio ditemukan</p>

            @if ($studios->isEmpty())
                <div class="rounded-xl bg-[#f1f1ec] p-8 text-center text-xs text-gray-600">
                    Tidak ada studio yang cocok. Coba ubah atau reset filter.
                </div>
            @else
                <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($studios as $studio)
                        @php
                            // Penuh jika jam terpesan pada tanggal terpilih sudah mencapai jam operasional
                            $isFull = (int) $studio->booked_hours >= $operatingHours;
                        @endphp
                        <article class="flex flex-col rounded-xl bg-[#f1f1ec] p-3 shadow-sm">
                            {{-- Foto (blok warna jika file belum ada) --}}
                            <div class="h-32 overflow-hidden rounded-lg bg-gradient-to-br from-gray-300 to-gray-500">
                                @if ($studio->image && file_exists(public_path($studio->image)))
                                    <img src="{{ asset($studio->image) }}" alt="{{ $studio->name }}" class="h-full w-full object-cover">
                                @endif
                            </div>

                            <div class="mt-3 flex items-center justify-between text-[10px] text-gray-500">
                                <span>{{ $studio->type }}</span>
                                <span class="rounded-full border px-2.5 py-0.5 font-semibold {{ $isFull ? 'border-red-400 text-red-600' : 'border-[#0f1f3d] text-[#0f1f3d]' }}">
                                    {{ $isFull ? 'Penuh' : 'Tersedia' }}
                                </span>
                            </div>

                            <h3 class="mt-1.5 text-sm font-extrabold">{{ $studio->name }}</h3>
                            <p class="mt-1 text-[10px] text-gray-500">{{ $studio->capacity }} orang · {{ implode(' · ', $studio->facilities ?? []) }}</p>
                            <p class="text-[10px] text-gray-500">{{ implode(' · ', $studio->equipment ?? []) }}</p>

                            <div class="mt-auto flex items-end justify-between pt-4">
                                <div>
                                    <p class="text-sm font-extrabold">Rp{{ number_format($studio->price_per_hour, 0, ',', '.') }}</p>
                                    <p class="text-[9px] text-gray-400">per jam</p>
                                </div>
                                <a href="{{ route('studios.show', $studio) }}"
                                   class="rounded-full border border-[#0f1f3d] px-3 py-1.5 text-[10px] font-semibold hover:bg-white">
                                    Lihat detail ↗
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif

            {{-- Kotak info --}}
            <div class="mt-4 flex gap-3 rounded-lg border border-[#c58a63] bg-[#f1f1ec] px-4 py-3 text-[11px]">
                <span class="mt-0.5 flex h-4 w-4 shrink-0 items-center justify-center rounded-full border border-gray-500 text-[9px] font-bold">i</span>
                <div>
                    <p class="font-bold">Jadwal selalu diperbarui</p>
                    <p class="text-gray-500">Ketersediaan dapat berubah. Pilih studio untuk melihat jadwal dan fasilitas lengkap.</p>
                </div>
            </div>

            {{-- Pagination (‹ 1 ›), tetap tampil walau hanya 1 halaman --}}
            <nav class="mt-5 flex items-center justify-center gap-2">
                @if ($studios->onFirstPage())
                    <span class="{{ $circle }} opacity-40">‹</span>
                @else
                    <a href="{{ $studios->previousPageUrl() }}" class="{{ $circle }} hover:bg-white">‹</a>
                @endif

                @foreach ($studios->getUrlRange(1, max(1, $studios->lastPage())) as $page => $url)
                    <a href="{{ $url }}" class="{{ $circle }} {{ $page == $studios->currentPage() ? 'bg-[#0f1f3d] text-white' : 'hover:bg-white' }}">{{ $page }}</a>
                @endforeach

                @if ($studios->hasMorePages())
                    <a href="{{ $studios->nextPageUrl() }}" class="{{ $circle }} hover:bg-white">›</a>
                @else
                    <span class="{{ $circle }} opacity-40">›</span>
                @endif
            </nav>
        </div>
    </div>
</form>

@endsection
