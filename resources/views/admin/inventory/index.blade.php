@extends('layouts.admin')

@section('title', 'Inventaris Alat — Admin StudioKu')
@section('workspace', 'Inventaris Alat')

@section('content')
    <div class="page-heading">
        <div class="title-group">
            <p class="eyebrow">ADMIN / 17</p>
            <h1 class="page-title">Inventaris Alat</h1>
            <p class="page-copy">Pantau jumlah, kondisi, dan penempatan peralatan studio.</p>
        </div>
        <a href="#form-alat" class="btn btn--primary btn--lg">
            <span>Tambah alat</span>
            <img src="{{ asset('icons/plus.svg') }}" alt="" width="16" height="16">
        </a>
    </div>

    <!-- Top Summary + Filter Cards -->
    <div class="grid-2">
        <section class="section-card">
            <p class="kv-line">
                <span class="kv-line__key">Total peralatan &nbsp;/&nbsp; </span>
                <span class="kv-line__val">{{ $allCount }} unit</span>
            </p>
            <p class="kv-line">
                <span class="kv-line__key">Kondisi baik &nbsp;/&nbsp; </span>
                <span class="kv-line__val">{{ $goodCount }} unit</span>
            </p>
            <p class="kv-line">
                <span class="kv-line__key">Perlu perbaikan &nbsp;/&nbsp; </span>
                <span class="kv-line__val">{{ $repairCount }} unit</span>
            </p>
        </section>

        <section class="section-card">
            <form action="{{ route('admin.inventory.index') }}" method="GET" style="display:flex;flex-direction:column;gap:20px;width:100%;">
                <input type="hidden" name="condition" value="{{ $filters['condition'] }}">
                <div class="grid-2">
                    <div class="field">
                        <label class="field-label" for="inv-q">Cari alat</label>
                        <input id="inv-q" type="text" name="q" value="{{ $filters['q'] }}" placeholder="Nama atau kode alat..." class="input-control">
                    </div>

                    <div class="field">
                        <label class="field-label" for="inv-studio">Lokasi</label>
                        <div class="select-wrap">
                            <select id="inv-studio" name="studio" class="select-control" onchange="this.form.submit()">
                                <option value="all" @selected($filters['studio'] === 'all')>Semua studio</option>
                                @foreach($studios as $st)
                                    <option value="{{ $st['slug'] }}" @selected($filters['studio'] === $st['slug'])>{{ $st['name'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="pill-tabs">
                    @foreach(['Semua', 'Baik', 'Perlu servis'] as $cond)
                        <a href="{{ route('admin.inventory.index', array_merge(request()->query(), ['condition' => $cond])) }}"
                           class="btn btn--sm {{ $filters['condition'] === $cond ? 'btn--primary' : 'btn--secondary' }}">
                            {{ $cond === 'Perlu servis' ? 'Perlu perbaikan' : $cond }}
                        </a>
                    @endforeach
                </div>
            </form>
        </section>
    </div>

    <!-- Daftar peralatan -->
    <section class="section-card">
        <div class="section-heading">
            <h2 class="section-title">Daftar peralatan</h2>
            <p class="section-subtitle">Menampilkan {{ count($items) }} unit peralatan.</p>
        </div>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Kode / Peralatan</th>
                        <th>Lokasi</th>
                        <th>Jumlah</th>
                        <th>Kondisi</th>
                        <th>Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $item)
                        <tr>
                            <td style="font-weight:600;">{{ $item['code'] }} / {{ $item['name'] }}</td>
                            <td>{{ str_replace('Studio ', '', $item['studio_name']) }}</td>
                            <td>{{ $item['qty'] }}</td>
                            <td>{{ $item['condition'] === 'Perlu servis' ? 'Perlu perbaikan' : $item['condition'] }}</td>
                            <td>
                                <a href="{{ route('admin.inventory.index', ['edit' => $item['code']]) }}" style="font-weight:600;color:#0a2947;">
                                    Edit · {{ $item['condition'] === 'Perlu servis' ? 'Laporan' : 'Detail' }}
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div>
            <a href="{{ route('admin.inventory.index') }}" class="btn btn--secondary btn--lg">Muat lebih banyak</a>
        </div>
    </section>

    <!-- Tambah / edit alat -->
    <form id="form-alat" action="{{ route('admin.inventory.store') }}" method="POST" class="section-card">
        @csrf
        <div class="section-heading">
            <h2 class="section-title">Tambah / edit alat</h2>
            <p class="section-subtitle">Contoh data terpilih: {{ $editing['code'] }} — {{ $editing['name'] }}</p>
        </div>

        <div class="grid-2">
            <div style="display:flex;flex-direction:column;gap:20px;">
                <div class="grid-2">
                    <div class="field">
                        <label class="field-label" for="eq-code">Kode alat *</label>
                        <input id="eq-code" type="text" name="code" value="{{ old('code', $editing['code']) }}" class="input-control">
                    </div>
                    <div class="field">
                        <label class="field-label" for="eq-name">Nama alat *</label>
                        <input id="eq-name" type="text" name="name" value="{{ old('name', $editing['name']) }}" class="input-control">
                    </div>
                </div>

                <div class="grid-2">
                    <div class="field">
                        <label class="field-label" for="eq-cat">Kategori</label>
                        <div class="select-wrap">
                            <select id="eq-cat" name="category" class="select-control">
                                @foreach(['Mikrofon', 'Drum & Perkusi', 'Amplifier', 'Keyboard', 'Sound System'] as $cat)
                                    <option value="{{ $cat }}" @selected($editing['category'] === $cat)>{{ $cat }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="field">
                        <label class="field-label" for="eq-qty">Jumlah *</label>
                        <input id="eq-qty" type="text" name="qty" value="{{ old('qty', $editing['qty']) }}" class="input-control">
                    </div>
                </div>

                <div class="field">
                    <label class="field-label" for="eq-studio">Lokasi studio *</label>
                    <div class="select-wrap">
                        <select id="eq-studio" name="studio_slug" class="select-control">
                            @foreach($studios as $st)
                                <option value="{{ $st['slug'] }}" @selected($editing['studio_slug'] === $st['slug'])>{{ $st['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div style="display:flex;flex-direction:column;gap:20px;">
                <div class="field">
                    <label class="field-label" for="eq-cond">Kondisi *</label>
                    <div class="select-wrap">
                        <select id="eq-cond" name="condition" class="select-control">
                            <option value="Perlu servis" @selected($editing['condition'] === 'Perlu servis')>Perlu perbaikan</option>
                            <option value="Baik" @selected($editing['condition'] === 'Baik')>Baik</option>
                        </select>
                    </div>
                </div>

                <div class="field">
                    <label class="field-label" for="eq-note">Catatan</label>
                    <textarea id="eq-note" name="note" class="textarea-control">{{ old('note', $editing['note']) }}</textarea>
                </div>

                <div class="field">
                    <label class="field-label" for="eq-service">Terakhir diperiksa</label>
                    <div class="select-wrap">
                        <select id="eq-service" name="next_service" class="select-control">
                            <option value="26 Oktober 2026" @selected($editing['next_service'] === '26 Oktober 2026')>26 Oktober 2026</option>
                            <option value="2 November 2026" @selected($editing['next_service'] === '2 November 2026')>2 November 2026</option>
                            <option value="15 Desember 2026" @selected($editing['next_service'] === '15 Desember 2026')>15 Desember 2026</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <div style="display:flex;flex-wrap:wrap;gap:8px;">
            <button type="submit" class="btn btn--primary btn--lg">Simpan alat</button>
            <a href="{{ route('admin.inventory.index') }}" class="btn btn--secondary btn--lg">Batal</a>
        </div>

        <x-inline-alert
            title="Terkait laporan LPR-026"
            copy="Perbarui kondisi menjadi Baik setelah perbaikan selesai dan alat telah diuji."
        />
    </form>
@endsection
