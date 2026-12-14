@extends('layouts.customer')

@section('title', 'Buat Reservasi — Studio Positif')

@section('content')
    <div class="page-heading">
        <div class="title-group">
            <p class="eyebrow">STUDIO POSITIF</p>
            <h1 class="page-title">Buat Reservasi</h1>
            <p class="page-copy">Lengkapi jadwal dan data kontak untuk sesi latihanmu.</p>
        </div>
    </div>

    <div class="pill-tabs">
        <a href="{{ route('calendar.index') }}" class="btn btn--secondary btn--sm">1 · Pilih jadwal</a>
        <span class="btn btn--primary btn--sm">2 · Data reservasi</span>
        <span class="btn btn--secondary btn--sm">3 · Konfirmasi</span>
    </div>

    @if($errors->has('duplicate') || $errors->has('start_time') || $errors->has('customer_name'))
        <x-inline-alert
            title="Reservasi tidak dapat diproses"
            :copy="$errors->first('duplicate') ?: ($errors->first('start_time') ?: $errors->first('customer_name'))"
        />
    @endif

    <form id="booking-create-form" action="{{ route('reservations.store') }}" method="POST" enctype="multipart/form-data" class="content-columns">
        @csrf

        <div class="col-flex">
            <!-- Jadwal latihan -->
            <section class="section-card">
                <div class="section-heading">
                    <h2 class="section-title">Jadwal latihan</h2>
                    <p class="section-subtitle">Pastikan studio dan waktu latihan sudah sesuai.</p>
                </div>

                <div class="field">
                    <label class="field-label" for="res-studio">Studio *</label>
                    <div class="select-wrap">
                        <select id="res-studio" name="studio_slug" class="select-control">
                            @foreach($studios as $studio)
                                <option value="{{ $studio['slug'] }}"
                                        data-name="{{ $studio['name'] }}"
                                        data-price="{{ $studio['price'] }}"
                                        @selected(old('studio_slug', $selectedStudio['slug']) === $studio['slug'])>
                                    {{ $studio['name'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid-2">
                    <div class="field">
                        <label class="field-label" for="res-date">Tanggal (hari, tanggal, bulan, tahun) *</label>
                        <input id="res-date" type="date" name="date" value="{{ old('date', $selectedDateKey) }}" class="input-control">
                        <p id="booking-date-human" class="field-hint">{{ $selectedDateFull }}</p>
                    </div>

                    <div class="field">
                        <label class="field-label" for="res-start">Jam mulai (buka 10.00–23.00 WIB) *</label>
                        <div class="select-wrap">
                            <select id="res-start" name="start_time" class="select-control">
                                @foreach($operatingHours as $tm)
                                    <option value="{{ $tm }}" @selected(old('start_time', $selectedStart) === $tm)>{{ $tm }} WIB</option>
                                @endforeach
                            </select>
                        </div>
                        @error('start_time')<p class="field-error">! {{ $message }}</p>@enderror
                    </div>
                </div>

                <div id="booking-month-picker" class="booking-month-picker" data-initial-year="{{ $calendar['year'] }}" data-initial-month="{{ $calendar['month'] }}">
                    <div class="date-nav">
                        <button type="button" id="booking-month-prev" class="btn btn--secondary btn--sm" aria-label="Bulan sebelumnya">←</button>
                        <p id="booking-month-title" class="date-nav__title">{{ $calendar['month_label'] }}</p>
                        <button type="button" id="booking-month-next" class="btn btn--secondary btn--sm" aria-label="Bulan berikutnya">→</button>
                    </div>
                    <div class="day-selector day-selector--weekdays" aria-hidden="true">
                        @foreach(['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $wd)
                            <span class="day-weekday">{{ $wd }}</span>
                        @endforeach
                    </div>
                    <div id="booking-month-days" class="day-selector">
                        @for($empty = 0; $empty < $calendar['leading_empty']; $empty++)
                            <span class="day-pill day-pill--empty" aria-hidden="true"></span>
                        @endfor
                        @foreach($days as $day)
                            <button type="button"
                                    class="day-pill {{ old('date', $selectedDateKey) === $day['key'] ? 'is-active' : '' }}"
                                    data-pick-date="{{ $day['key'] }}"
                                    title="{{ $day['full'] }}">
                                {{ $day['day_num'] }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="field">
                    <label class="field-label" for="res-duration">Durasi *</label>
                    <div class="select-wrap">
                        <select id="res-duration" name="duration" class="select-control">
                            <option value="1" @selected((int) old('duration', 2) === 1)>1 jam</option>
                            <option value="2" @selected((int) old('duration', 2) === 2)>2 jam</option>
                            <option value="3" @selected((int) old('duration', 2) === 3)>3 jam</option>
                            <option value="4" @selected((int) old('duration', 2) === 4)>4 jam</option>
                        </select>
                    </div>
                    <p id="booking-end-hint" class="field-hint">Sesi berakhir pukul 18.00 WIB.</p>
                </div>

                <div class="inline-alert">
                    <img src="{{ asset('icons/info.svg') }}" alt="" width="20" height="20" style="flex-shrink:0;">
                    <div class="inline-alert__content">
                        <p class="inline-alert__title">Jadwal tersedia</p>
                        <p id="booking-avail-text" class="inline-alert__copy">
                            Studio dapat digunakan pada {{ $selectedDateFull }} pukul {{ $selectedStart }}–{{ str_pad((string) (((int) explode('.', $selectedStart)[0]) + 2), 2, '0', STR_PAD_LEFT) }}.00 WIB.
                        </p>
                    </div>
                </div>
            </section>

            <!-- Data pemesan -->
            <section class="section-card">
                <div class="section-heading">
                    <h2 class="section-title">Data pemesan</h2>
                </div>

                <div class="field">
                    <label class="field-label" for="res-name">Nama lengkap *</label>
                    <input id="res-name" type="text" name="customer_name" value="{{ old('customer_name', $prefill['name']) }}" class="input-control">
                    @error('customer_name')<p class="field-error">! {{ $message }}</p>@enderror
                </div>

                <div class="grid-2">
                    <div class="field">
                        <label class="field-label" for="res-email">Email *</label>
                        <input id="res-email" type="email" name="email" value="{{ old('email', $prefill['email']) }}" class="input-control">
                        @error('email')<p class="field-error">! {{ $message }}</p>@enderror
                    </div>

                    <div class="field">
                        <label class="field-label" for="res-whatsapp">Nomor WhatsApp *</label>
                        <input id="res-whatsapp" type="text" name="whatsapp" value="{{ old('whatsapp', $prefill['whatsapp']) }}" class="input-control">
                        @error('whatsapp')<p class="field-error">! {{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="field">
                    <label class="field-label" for="res-band">Nama band</label>
                    <input id="res-band" type="text" name="band_name" value="{{ old('band_name', $prefill['band']) }}" class="input-control">
                </div>

                <div class="field">
                    <label class="field-label" for="res-notes">Catatan tambahan</label>
                    <textarea id="res-notes" name="notes" class="textarea-control">{{ old('notes', 'Kami membutuhkan 3 mikrofon untuk latihan vokal.') }}</textarea>
                </div>

                <p class="field-hint">* Wajib diisi. Konfirmasi reservasi akan dikirim ke emailmu.</p>
            </section>

            <!-- Pembayaran & Bukti Transaksi -->
            <section class="section-card">
                <div class="section-heading">
                    <h2 class="section-title">Pembayaran &amp; rekening tujuan</h2>
                    <p class="section-subtitle">Klik salah satu kartu metode pembayaran di bawah ini: Cash, QRIS, atau Transfer Bank.</p>
                </div>

                <div class="field">
                    <label class="field-label" for="res-payment-method">Metode pembayaran *</label>
                    <div class="select-wrap">
                        <select id="res-payment-method" name="payment_method" class="select-control">
                            @foreach($paymentChannels['methods'] as $method)
                                <option value="{{ $method['value'] }}" @selected(old('payment_method', 'Cash') === $method['value'])>
                                    {{ $method['label'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @error('payment_method')<p class="field-error">! {{ $message }}</p>@enderror
                </div>

                <div class="grid-3">
                    <div id="payment-cash-panel"
                         class="payment-choice-card {{ old('payment_method', 'Cash') === 'Cash' ? 'is-selected' : '' }}"
                         data-payment-choice="Cash"
                         data-payment-target="res-payment-method"
                         role="button"
                         tabindex="0"
                         aria-pressed="{{ old('payment_method', 'Cash') === 'Cash' ? 'true' : 'false' }}">
                        <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;width:100%;">
                            <p style="font-size:14px;font-weight:700;color:#0a2947;">Cash</p>
                            <span class="badge {{ old('payment_method', 'Cash') === 'Cash' ? 'badge--active' : '' }}" data-payment-badge>
                                {{ old('payment_method', 'Cash') === 'Cash' ? 'Dipilih ✓' : 'Klik pilih' }}
                            </span>
                        </div>
                        <div style="background:#ffffff;border:1px solid #d5d5d5;border-radius:12px;padding:12px;display:flex;flex-direction:column;gap:6px;">
                            <p style="font-size:12px;font-weight:600;color:#000000;">{{ $paymentChannels['cash']['location'] }}</p>
                            <p style="font-size:12px;color:#686868;">{{ $paymentChannels['cash']['note'] }}</p>
                        </div>
                    </div>

                    <div id="payment-qris-panel"
                         class="payment-choice-card {{ old('payment_method') === 'QRIS' ? 'is-selected' : '' }}"
                         data-payment-choice="QRIS"
                         data-payment-target="res-payment-method"
                         role="button"
                         tabindex="0"
                         aria-pressed="{{ old('payment_method') === 'QRIS' ? 'true' : 'false' }}"
                         style="align-items:center;text-align:center;">
                        <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;width:100%;">
                            <p style="font-size:14px;font-weight:700;color:#0a2947;">QRIS</p>
                            <span class="badge {{ old('payment_method') === 'QRIS' ? 'badge--active' : '' }}" data-payment-badge>
                                {{ old('payment_method') === 'QRIS' ? 'Dipilih ✓' : 'Klik pilih' }}
                            </span>
                        </div>
                        <img src="{{ asset($paymentChannels['qris']['image']) }}" alt="QRIS Studio Positif" width="136" height="136" style="border-radius:12px;">
                        <p style="font-size:12px;font-weight:600;color:#000000;">{{ $paymentChannels['qris']['merchant'] }}</p>
                        <p style="font-size:11px;color:#686868;">NMID: {{ $paymentChannels['qris']['nmid'] }}</p>
                    </div>

                    <div id="payment-bank-panel"
                         class="payment-choice-card {{ old('payment_method') === 'Transfer Bank' ? 'is-selected' : '' }}"
                         data-payment-choice="Transfer Bank"
                         data-payment-target="res-payment-method"
                         role="button"
                         tabindex="0"
                         aria-pressed="{{ old('payment_method') === 'Transfer Bank' ? 'true' : 'false' }}">
                        <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;width:100%;">
                            <p style="font-size:14px;font-weight:700;color:#0a2947;">Transfer Bank</p>
                            <span class="badge {{ old('payment_method') === 'Transfer Bank' ? 'badge--active' : '' }}" data-payment-badge>
                                {{ old('payment_method') === 'Transfer Bank' ? 'Dipilih ✓' : 'Klik pilih' }}
                            </span>
                        </div>
                        @foreach($paymentChannels['banks'] as $bank)
                            <div style="background:#ffffff;border:1px solid #d5d5d5;border-radius:12px;padding:12px;display:flex;flex-direction:column;gap:4px;">
                                <p style="font-size:12px;color:#686868;">{{ $bank['bank'] }}</p>
                                <p style="font-size:16px;font-weight:700;color:#0a2947;letter-spacing:0.3px;">{{ $bank['account_number'] }}</p>
                                <p style="font-size:12px;color:#000000;">a.n. {{ $bank['account_holder'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="upload-field">
                    <img src="{{ asset('icons/upload-cloud-28.svg') }}" alt="" width="28" height="28">
                    <p style="font-size:14px;font-weight:700;color:#0a2947;">Unggah bukti transaksi (opsional saat ini)</p>
                    <p id="booking-proof-label" class="field-hint">JPG, PNG, atau PDF · maksimal 5 MB. Bisa juga diunggah di Detail Reservasi.</p>
                    <input id="booking-proof-input" type="file" name="payment_proof" accept="image/png,image/jpeg,application/pdf" hidden>
                    <button type="button" class="btn btn--secondary btn--sm" data-file-trigger="booking-proof-input" data-file-label="booking-proof-label">
                        Pilih bukti transaksi
                    </button>
                    @error('payment_proof')<p class="field-error">! {{ $message }}</p>@enderror
                </div>
            </section>
        </div>

        <!-- Ringkasan reservasi -->
        <aside class="checkout-sidebar">
            <section class="section-card">
                <div class="section-heading">
                    <h2 class="section-title">Ringkasan reservasi</h2>
                </div>

                <h3 id="sum-studio" style="font-size:20px;font-weight:700;line-height:1.5;color:#000000;">{{ $selectedStudio['name'] }}</h3>

                <p class="kv-line">
                    <span class="kv-line__key">Tanggal &nbsp;/&nbsp; </span>
                    <span id="sum-date" class="kv-line__val">{{ $selectedDate }}</span>
                </p>
                <p class="kv-line">
                    <span class="kv-line__key">Waktu &nbsp;/&nbsp; </span>
                    <span id="sum-time" class="kv-line__val">16.00–18.00 WIB</span>
                </p>
                <p class="kv-line">
                    <span class="kv-line__key">Harga per jam &nbsp;/&nbsp; </span>
                    <span id="sum-rate" class="kv-line__val">Rp{{ number_format($selectedStudio['price'], 0, ',', '.') }}</span>
                </p>
                <p class="kv-line">
                    <span class="kv-line__key">Durasi &nbsp;/&nbsp; </span>
                    <span id="sum-duration" class="kv-line__val">2 jam</span>
                </p>
                <p class="kv-line">
                    <span class="kv-line__key">Subtotal &nbsp;/&nbsp; </span>
                    <span id="sum-subtotal" class="kv-line__val">Rp{{ number_format($selectedStudio['price'] * 2, 0, ',', '.') }}</span>
                </p>
                <p class="kv-line">
                    <span class="kv-line__key">Biaya layanan &nbsp;/&nbsp; </span>
                    <span class="kv-line__val">Rp0</span>
                </p>
                <p class="kv-line">
                    <span class="kv-line__key">Metode &nbsp;/&nbsp; </span>
                    <span id="sum-payment-method" class="kv-line__val">{{ old('payment_method', 'Cash') }}</span>
                </p>

                <div>
                    <p id="sum-total" class="big-price">Rp{{ number_format($selectedStudio['price'] * 2, 0, ',', '.') }}</p>
                    <p id="sum-payment-hint" class="field-hint">Total pembayaran · Cash, QRIS, atau Transfer Bank</p>
                </div>

                <label class="checkbox-row">
                    <input type="checkbox" name="agree" value="1" class="checkbox-input" checked>
                    <span>Saya menyetujui syarat reservasi dan kebijakan pembatalan.</span>
                </label>
                @error('agree')<p class="field-error">! {{ $message }}</p>@enderror

                <div>
                    <button type="submit" class="btn btn--primary btn--lg">
                        <span>Konfirmasi reservasi</span>
                        <img src="{{ asset('icons/check-16.svg') }}" alt="" width="16" height="16">
                    </button>
                </div>

                <div>
                    <a href="{{ route('calendar.index') }}" class="btn btn--secondary btn--lg">Kembali ke kalender</a>
                </div>
            </section>

            <x-inline-alert
                title="Kebijakan reservasi"
                copy="Pembatalan maksimal 6 jam sebelum sesi. Admin akan memverifikasi bukti pembayaran yang kamu kirim."
            />
        </aside>
    </form>
@endsection
