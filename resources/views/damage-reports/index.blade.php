@extends('layouts.customer')

@section('title', 'Lapor Kerusakan — Studio Positif')

@section('content')
    <div class="page-heading">
        <div class="title-group">
            <p class="eyebrow">STUDIO POSITIF</p>
            <h1 class="page-title page-title--navy">Lapor Kerusakan</h1>
            <p class="page-copy">Bantu kami menjaga peralatan tetap prima untuk semua musisi.</p>
        </div>
    </div>

    <div class="content-columns">
        <!-- Form Buat laporan baru -->
        <div class="col-flex">
            <form action="{{ route('damage-reports.store') }}" method="POST" enctype="multipart/form-data" class="section-card">
                @csrf
                <div class="section-heading">
                    <h2 class="section-title section-title--navy">Buat laporan baru</h2>
                    <p class="section-subtitle">Pilih reservasi yang terkait dengan peralatan bermasalah.</p>
                </div>

                <div class="field">
                    <label class="field-label field-label--navy" for="dmg-res">Reservasi *</label>
                    <div class="select-wrap">
                        <select id="dmg-res" name="reservation_code" class="select-control">
                            @foreach($reservations as $res)
                                <option value="{{ $res['code'] }}" @selected(request('reservation', 'RSV-261025-018') === $res['code'])>
                                    {{ $res['code'] }} · {{ $res['date_short'] }} 2026
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid-2">
                    <div class="field">
                        <label class="field-label field-label--navy" for="dmg-studio">Studio *</label>
                        <div class="select-wrap">
                            <select id="dmg-studio" name="studio_slug" class="select-control">
                                @foreach($studios as $st)
                                    <option value="{{ $st['slug'] }}" @selected($st['slug'] === 'studio-b')>{{ $st['name'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="field">
                        <label class="field-label field-label--navy" for="dmg-equipment">Peralatan *</label>
                        <div class="select-wrap">
                            <select id="dmg-equipment" name="equipment" class="select-control">
                                <option value="Mikrofon Shure SM58 · MIC-04">Mikrofon Shure SM58 · MIC-04</option>
                                <option value="Drum Pearl Export · DRM-01">Drum Pearl Export · DRM-01</option>
                                <option value="Marshall MG100 · AMP-01">Marshall MG100 · AMP-01</option>
                                <option value="Keyboard Roland · KEY-02">Keyboard Roland · KEY-02</option>
                                <option value="Pedal Drum Tama · DRM-03">Pedal Drum Tama · DRM-03</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="field">
                    <label class="field-label field-label--navy" for="dmg-desc">Deskripsi kerusakan *</label>
                    <textarea id="dmg-desc" name="description" class="textarea-control">{{ old('description', 'Suara mikrofon terputus-putus saat kabel digerakkan. Sudah mencoba kabel lain, masalah tetap muncul.') }}</textarea>
                    @error('description')<p class="field-error">! {{ $message }}</p>@enderror
                    <p class="field-hint">Jelaskan kondisi alat dan kapan kerusakan terjadi.</p>
                </div>

                <div class="upload-field">
                    <img src="{{ asset('icons/upload-cloud-28.svg') }}" alt="" width="28" height="28">
                    <p style="font-size:14px;font-weight:700;color:#0a2947;">Tambahkan foto kerusakan</p>
                    <p id="dmg-file-label" class="field-hint">Maksimal 3 foto · JPG/PNG · 5 MB per foto</p>
                    <input id="dmg-file-input" type="file" name="photos[]" accept="image/png,image/jpeg" multiple hidden>
                    <button type="button" class="btn btn--secondary btn--sm" style="border-color:#141414;color:#141414;" data-file-trigger="dmg-file-input" data-file-label="dmg-file-label">
                        Pilih file
                    </button>
                </div>

                <div>
                    <button type="submit" class="btn btn--dark btn--lg">
                        <span>Kirim laporan</span>
                        <img src="{{ asset('icons/send-16.svg') }}" alt="" width="16" height="16">
                    </button>
                </div>
            </form>
        </div>

        <!-- Sebelum mengirim -->
        <aside class="guidance-sidebar">
            <section class="section-card">
                <div class="section-heading">
                    <h2 class="section-title section-title--navy">Sebelum mengirim</h2>
                </div>

                <p style="font-size:14px;line-height:1.5;color:#0a2947;">1. Pastikan studio dan alat sudah sesuai.</p>
                <p style="font-size:14px;line-height:1.5;color:#0a2947;">2. Jelaskan masalah dengan detail.</p>
                <p style="font-size:14px;line-height:1.5;color:#0a2947;">3. Sertakan foto jika memungkinkan.</p>

                <x-inline-alert
                    title="Keselamatan lebih penting"
                    copy="Hentikan penggunaan alat yang bermasalah. Jangan mencoba memperbaiki alat sendiri."
                    :navy-title="true"
                />

                <p class="field-hint">
                    Admin akan meninjau laporan maksimal 1 × 24 jam. Status dapat dilihat di riwayat laporan.
                </p>
            </section>
        </aside>
    </div>

    <!-- Riwayat laporan saya -->
    <section class="section-card">
        <div class="section-heading">
            <h2 class="section-title section-title--navy">Riwayat laporan saya</h2>
            <p class="section-subtitle">Pantau tindak lanjut kerusakan yang pernah kamu laporkan.</p>
        </div>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Laporan</th>
                        <th>Studio / Alat</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach(array_slice($reports, 0, 3) as $report)
                        @php
                            $isProcessing = $report['status'] === 'Diproses';
                        @endphp
                        <tr>
                            <td style="font-weight:600;color:#0a2947;">{{ $report['code'] }}</td>
                            <td style="color:#0a2947;">{{ $report['studio_label'] }}</td>
                            <td style="color:#0a2947;">{{ $report['date'] }}</td>
                            <td>
                                <span class="badge {{ $isProcessing ? 'badge--dark' : '' }}">{{ $report['status'] }}</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div>
            <a href="{{ route('admin.reports.index', ['code' => $reports[0]['code'] ?? 'LPR-026']) }}" class="btn btn--secondary btn--lg" style="border-color:#141414;color:#141414;">
                Lihat detail {{ $reports[0]['code'] ?? 'LPR-026' }}
            </a>
        </div>
    </section>
@endsection
