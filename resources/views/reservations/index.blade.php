@extends('layouts.customer')

@section('title', 'Reservasi Saya — Studio Positif')

@section('content')
    <div class="page-heading">
        <div class="title-group">
            <p class="eyebrow">STUDIO POSITIF</p>
            <h1 class="page-title">Reservasi Saya</h1>
            <p class="page-copy">Semua sesi latihanmu, tersimpan dalam satu tempat.</p>
        </div>
        <a href="{{ route('reservations.create') }}" class="btn btn--primary btn--lg">
            <span>Reservasi baru</span>
            <img src="{{ asset('icons/plus.svg') }}" alt="" width="16" height="16">
        </a>
    </div>

    <!-- Akan datang / Riwayat tabs + Active Bookings -->
    <section class="section-card">
        <div class="pill-tabs">
            <a href="{{ route('reservations.index', ['tab' => 'upcoming']) }}"
               class="btn btn--sm {{ $tab === 'upcoming' ? 'btn--primary' : 'btn--secondary' }}">
                Akan datang ({{ count($upcoming) }})
            </a>
            <a href="{{ route('reservations.index', ['tab' => 'history']) }}"
               class="btn btn--sm {{ $tab === 'history' ? 'btn--primary' : 'btn--secondary' }}">
                Riwayat ({{ count($history) }})
            </a>
        </div>

        @if($tab === 'upcoming')
            @if(count($upcoming) > 0)
                @php $next = $upcoming[0]; @endphp
                <x-inline-alert
                    title="Sesi berikutnya: {{ $next['studio_name'] }}"
                    copy="{{ $next['date_full'] }} · {{ $next['start_time'] }}–{{ $next['end_time'] }} WIB. Tunjukkan kode reservasi saat datang."
                />

                <div class="grid-2">
                    @foreach($upcoming as $reservation)
                        <x-booking-card :reservation="$reservation" />
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <img src="{{ asset('icons/calendar-x.svg') }}" alt="" width="48" height="48">
                    <h3 class="empty-state__title">Belum ada reservasi</h3>
                    <p class="empty-state__copy">Sesi latihan pertamamu dimulai di sini. Temukan studio dan waktu yang cocok.</p>
                    <a href="{{ route('studios.index') }}" class="btn btn--primary btn--lg">Cari studio</a>
                </div>
            @endif
        @else
            <div class="grid-2">
                @foreach($history as $reservation)
                    <x-booking-card :reservation="$reservation" />
                @endforeach
            </div>
        @endif
    </section>

    <!-- Riwayat terakhir -->
    @if($tab === 'upcoming')
        <section class="section-card">
            <div class="section-heading">
                <h2 class="section-title">Riwayat terakhir</h2>
                <p class="section-subtitle">Lihat kembali sesi latihan yang sudah selesai.</p>
            </div>

            <div class="grid-2">
                @foreach($showAllHistory ? $history : array_slice($history, 0, 2) as $reservation)
                    <x-booking-card :reservation="$reservation" />
                @endforeach
            </div>

            @if(!$showAllHistory && count($history) > 2)
                <div>
                    <a href="{{ route('reservations.index', ['all_history' => 1]) }}" class="btn btn--secondary btn--lg">
                        Lihat semua riwayat ({{ count($history) }})
                    </a>
                </div>
            @endif
        </section>
    @endif

    <p class="field-hint">
        Butuh mengubah jadwal? Batalkan reservasi yang memenuhi syarat, lalu buat reservasi baru.
    </p>
@endsection
