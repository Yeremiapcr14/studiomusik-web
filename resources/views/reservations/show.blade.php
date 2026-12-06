@extends('layouts.customer')

@section('title', 'Detail Reservasi '.$reservation['code'].' — Studio Positif')

@section('content')
    <div class="page-heading">
        <div class="title-group">
            <p class="eyebrow">STUDIO POSITIF</p>
            <h1 class="page-title">Detail Reservasi</h1>
            <p class="page-copy">
                <a href="{{ route('reservations.index') }}">Reservasi Saya</a> / {{ $reservation['code'] }}
            </p>
        </div>
        <button type="button" class="btn btn--secondary btn--lg" data-print-proof>
            <span>Unduh bukti</span>
            <img src="{{ asset('icons/download.svg') }}" alt="" width="16" height="16">
        </button>
    </div>

    @php
        $headline = match ($reservation['status']) {
            'Dikonfirmasi' => 'Jadwal latihanmu sudah dikonfirmasi.',
            'Menunggu' => 'Reservasi sedang menunggu konfirmasi admin.',
            'Selesai' => 'Sesi latihanmu telah selesai.',
            default => 'Reservasi ini telah dibatalkan.',
        };
        $badgeClass = $reservation['status'] === 'Dikonfirmasi' ? 'badge--active' : '';
        $paymentStatus = $reservation['payment_status'] ?? 'Belum Dibayar';
        $paymentBadgeClass = $paymentStatus === 'Sudah Masuk' ? 'badge--active' : '';
    @endphp

    <!-- Confirmation Banner -->
    <section class="section-card">
        <div style="display:flex;align-items:center;gap:16px;width:100%;">
            <img src="{{ asset('icons/circle-check-40.svg') }}" alt="" width="40" height="40" style="flex-shrink:0;">
            <div style="flex:1;min-width:0;display:flex;flex-direction:column;gap:4px;">
                <h2 style="font-size:24px;font-weight:700;line-height:1.4;color:#000000;">{{ $headline }}</h2>
                <p style="font-size:14px;line-height:1.5;color:#686868;">
                    Kode reservasi: {{ $reservation['code'] }} · Dibuat {{ $reservation['created_at'] }}
                </p>
            </div>
        </div>
        <div class="pill-tabs">
            <span class="badge {{ $badgeClass }}">{{ $reservation['status'] }}</span>
            <span class="badge {{ $paymentBadgeClass }}">Pembayaran: {{ $paymentStatus }}</span>
        </div>
    </section>

    <!-- Two Columns Info & Payment/Timeline -->
    <div class="content-columns">
        <div class="col-flex">
            <section class="section-card">
                <div class="section-heading">
                    <h2 class="section-title">{{ $reservation['studio_name'] }}</h2>
                </div>

                <p class="kv-line">
                    <span class="kv-line__key">Tanggal &nbsp;/&nbsp; </span>
                    <span class="kv-line__val">{{ $reservation['date_full'] }}</span>
                </p>
                <p class="kv-line">
                    <span class="kv-line__key">Jam latihan &nbsp;/&nbsp; </span>
                    <span class="kv-line__val">{{ $reservation['start_time'] }}–{{ $reservation['end_time'] }} WIB</span>
                </p>
                <p class="kv-line">
                    <span class="kv-line__key">Durasi &nbsp;/&nbsp; </span>
                    <span class="kv-line__val">{{ $reservation['duration'] }} jam</span>
                </p>
                <p class="kv-line">
                    <span class="kv-line__key">Kapasitas &nbsp;/&nbsp; </span>
                    <span class="kv-line__val">Maksimal 6 orang</span>
                </p>
                <p class="kv-line">
                    <span class="kv-line__key">Lokasi &nbsp;/&nbsp; </span>
                    <span class="kv-line__val">Jl. Melodi No. 12, Bandung</span>
                </p>

                <div>
                    <a href="{{ route('studios.show', $reservation['studio_slug']) }}" class="btn btn--secondary btn--lg">
                        Lihat detail studio
                    </a>
                </div>
            </section>

            <section class="section-card">
                <div class="section-heading">
                    <h2 class="section-title">Data pemesan</h2>
                </div>

                <p class="kv-line">
                    <span class="kv-line__key">Nama &nbsp;/&nbsp; </span>
                    <span class="kv-line__val">{{ $reservation['customer_name'] }}</span>
                </p>
                <p class="kv-line">
                    <span class="kv-line__key">Band &nbsp;/&nbsp; </span>
                    <span class="kv-line__val">{{ $reservation['band_name'] }}</span>
                </p>
                <p class="kv-line">
                    <span class="kv-line__key">Email &nbsp;/&nbsp; </span>
                    <span class="kv-line__val">{{ $reservation['email'] }}</span>
                </p>
                <p class="kv-line">
                    <span class="kv-line__key">WhatsApp &nbsp;/&nbsp; </span>
                    <span class="kv-line__val">{{ $reservation['whatsapp'] }}</span>
                </p>
                <p class="section-subtitle">Catatan: {{ $reservation['notes'] }}</p>
            </section>

            <!-- Bukti Transaksi & Rekening / QRIS -->
            <section class="section-card">
                <div class="section-heading">
                    <h2 class="section-title">Bukti transaksi &amp; pembayaran</h2>
                    <p class="section-subtitle">Informasi rekening tujuan dan bukti transaksi yang kamu unggah.</p>
                </div>

                <div class="grid-2">
                    <div style="background:#f5f5f5;border:1px solid #d5d5d5;border-radius:16px;padding:16px;display:flex;flex-direction:column;gap:8px;">
                        <p style="font-size:13px;font-weight:700;color:#0a2947;">Rekening Tujuan Studio Positif</p>
                        @foreach($paymentChannels['banks'] as $bank)
                            <p class="kv-line">
                                <span class="kv-line__key">{{ $bank['bank'] }} &nbsp;/&nbsp; </span>
                                <span class="kv-line__val">{{ $bank['account_number'] }}</span>
                            </p>
                        @endforeach
                        <p class="field-hint">a.n. Studio Positif (StudioKu)</p>
                    </div>

                    <div style="background:#f5f5f5;border:1px solid #d5d5d5;border-radius:16px;padding:16px;display:flex;align-items:center;gap:12px;">
                        <img src="{{ asset($paymentChannels['qris']['image']) }}" alt="QRIS Studio Positif" width="84" height="84" style="border-radius:8px;flex-shrink:0;">
                        <div>
                            <p style="font-size:13px;font-weight:700;color:#0a2947;">QRIS Studio Positif</p>
                            <p class="field-hint">Scan QRIS senilai Rp{{ number_format($reservation['total'], 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>

                @if(!empty($reservation['payment_proof']))
                    <div style="background:#f5f5f5;border:1px solid #d5d5d5;border-radius:16px;padding:16px;display:flex;flex-direction:column;gap:12px;">
                        <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;">
                            <div>
                                <p style="font-size:14px;font-weight:700;color:#000000;">Bukti transaksi terunggah</p>
                                <p class="field-hint">
                                    Diunggah: {{ $reservation['payment_uploaded_at'] ?? '-' }}
                                    @if(!empty($reservation['payment_verified_at']))
                                        · Diverifikasi: {{ $reservation['payment_verified_at'] }}
                                    @endif
                                </p>
                            </div>
                            <span class="badge {{ $paymentBadgeClass }}">{{ $paymentStatus }}</span>
                        </div>
                        @if(str_ends_with(strtolower($reservation['payment_proof']), '.pdf'))
                            <a href="{{ asset($reservation['payment_proof']) }}" target="_blank" class="btn btn--secondary btn--sm">Lihat dokumen bukti (PDF)</a>
                        @else
                            <img src="{{ asset($reservation['payment_proof']) }}" alt="Bukti transaksi {{ $reservation['code'] }}" style="width:100%;max-height:280px;object-fit:contain;border-radius:12px;background:#ffffff;border:1px solid #d5d5d5;">
                        @endif
                    </div>
                @else
                    <x-inline-alert
                        title="Belum ada bukti transaksi"
                        copy="Silakan lakukan transfer ke rekening / QRIS di atas lalu unggah bukti transaksi agar admin dapat mengonfirmasi jadwalmu."
                    />
                @endif

                @if($reservation['status'] !== 'Dibatalkan')
                    <form action="{{ route('reservations.upload-proof', $reservation['code']) }}" method="POST" enctype="multipart/form-data" style="display:flex;flex-direction:column;gap:16px;width:100%;">
                        @csrf
                        <div class="field">
                            <label class="field-label" for="detail-pay-method">Metode pembayaran</label>
                            <div class="select-wrap">
                                <select id="detail-pay-method" name="payment_method" class="select-control">
                                    <option value="Transfer Bank BCA (1234-5678-90)" @selected(($reservation['payment_method'] ?? '') === 'Transfer Bank BCA (1234-5678-90)')>Transfer Bank BCA (1234-5678-90)</option>
                                    <option value="Transfer Bank Mandiri (9876-5432-10)" @selected(($reservation['payment_method'] ?? '') === 'Transfer Bank Mandiri (9876-5432-10)')>Transfer Bank Mandiri (9876-5432-10)</option>
                                    <option value="QRIS Studio Positif" @selected(($reservation['payment_method'] ?? '') === 'QRIS Studio Positif')>QRIS Studio Positif</option>
                                </select>
                            </div>
                        </div>

                        <div class="upload-field">
                            <img src="{{ asset('icons/upload-cloud-28.svg') }}" alt="" width="28" height="28">
                            <p style="font-size:14px;font-weight:700;color:#0a2947;">
                                {{ !empty($reservation['payment_proof']) ? 'Perbarui bukti transaksi' : 'Unggah bukti transaksi' }}
                            </p>
                            <p id="detail-proof-label" class="field-hint">JPG, PNG, atau PDF · maksimal 5 MB</p>
                            <input id="detail-proof-input" type="file" name="payment_proof" accept="image/png,image/jpeg,application/pdf" hidden>
                            <div style="display:flex;flex-wrap:wrap;gap:8px;justify-content:center;">
                                <button type="button" class="btn btn--secondary btn--sm" data-file-trigger="detail-proof-input" data-file-label="detail-proof-label">
                                    Pilih file
                                </button>
                                <button type="submit" class="btn btn--primary btn--sm">
                                    <span>Kirim bukti</span>
                                    <img src="{{ asset('icons/send-16.svg') }}" alt="" width="16" height="16">
                                </button>
                            </div>
                            @error('payment_proof')<p class="field-error">! {{ $message }}</p>@enderror
                        </div>
                    </form>
                @endif
            </section>
        </div>

        <aside class="detail-sidebar">
            <section class="section-card">
                <div class="section-heading">
                    <h2 class="section-title">Rincian biaya</h2>
                </div>

                <p class="kv-line">
                    <span class="kv-line__key">{{ $reservation['duration'] }} jam × Rp{{ number_format($reservation['rate'], 0, ',', '.') }} &nbsp;/&nbsp; </span>
                    <span class="kv-line__val">Rp{{ number_format($reservation['total'], 0, ',', '.') }}</span>
                </p>
                <p class="kv-line">
                    <span class="kv-line__key">Biaya layanan &nbsp;/&nbsp; </span>
                    <span class="kv-line__val">Rp0</span>
                </p>
                <p class="kv-line">
                    <span class="kv-line__key">Total &nbsp;/&nbsp; </span>
                    <span class="kv-line__val">Rp{{ number_format($reservation['total'], 0, ',', '.') }}</span>
                </p>
                <p class="kv-line">
                    <span class="kv-line__key">Metode &nbsp;/&nbsp; </span>
                    <span class="kv-line__val">{{ $reservation['payment_method'] ?? 'Transfer Bank BCA (1234-5678-90)' }}</span>
                </p>
                <p class="kv-line">
                    <span class="kv-line__key">Status bayar &nbsp;/&nbsp; </span>
                    <span class="kv-line__val">{{ $paymentStatus }}</span>
                </p>
            </section>

            <section class="section-card">
                <div class="section-heading">
                    <h2 class="section-title">Status reservasi</h2>
                </div>

                <div class="step-list">
                    <div class="step-item">
                        <div class="step-marker">
                            <div class="step-circle">01</div>
                            <div class="step-line"></div>
                        </div>
                        <div class="step-copy">
                            <p class="step-copy__title" style="color:#000000;">Reservasi dibuat</p>
                            <p class="step-copy__desc">{{ $reservation['created_time'] }}</p>
                        </div>
                    </div>

                    <div class="step-item">
                        <div class="step-marker">
                            <div class="step-circle">02</div>
                            <div class="step-line"></div>
                        </div>
                        <div class="step-copy">
                            <p class="step-copy__title" style="color:#000000;">Verifikasi pembayaran &amp; admin</p>
                            <p class="step-copy__desc">{{ $reservation['confirmed_time'] }}</p>
                        </div>
                    </div>

                    <div class="step-item">
                        <div class="step-marker">
                            <div class="step-circle">03</div>
                        </div>
                        <div class="step-copy">
                            <p class="step-copy__title" style="color:#000000;">Siap untuk latihan</p>
                            <p class="step-copy__desc">{{ $reservation['date_short'] }} 2026 · {{ $reservation['start_time'] }} WIB</p>
                        </div>
                    </div>
                </div>
            </section>
        </aside>
    </div>

    <!-- Kelola reservasi -->
    <section class="section-card">
        <div class="section-heading">
            <h2 class="section-title">Kelola reservasi</h2>
        </div>

        <x-inline-alert
            title="Pembatalan tersedia hingga {{ $reservation['cancel_deadline'] }}"
            copy="Reservasi dapat dibatalkan maksimal 6 jam sebelum jadwal. Hubungi admin jika membutuhkan bantuan."
        />

        <div class="hero-actions">
            @if(in_array($reservation['status'], ['Dikonfirmasi', 'Menunggu'], true))
                <button type="button" class="btn btn--secondary btn--lg" data-modal-open="cancel-booking-modal">
                    Batalkan reservasi
                </button>
            @endif
            <a href="{{ route('damage-reports.index', ['reservation' => $reservation['code']]) }}" class="btn btn--secondary btn--lg">
                Lapor kerusakan
            </a>
        </div>
    </section>

    <!-- Cancel Booking Modal -->
    <div id="cancel-booking-modal" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="cancel-modal-title">
        <form action="{{ route('reservations.cancel', $reservation['code']) }}" method="POST" class="modal-card">
            @csrf
            <div class="modal-heading">
                <h2 id="cancel-modal-title" class="modal-title">Batalkan reservasi?</h2>
                <button type="button" class="modal-close" data-modal-close="cancel-booking-modal" aria-label="Tutup">
                    <img src="{{ asset('icons/x-20.svg') }}" alt="" width="20" height="20">
                </button>
            </div>

            <p class="hero-copy">
                Jadwal ini akan dilepas dan dapat dipesan oleh pelanggan lain. Tindakan ini tidak dapat dibatalkan.
            </p>

            <div class="modal-summary">
                <p style="font-size:14px;font-weight:700;color:#000000;">{{ $reservation['studio_name'] }}</p>
                <div style="font-size:13px;line-height:1.5;color:#686868;">
                    <p>{{ $reservation['code'] }}</p>
                    <p>{{ str_replace(['Senin, ', 'Rabu, ', 'Minggu, '], '', $reservation['date_full']) }} · {{ $reservation['start_time'] }}–{{ $reservation['end_time'] }} WIB</p>
                </div>
            </div>

            <div class="field">
                <label class="field-label" for="cancel-reason">Alasan pembatalan</label>
                <div class="select-wrap">
                    <select id="cancel-reason" name="reason" class="select-control">
                        <option value="Jadwal latihan berubah">Jadwal latihan berubah</option>
                        <option value="Anggota band berhalangan hadir">Anggota band berhalangan hadir</option>
                        <option value="Salah memilih studio atau jam">Salah memilih studio atau jam</option>
                    </select>
                </div>
            </div>

            <div class="modal-actions">
                <button type="button" class="btn btn--secondary btn--lg" data-modal-close="cancel-booking-modal">
                    Tetap reservasi
                </button>
                <button type="submit" class="btn btn--primary btn--lg">
                    Ya, batalkan
                </button>
            </div>
        </form>
    </div>
@endsection
