@extends('layouts.customer')

@section('title', 'Kalender & Ketersediaan — Studio Positif')

@section('content')
<div class="page-heading">
    <div class="title-group">
        <p class="eyebrow">STUDIO POSITIF</p>
        <h1 class="page-title">Kalender &amp; Ketersediaan</h1>
        <p class="page-copy">Atur waktu latihanmu. Semua jam ditampilkan dalam WIB.</p>
    </div>
</div>

<!-- Jadwal studio -->
<section class="section-card">
    <div class="section-heading">
        <h2 class="section-title">Jadwal studio</h2>
        <p class="section-subtitle">{{ $currentDay['full'] }} · Buka 10.00–22.00</p>
    </div>

    <form action="{{ route('calendar.index') }}" method="GET" class="grid-2">
        <div class="field">
            <label class="field-label" for="cal-date">Tanggal</label>
            <div class="select-wrap">
                <select id="cal-date" name="day" class="select-control" onchange="this.form.submit()">
                    @foreach($days as $day)
                    <option value="{{ $day['key'] }}" @selected($currentDay['key']===$day['key'])>{{ $day['full'] }}
                    </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="field">
            <label class="field-label" for="cal-studio">Studio</label>
            <div class="select-wrap">
                <select id="cal-studio" name="studio" class="select-control" onchange="this.form.submit()">
                    <option value="all" @selected($selectedStudioSlug==='all' )>Semua studio</option>
                    @foreach($allStudios as $st)
                    <option value="{{ $st['slug'] }}" @selected($selectedStudioSlug===$st['slug'])>{{ $st['name'] }}
                    </option>
                    @endforeach
                </select>
            </div>
        </div>
    </form>

    <div class="date-nav">
        <a href="{{ route('calendar.index', ['day' => $days[0]['key'], 'studio' => $selectedStudioSlug]) }}"
            class="btn btn--secondary btn--sm" aria-label="Minggu sebelumnya">←</a>
        <p class="date-nav__title">2–8 November 2026</p>
        <a href="{{ route('calendar.index', ['day' => $days[6]['key'], 'studio' => $selectedStudioSlug]) }}"
            class="btn btn--secondary btn--sm" aria-label="Minggu berikutnya">→</a>
    </div>

    <div class="day-selector">
        @foreach($days as $day)
        <a href="{{ route('calendar.index', ['day' => $day['key'], 'studio' => $selectedStudioSlug]) }}"
            class="day-pill {{ $currentDay['key'] === $day['key'] ? 'is-active' : '' }}">
            {{ $day['pill'] }}
        </a>
        @endforeach
    </div>

    <input type="hidden" id="calendar-active-date-label" value="{{ $currentDay['short'] }}">

    @foreach($studios as $studio)
    <div class="studio-schedule">
        <p class="studio-schedule__title">{{ $studio['name'] }}</p>
        <div class="time-slots">
            @foreach(['10.00', '12.00', '14.00', '16.00', '18.00', '20.00'] as $time)
            @php
            $status = $matrix[$studio['slug']][$time] ?? 'Tersedia';
            $isBooked = $status === 'Dipesan';
            $isBlocked = $status === 'Diblokir';
            $isSelected = !$isBooked && !$isBlocked && $studio['slug'] === $chosenStudio['slug'] && $time ===
            $selectedTime;
            @endphp
            <button type="button"
                class="time-slot {{ $isBooked ? 'is-booked' : '' }} {{ $isBlocked ? 'is-blocked' : '' }} {{ $isSelected ? 'is-selected' : '' }}"
                data-slot-pick data-studio-slug="{{ $studio['slug'] }}" data-studio-name="{{ $studio['name'] }}"
                data-price="{{ $studio['price'] }}" data-time="{{ $time }}" @disabled($isBooked || $isBlocked)>
                <span class="time-slot__time">{{ $time }}</span>
                <span class="time-slot__status">
                    @if($isBlocked)
                    //// Diblokir
                    @else
                    {{ $status }}
                    @endif
                </span>
            </button>
            @endforeach
        </div>
    </div>
    @endforeach

    <div class="pill-tabs">
        <span class="badge badge--tersedia">Tersedia</span>
        <span class="badge badge--active">Dipesan</span>
        <span class="badge badge--unavailable">Tidak Tersedia</span>
    </div>

    <p class="field-hint">Setiap slot = 2 jam. Pilih studio dan jam tersedia untuk melanjutkan reservasi.</p>
</section>

<!-- Pilihan jadwalmu -->
@php
$endHour = str_pad((string) (((int) explode('.', $selectedTime)[0]) + 2), 2, '0', STR_PAD_LEFT) . '.00';
@endphp
<section id="calendar-selection-box" class="section-card">
    <div class="section-heading">
        <h2 class="section-title">Pilihan jadwalmu</h2>
    </div>

    <p id="sel-studio-date" style="font-size:14px;font-weight:700;color:#000000;">
        {{ $chosenStudio['name'] }} · {{ $currentDay['short'] }}
    </p>

    <div class="pill-tabs">
        <span id="sel-time-range" class="btn btn--secondary btn--lg">{{ $selectedTime }}–{{ $endHour }} WIB</span>
        <span id="sel-duration-price" class="btn btn--secondary btn--lg">2 jam ·
            Rp{{ number_format($chosenStudio['price'] * 2, 0, ',', '.') }}</span>
    </div>

    <x-inline-alert title="Slot tersedia untuk dipesan"
        copy="Jadwal belum disimpan sampai kamu mengonfirmasi reservasi." />

    <div>
        <a id="sel-continue-link" data-base-url="{{ route('reservations.create') }}"
            href="{{ route('reservations.create', ['studio' => $chosenStudio['slug'], 'date' => $currentDay['short'], 'start_time' => $selectedTime]) }}"
            class="btn btn--primary btn--lg">
            <span>Lanjut reservasi</span>
            <img src="{{ asset('icons/arrow-right-white.svg') }}" alt="" width="16" height="16">
        </a>
    </div>
</section>
@endsection