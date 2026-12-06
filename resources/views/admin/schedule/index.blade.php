@extends('layouts.admin')

@section('title', 'Jadwal & Ketersediaan — Admin StudioKu')
@section('workspace', 'Jadwal & Ketersediaan')

@section('content')
    <div class="page-heading">
        <div class="title-group">
            <p class="eyebrow">ADMIN / 15</p>
            <h1 class="page-title">Jadwal &amp; Ketersediaan</h1>
            <p class="page-copy">Atur jam latihan, blokir waktu perawatan, dan pantau reservasi.</p>
        </div>
        <a href="#editor-ketersediaan" class="btn btn--dark btn--lg">
            <span>Blokir jadwal</span>
            <img src="{{ asset('icons/plus.svg') }}" alt="" width="16" height="16">
        </a>
    </div>

    <!-- Kalender operasional -->
    <section class="section-card">
        <div class="section-heading">
            <h2 class="section-title">Kalender operasional</h2>
        </div>

        <div class="pill-tabs">
            <a href="{{ route('admin.schedule.index', ['day' => $currentDay['key'], 'studio' => $selectedStudioSlug, 'view' => 'mingguan']) }}"
               class="btn btn--sm {{ $viewMode === 'mingguan' ? 'btn--dark' : 'btn--secondary' }}">
                Mingguan
            </a>
            <a href="{{ route('admin.schedule.index', ['day' => $currentDay['key'], 'studio' => $selectedStudioSlug, 'view' => 'harian']) }}"
               class="btn btn--sm {{ $viewMode === 'harian' ? 'btn--dark' : 'btn--secondary' }}">
                Harian
            </a>
        </div>

        <form action="{{ route('admin.schedule.index') }}" method="GET" class="grid-2">
            <div class="field">
                <label class="field-label" for="adm-cal-day">Tanggal</label>
                <div class="select-wrap">
                    <select id="adm-cal-day" name="day" class="select-control" onchange="this.form.submit()">
                        @foreach($days as $day)
                            <option value="{{ $day['key'] }}" @selected($currentDay['key'] === $day['key'])>{{ $day['full'] }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="field">
                <label class="field-label" for="adm-cal-studio">Studio</label>
                <div class="select-wrap">
                    <select id="adm-cal-studio" name="studio" class="select-control" onchange="this.form.submit()">
                        <option value="all" @selected($selectedStudioSlug === 'all')>Semua studio</option>
                        @foreach($allStudios as $st)
                            <option value="{{ $st['slug'] }}" @selected($selectedStudioSlug === $st['slug'])>{{ $st['name'] }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </form>

        <div class="date-nav">
            <a href="{{ route('admin.schedule.index', ['day' => $days[0]['key']]) }}" class="btn btn--secondary btn--sm">←</a>
            <p class="date-nav__title">2–8 November 2026</p>
            <a href="{{ route('admin.schedule.index', ['day' => $days[6]['key']]) }}" class="btn btn--secondary btn--sm">→</a>
        </div>

        <div class="day-selector">
            @foreach($days as $day)
                <a href="{{ route('admin.schedule.index', ['day' => $day['key'], 'studio' => $selectedStudioSlug]) }}"
                   class="day-pill {{ $currentDay['key'] === $day['key'] ? 'is-active' : '' }}"
                   style="{{ $currentDay['key'] === $day['key'] ? 'background-color:#141414;' : '' }}">
                    {{ $day['pill'] }}
                </a>
            @endforeach
        </div>

        @foreach($studios as $studio)
            <div class="studio-schedule">
                <p class="studio-schedule__title">{{ $studio['name'] }}</p>
                <div class="time-slots">
                    @foreach(['10.00', '12.00', '14.00', '16.00', '18.00', '20.00'] as $time)
                        @php
                            $status = $matrix[$studio['slug']][$time] ?? 'Tersedia';
                            $isBooked = $status === 'Dipesan';
                            $isBlocked = $status === 'Diblokir';
                        @endphp
                        <div class="time-slot {{ $isBooked ? 'is-booked' : '' }} {{ $isBlocked ? 'is-blocked' : '' }}"
                             style="{{ $isBooked ? 'background-color:#141414;' : '' }} cursor:default;">
                            <span class="time-slot__time">{{ $time }}</span>
                            <span class="time-slot__status">{{ $isBlocked ? '//// Diblokir' : $status }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach

        <div class="pill-tabs">
            <span class="badge badge--tersedia">Tersedia</span>
            <span class="badge badge--dark">Dipesan</span>
            <span class="badge badge--unavailable">Tidak Tersedia</span>
        </div>

        <p class="field-hint">Pilih slot untuk mengubah ketersediaan. Slot dipesan tidak dapat diblokir.</p>
    </section>

    <!-- Bottom 2 Columns: Editor ketersediaan & Slot diblokir -->
    <div id="editor-ketersediaan" class="grid-2">
        <form action="{{ route('admin.schedule.store') }}" method="POST" class="section-card">
            @csrf
            <div class="section-heading">
                <h2 class="section-title">Editor ketersediaan</h2>
                <p class="section-subtitle">Slot dipilih: Studio B — Rhythm, {{ $currentDay['short'] }}.</p>
            </div>

            <div class="field">
                <label class="field-label" for="ed-studio">Studio</label>
                <div class="select-wrap">
                    <select id="ed-studio" name="studio_slug" class="select-control">
                        @foreach($allStudios as $st)
                            <option value="{{ $st['slug'] }}" @selected($st['slug'] === 'studio-b')>{{ $st['name'] }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid-2">
                <div class="field">
                    <label class="field-label" for="ed-date">Tanggal</label>
                    <div class="select-wrap">
                        <select id="ed-date" name="day_key" class="select-control">
                            @foreach($days as $day)
                                <option value="{{ $day['key'] }}" @selected($currentDay['key'] === $day['key'])>{{ $day['short'] }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="field">
                    <label class="field-label" for="ed-status">Status</label>
                    <div class="select-wrap">
                        <select id="ed-status" name="status" class="select-control">
                            <option value="Tidak Tersedia">Tidak Tersedia</option>
                            <option value="Tersedia">Tersedia</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="grid-2">
                <div class="field">
                    <label class="field-label" for="ed-start">Mulai</label>
                    <div class="select-wrap">
                        <select id="ed-start" name="start_time" class="select-control">
                            @foreach(['10.00', '12.00', '14.00', '16.00', '18.00', '20.00'] as $tm)
                                <option value="{{ $tm }}" @selected($tm === '16.00')>{{ $tm }} WIB</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="field">
                    <label class="field-label" for="ed-end">Selesai</label>
                    <div class="select-wrap">
                        <select id="ed-end" name="end_time" class="select-control">
                            @foreach(['12.00', '14.00', '16.00', '18.00', '20.00', '22.00'] as $tm)
                                <option value="{{ $tm }}" @selected($tm === '18.00')>{{ $tm }} WIB</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="field">
                <label class="field-label" for="ed-reason">Alasan pemblokiran</label>
                <textarea id="ed-reason" name="reason" class="textarea-control">Perawatan mikrofon dan pemeriksaan kabel.</textarea>
            </div>

            <div style="display:flex;flex-wrap:wrap;gap:8px;">
                <button type="submit" class="btn btn--dark btn--lg">Simpan jadwal</button>
                <button type="submit" name="status" value="Tersedia" class="btn btn--secondary btn--lg">Buka slot</button>
            </div>
        </form>

        <section class="section-card">
            <div class="section-heading">
                <h2 class="section-title">Slot diblokir</h2>
                <p class="section-subtitle">{{ count($blockedOnDay) }} blokir aktif pada tanggal terpilih.</p>
            </div>

            @forelse($blockedOnDay as $block)
                <p class="kv-line">
                    <span class="kv-line__key">Studio &nbsp;/&nbsp; </span>
                    <span class="kv-line__val">{{ $block['studio_name'] }}</span>
                </p>
                <p class="kv-line">
                    <span class="kv-line__key">Waktu &nbsp;/&nbsp; </span>
                    <span class="kv-line__val">{{ $block['time_range'] }}</span>
                </p>
                <p class="kv-line">
                    <span class="kv-line__key">Alasan &nbsp;/&nbsp; </span>
                    <span class="kv-line__val">{{ $block['reason'] }}</span>
                </p>
                <p class="kv-line">
                    <span class="kv-line__key">Dibuat oleh &nbsp;/&nbsp; </span>
                    <span class="kv-line__val">Admin StudioKu</span>
                </p>

                <x-inline-alert
                    title="Reservasi tetap terlindungi"
                    copy="Slot dengan reservasi aktif tidak dapat diblokir. Kelola pembatalan melalui halaman Reservasi terlebih dahulu."
                />

                <form action="{{ route('admin.schedule.unblock') }}" method="POST">
                    @csrf
                    <input type="hidden" name="block_id" value="{{ $block['id'] }}">
                    <button type="submit" class="btn btn--secondary btn--lg">Hapus blokir</button>
                </form>
            @empty
                <x-inline-alert
                    title="Tidak ada slot diblokir"
                    copy="Seluruh slot kosong pada tanggal ini siap dipesan pelanggan."
                />
            @endforelse
        </section>
    </div>
@endsection
