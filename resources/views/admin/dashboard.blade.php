@extends('layouts.admin')

@section('title', 'Dashboard Admin — Studio Positif')
@section('workspace', 'Dashboard')

@section('content')
    <div class="page-heading">
        <div class="title-group">
            <p class="eyebrow">ADMIN / 12</p>
            <h1 class="page-title">Dashboard</h1>
            <p class="page-copy">Ringkasan operasional · Senin, 2 November 2026</p>
        </div>
        <button type="button" class="btn btn--secondary btn--lg" data-print-proof>
            <span>Unduh ringkasan</span>
            <img src="{{ asset('icons/download.svg') }}" alt="" width="16" height="16">
        </button>
    </div>

    <!-- KPI Grid -->
    <section class="grid-4">
        <article class="kpi-card">
            <p class="kpi-card__label">Reservasi hari ini</p>
            <p class="kpi-card__value">12</p>
            <p class="kpi-card__meta">8 dikonfirmasi · 4 menunggu</p>
        </article>

        <article class="kpi-card">
            <p class="kpi-card__label">Pendapatan hari ini</p>
            <p class="kpi-card__value">Rp2.400.000</p>
            <p class="kpi-card__meta">Dari 24 jam reservasi</p>
        </article>

        <article class="kpi-card">
            <p class="kpi-card__label">Studio tersedia</p>
            <p class="kpi-card__value">2 / 3</p>
            <p class="kpi-card__meta">1 studio sedang digunakan</p>
        </article>

        <article class="kpi-card">
            <p class="kpi-card__label">Laporan aktif</p>
            <p class="kpi-card__value">3</p>
            <p class="kpi-card__meta">1 baru · 2 diproses</p>
        </article>
    </section>

    <!-- Reservasi terbaru -->
    <section class="section-card">
        <div class="section-heading">
            <h2 class="section-title">Reservasi terbaru</h2>
            <p class="section-subtitle">Prioritaskan reservasi yang masih menunggu konfirmasi.</p>
        </div>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Reservasi / Pemesan</th>
                        <th>Studio</th>
                        <th>Jadwal</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reservations as $res)
                        <tr>
                            <td style="font-weight:600;">
                                <p>{{ $res['code'] }}</p>
                                <p>{{ $res['customer_name'] }}</p>
                            </td>
                            <td>{{ $res['studio_short'] }}</td>
                            <td>{{ $res['date_short'] }} · {{ $res['start_time'] }}–{{ $res['end_time'] }}</td>
                            <td>Rp{{ number_format($res['total'], 0, ',', '.') }}</td>
                            <td>
                                <span class="badge {{ $res['status'] === 'Dikonfirmasi' ? 'badge--active' : '' }}">
                                    {{ $res['status'] }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div>
            <a href="{{ route('admin.reservations.index') }}" class="btn btn--secondary btn--lg">
                <span>Kelola semua reservasi</span>
                <img src="{{ asset('icons/arrow-right-dark.svg') }}" alt="" width="16" height="16">
            </a>
        </div>
    </section>

    <!-- Bottom 2 Columns -->
    <div class="grid-2">
        <section class="section-card">
            <div class="section-heading">
                <h2 class="section-title">Penggunaan studio</h2>
                <p class="section-subtitle">Jam terpesan hari ini · dari 12 jam operasional</p>
            </div>

            @foreach($studios as $studio)
                @php
                    $booked = $studio['booked_hours_today'] ?? 6;
                    $percent = min(100, (int) round(($booked / 12) * 100));
                @endphp
                <div class="occupancy-metric">
                    <p class="kv-line">
                        <span class="kv-line__key">{{ $studio['short_name'] }} &nbsp;/&nbsp; </span>
                        <span class="kv-line__val">{{ $booked }} jam / 12 jam</span>
                    </p>
                    <div class="occupancy-track">
                        <div class="occupancy-fill" style="width: {{ $percent }}%;"></div>
                    </div>
                </div>
            @endforeach
        </section>

        <section class="section-card">
            <div class="section-heading">
                <h2 class="section-title">Laporan perlu perhatian</h2>
            </div>

            @foreach($activeReports as $report)
                <div style="display:flex;align-items:center;gap:12px;width:100%;">
                    <span class="badge {{ $report['status'] === 'Diproses' ? 'badge--active' : '' }}">
                        {{ $report['status'] }}
                    </span>
                    <span style="font-size:13px;color:#000000;">{{ $report['summary'] }}</span>
                </div>
            @endforeach

            <p class="field-hint">Pembaruan terakhir 2 November 2026 · 09.30 WIB</p>

            <div>
                <a href="{{ route('admin.reports.index') }}" class="btn btn--secondary btn--lg">
                    Tinjau laporan kerusakan
                </a>
            </div>
        </section>
    </div>
@endsection
