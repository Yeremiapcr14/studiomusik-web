@props(['reservation'])
@php
    $badgeClass = match ($reservation['status']) {
        'Dikonfirmasi' => 'badge--active',
        default => '',
    };
    $paymentStatus = $reservation['payment_status'] ?? 'Belum Dibayar';
@endphp
<article class="booking-card">
    <div class="booking-card__top">
        <span class="booking-card__code">{{ $reservation['code'] }}</span>
        <span class="badge {{ $badgeClass }}">{{ $reservation['status'] }}</span>
    </div>

    <h3 class="booking-card__title">{{ $reservation['studio_name'] }}</h3>

    <div class="booking-card__meta">
        <p>{{ $reservation['date_full'] }}</p>
        <p>{{ $reservation['start_time'] }}–{{ $reservation['end_time'] }} WIB · {{ $reservation['duration'] }} jam</p>
    </div>

    <p class="kv-line">
        <span class="kv-line__key">Total pembayaran &nbsp;/&nbsp; </span>
        <span class="kv-line__val">Rp{{ number_format($reservation['total'], 0, ',', '.') }}</span>
    </p>
    <p class="kv-line">
        <span class="kv-line__key">Status pembayaran &nbsp;/&nbsp; </span>
        <span class="kv-line__val">{{ $paymentStatus }}</span>
    </p>

    <div>
        <a href="{{ route('reservations.show', $reservation['code']) }}" class="btn btn--secondary btn--lg">
            <span>Lihat reservasi</span>
            <img src="{{ asset('icons/arrow-up-right.svg') }}" alt="" width="16" height="16">
        </a>
    </div>
</article>
