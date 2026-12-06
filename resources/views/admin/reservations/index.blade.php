@extends('layouts.admin')

@section('title', 'Kelola Reservasi — Admin StudioKu')
@section('workspace', 'Kelola Reservasi')

@section('content')
    <div class="page-heading">
        <div class="title-group">
            <p class="eyebrow">ADMIN / 16</p>
            <h1 class="page-title">Kelola Reservasi</h1>
            <p class="page-copy">Tinjau, konfirmasi, dan kelola seluruh reservasi pelanggan.</p>
        </div>
        <button type="button" class="btn btn--secondary btn--lg" data-print-proof>
            <span>Ekspor data</span>
            <img src="{{ asset('icons/download.svg') }}" alt="" width="16" height="16">
        </button>
    </div>

    <!-- Filter Card -->
    <section class="section-card">
        <form action="{{ route('admin.reservations.index') }}" method="GET" style="display:flex;flex-direction:column;gap:20px;width:100%;">
            <input type="hidden" name="status" value="{{ $filters['status'] }}">
            <div class="grid-3">
                <div class="field">
                    <label class="field-label" for="adm-res-q">Cari reservasi</label>
                    <input id="adm-res-q" type="text" name="q" value="{{ $filters['q'] }}" placeholder="Kode, nama, atau email..." class="input-control">
                </div>

                <div class="field">
                    <label class="field-label" for="adm-res-date">Tanggal</label>
                    <div class="select-wrap">
                        <select id="adm-res-date" name="date" class="select-control" onchange="this.form.submit()">
                            <option value="all" @selected($filters['date'] === 'all')>Semua tanggal</option>
                            <option value="2026-11-02" @selected($filters['date'] === '2026-11-02')>2 November 2026</option>
                            <option value="2026-11-04" @selected($filters['date'] === '2026-11-04')>4 November 2026</option>
                            <option value="2026-10-25" @selected($filters['date'] === '2026-10-25')>25 Oktober 2026</option>
                        </select>
                    </div>
                </div>

                <div class="field">
                    <label class="field-label" for="adm-res-studio">Studio</label>
                    <div class="select-wrap">
                        <select id="adm-res-studio" name="studio" class="select-control" onchange="this.form.submit()">
                            <option value="all" @selected($filters['studio'] === 'all')>Semua studio</option>
                            @foreach($studios as $st)
                                <option value="{{ $st['slug'] }}" @selected($filters['studio'] === $st['slug'])>{{ $st['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="pill-tabs">
                @foreach(['Semua', 'Menunggu', 'Dikonfirmasi', 'Selesai', 'Dibatalkan'] as $stTab)
                    <a href="{{ route('admin.reservations.index', array_merge(request()->query(), ['status' => $stTab])) }}"
                       class="btn btn--sm {{ $filters['status'] === $stTab ? 'btn--primary' : 'btn--secondary' }}">
                        {{ $stTab }} ({{ $counts[$stTab] ?? 0 }})
                    </a>
                @endforeach
            </div>
        </form>
    </section>

    <!-- Daftar reservasi -->
    <section class="section-card">
        <div class="section-heading">
            <h2 class="section-title">Daftar reservasi</h2>
            <p class="section-subtitle">Menampilkan {{ count($reservations) }} dari {{ $counts['Semua'] }} reservasi · Terbaru lebih dahulu</p>
        </div>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Kode / Pemesan</th>
                        <th>Studio / Jadwal</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reservations as $res)
                        <tr>
                            <td style="font-weight:600;">
                                <p>{{ $res['code'] }}</p>
                                <p>{{ $res['customer_name'] }}</p>
                            </td>
                            <td>
                                <p>{{ $res['studio_short'] }}</p>
                                <p>{{ $res['date_short'] }} · {{ $res['start_time'] }}–{{ $res['end_time'] }}</p>
                            </td>
                            <td>Rp{{ number_format($res['total'], 0, ',', '.') }}</td>
                            <td>
                                <span class="badge {{ $res['status'] === 'Dikonfirmasi' ? 'badge--active' : '' }}">
                                    {{ $res['status'] }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.reservations.index', array_merge(request()->query(), ['code' => $res['code']])) }}" style="font-weight:600;color:#0a2947;">
                                    @if($res['status'] === 'Menunggu')
                                        Detail · Konfirmasi
                                    @elseif($res['status'] === 'Dikonfirmasi')
                                        Detail · Batalkan
                                    @else
                                        Lihat detail
                                    @endif
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="pagination pagination--left">
            <a href="{{ route('admin.reservations.index') }}" class="btn btn--secondary btn--sm">←</a>
            <a href="{{ route('admin.reservations.index') }}" class="btn btn--primary btn--sm">1</a>
            <a href="{{ route('admin.reservations.index') }}" class="btn btn--secondary btn--sm">2</a>
            <a href="{{ route('admin.reservations.index') }}" class="btn btn--secondary btn--sm">3</a>
            <a href="{{ route('admin.reservations.index') }}" class="btn btn--secondary btn--sm">→</a>
        </div>
    </section>

    <!-- Detail reservasi -->
    <section class="section-card">
        <div class="section-heading">
            <h2 class="section-title">Detail reservasi · {{ $selected['code'] }}</h2>
            <p class="section-subtitle">Panel detail untuk reservasi yang dipilih.</p>
        </div>

        <div>
            <span class="badge {{ $selected['status'] === 'Dikonfirmasi' ? 'badge--active' : '' }}">
                {{ $selected['status'] }}
            </span>
        </div>

        <div class="grid-2">
            <div style="display:flex;flex-direction:column;gap:16px;">
                <p class="kv-line">
                    <span class="kv-line__key">Pemesan &nbsp;/&nbsp; </span>
                    <span class="kv-line__val">{{ $selected['customer_name'] }} / {{ $selected['band_name'] }}</span>
                </p>
                <p class="kv-line">
                    <span class="kv-line__key">Kontak &nbsp;/&nbsp; </span>
                    <span class="kv-line__val">{{ $selected['whatsapp'] }}</span>
                </p>
                <p class="kv-line">
                    <span class="kv-line__key">Email &nbsp;/&nbsp; </span>
                    <span class="kv-line__val">{{ $selected['email'] }}</span>
                </p>
                <p class="kv-line">
                    <span class="kv-line__key">Studio &nbsp;/&nbsp; </span>
                    <span class="kv-line__val">{{ $selected['studio_short'] }}</span>
                </p>
                <p class="kv-line">
                    <span class="kv-line__key">Jadwal &nbsp;/&nbsp; </span>
                    <span class="kv-line__val">{{ $selected['date_short'] }} 2026 · {{ $selected['start_time'] }}–{{ $selected['end_time'] }}</span>
                </p>
            </div>

            <form action="{{ route('admin.reservations.status', $selected['code']) }}" method="POST" style="display:flex;flex-direction:column;gap:16px;">
                @csrf
                <p class="kv-line">
                    <span class="kv-line__key">Durasi &nbsp;/&nbsp; </span>
                    <span class="kv-line__val">{{ $selected['duration'] }} jam × Rp{{ number_format($selected['rate'], 0, ',', '.') }}</span>
                </p>
                <p class="kv-line">
                    <span class="kv-line__key">Total &nbsp;/&nbsp; </span>
                    <span class="kv-line__val">Rp{{ number_format($selected['total'], 0, ',', '.') }}</span>
                </p>
                <p class="kv-line">
                    <span class="kv-line__key">Pembayaran &nbsp;/&nbsp; </span>
                    <span class="kv-line__val">Bayar di studio</span>
                </p>

                <div class="field">
                    <label class="field-label" for="adm-res-note">Catatan admin</label>
                    <input id="adm-res-note" type="text" name="admin_note" value="{{ $selected['admin_note'] ?? '' }}" placeholder="Tambahkan catatan internal..." class="input-control">
                </div>

                <div style="display:flex;flex-wrap:wrap;gap:8px;">
                    <button type="submit" name="status" value="Dikonfirmasi" class="btn btn--primary btn--lg">
                        <span>Konfirmasi</span>
                        <img src="{{ asset('icons/check-16.svg') }}" alt="" width="16" height="16">
                    </button>
                    <button type="submit" name="status" value="Dibatalkan" class="btn btn--secondary btn--lg">
                        Batalkan
                    </button>
                </div>
            </form>
        </div>

        <x-inline-alert
            title="Periksa jadwal sebelum mengonfirmasi"
            copy="Konfirmasi akan memperbarui status reservasi dan mengirim pemberitahuan ke pelanggan."
        />
    </section>
@endsection
