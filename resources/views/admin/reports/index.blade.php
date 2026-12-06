@extends('layouts.admin')

@section('title', 'Laporan Kerusakan — Admin StudioKu')
@section('workspace', 'Laporan Kerusakan')

@section('content')
    <div class="page-heading">
        <div class="title-group">
            <p class="eyebrow">ADMIN / 18</p>
            <h1 class="page-title">Laporan Kerusakan</h1>
            <p class="page-copy">Tindak lanjuti kendala peralatan dan catat proses perbaikan.</p>
        </div>
        <button type="button" class="btn btn--secondary btn--lg" data-print-proof>
            <span>Ekspor laporan</span>
            <img src="{{ asset('icons/download.svg') }}" alt="" width="16" height="16">
        </button>
    </div>

    <!-- Filter Card -->
    <section class="section-card">
        <form action="{{ route('admin.reports.index') }}" method="GET" style="display:flex;flex-direction:column;gap:20px;width:100%;">
            <input type="hidden" name="status" value="{{ $filters['status'] }}">
            <div class="grid-2">
                <div class="field">
                    <label class="field-label" for="rep-q">Cari laporan</label>
                    <input id="rep-q" type="text" name="q" value="{{ $filters['q'] }}" placeholder="Kode laporan, alat, atau pelapor..." class="input-control">
                </div>

                <div class="field">
                    <label class="field-label" for="rep-studio">Studio</label>
                    <div class="select-wrap">
                        <select id="rep-studio" name="studio" class="select-control" onchange="this.form.submit()">
                            <option value="all" @selected($filters['studio'] === 'all')>Semua studio</option>
                            @foreach($studios as $st)
                                <option value="{{ $st['slug'] }}" @selected($filters['studio'] === $st['slug'])>{{ $st['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="pill-tabs">
                @foreach(['Semua', 'Dilaporkan', 'Diproses', 'Selesai Diperbaiki'] as $stTab)
                    <a href="{{ route('admin.reports.index', array_merge(request()->query(), ['status' => $stTab])) }}"
                       class="btn btn--sm {{ $filters['status'] === $stTab ? 'btn--primary' : 'btn--secondary' }}">
                        {{ $stTab }} ({{ $counts[$stTab] ?? 0 }})
                    </a>
                @endforeach
            </div>
        </form>
    </section>

    <!-- Daftar laporan -->
    <section class="section-card">
        <div class="section-heading">
            <h2 class="section-title">Daftar laporan</h2>
        </div>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Laporan / Tanggal</th>
                        <th>Alat / Studio</th>
                        <th>Pelapor</th>
                        <th>Status</th>
                        <th>Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reports as $rep)
                        <tr>
                            <td style="font-weight:600;">{{ $rep['code'] }} / {{ $rep['date'] }}</td>
                            <td>{{ $rep['studio_label'] }}</td>
                            <td>{{ $rep['reporter'] }}</td>
                            <td>
                                <span class="badge {{ $rep['status'] === 'Diproses' ? 'badge--active' : '' }}">
                                    {{ $rep['status'] }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.reports.index', array_merge(request()->query(), ['code' => $rep['code']])) }}" style="font-weight:600;color:#0a2947;">
                                    @if($rep['status'] === 'Dilaporkan')
                                        Tinjau detail
                                    @elseif($rep['status'] === 'Diproses')
                                        Lihat progres
                                    @else
                                        Lihat riwayat
                                    @endif
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <!-- Detail laporan + Perbarui penanganan -->
    <div class="content-columns">
        <div class="col-flex">
            <section class="section-card">
                <div class="section-heading">
                    <h2 class="section-title">Detail laporan · {{ $selected['code'] }}</h2>
                </div>

                <div>
                    <span class="badge {{ $selected['status'] === 'Diproses' ? 'badge--active' : '' }}">
                        {{ $selected['status'] }}
                    </span>
                </div>

                <p class="kv-line">
                    <span class="kv-line__key">Pelapor &nbsp;/&nbsp; </span>
                    <span class="kv-line__val">{{ $selected['reporter'] }}</span>
                </p>
                <p class="kv-line">
                    <span class="kv-line__key">Reservasi terkait &nbsp;/&nbsp; </span>
                    <span class="kv-line__val">{{ $selected['reservation_code'] }}</span>
                </p>
                <p class="kv-line">
                    <span class="kv-line__key">Studio / Alat &nbsp;/&nbsp; </span>
                    <span class="kv-line__val">{{ $selected['studio_label'] }}</span>
                </p>
                <p class="kv-line">
                    <span class="kv-line__key">Dilaporkan &nbsp;/&nbsp; </span>
                    <span class="kv-line__val">{{ $selected['date'] }} · 20.15 WIB</span>
                </p>

                <div style="display:flex;flex-direction:column;gap:8px;">
                    <p class="field-label">Deskripsi kerusakan</p>
                    <p class="hero-copy">{{ $selected['description'] }}</p>
                </div>

                <div style="width:100%;height:200px;border-radius:16px;background-color:#8a8a8a;overflow:hidden;">
                    <img src="{{ asset('images/damage-drum.png') }}" alt="Foto kerusakan {{ $selected['code'] }}" style="width:100%;height:100%;object-fit:cover;display:block;">
                </div>
            </section>

            <section class="section-card">
                <div class="section-heading">
                    <h2 class="section-title">Riwayat penanganan</h2>
                </div>

                <div class="step-list">
                    @foreach($selected['timeline'] as $idx => $step)
                        <div class="step-item">
                            <div class="step-marker">
                                <div class="step-circle">{{ $step['step'] }}</div>
                                @if($idx < count($selected['timeline']) - 1)
                                    <div class="step-line"></div>
                                @endif
                            </div>
                            <div class="step-copy">
                                <p class="step-copy__title" style="color:#000000;">{{ $step['title'] }}</p>
                                <p class="step-copy__desc">{{ $step['time'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        </div>

        <aside class="guidance-sidebar">
            <form action="{{ route('admin.reports.update', $selected['code']) }}" method="POST" class="section-card">
                @csrf
                <div class="section-heading">
                    <h2 class="section-title">Perbarui penanganan</h2>
                </div>

                <div class="field">
                    <label class="field-label" for="rep-status">Status laporan</label>
                    <div class="select-wrap">
                        <select id="rep-status" name="status" class="select-control">
                            @foreach(['Dilaporkan', 'Diproses', 'Selesai Diperbaiki'] as $stOpt)
                                <option value="{{ $stOpt }}" @selected($selected['status'] === $stOpt)>{{ $stOpt }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="field">
                    <label class="field-label" for="rep-tech">Penanggung jawab</label>
                    <div class="select-wrap">
                        <select id="rep-tech" name="technician" class="select-control">
                            <option value="Budi — Teknisi">Budi — Teknisi</option>
                            <option value="Dimas — Teknisi">Dimas — Teknisi</option>
                            <option value="Admin StudioKu">Admin StudioKu</option>
                        </select>
                    </div>
                </div>

                <div class="field">
                    <label class="field-label" for="rep-target">Target selesai</label>
                    <div class="select-wrap">
                        <select id="rep-target" name="target_date" class="select-control">
                            <option value="3 November 2026">3 November 2026</option>
                            <option value="4 November 2026">4 November 2026</option>
                            <option value="5 November 2026">5 November 2026</option>
                        </select>
                    </div>
                </div>

                <div class="field">
                    <label class="field-label" for="rep-note">Catatan perbaikan</label>
                    <textarea id="rep-note" name="admin_note" class="textarea-control">{{ $selected['admin_note'] ?: 'Penggantian konektor selesai. Lakukan pengujian suara sebelum mengembalikan alat ke studio.' }}</textarea>
                </div>

                <div>
                    <button type="submit" class="btn btn--primary btn--lg">Simpan progres</button>
                </div>

                <div>
                    <button type="submit" name="status" value="Selesai Diperbaiki" class="btn btn--secondary btn--lg">
                        Tandai selesai diperbaiki
                    </button>
                </div>
            </form>

            <x-inline-alert
                title="Uji alat sebelum menyelesaikan laporan"
                copy="Setelah perbaikan dinyatakan selesai, perbarui kondisi alat di Inventaris Alat dan beri tahu pelanggan."
            />
        </aside>
    </div>
@endsection
