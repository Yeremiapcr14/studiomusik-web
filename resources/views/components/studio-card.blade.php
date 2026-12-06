@props([
    'studio',
    'useHomeLines' => false,
    'navyTitles' => false,
])
<article class="studio-card">
    <div class="studio-card__media">
        <img src="{{ asset($studio['image']) }}" alt="{{ $studio['name'] }}">
    </div>

    <div class="studio-card__meta-row">
        <span class="studio-card__category">{{ $studio['category'] }}</span>
        <span class="badge badge--tersedia">{{ $studio['status'] }}</span>
    </div>

    <h3 class="studio-card__title {{ $navyTitles ? '' : 'studio-card__title--black' }}">{{ $studio['name'] }}</h3>

    <div class="studio-card__specs">
        <p>{{ $studio['summary_line_1'] }}</p>
        <p>{{ $useHomeLines ? $studio['home_line_2'] : $studio['summary_line_2'] }}</p>
    </div>

    <div class="studio-card__footer">
        <div class="hourly-rate">
            <span class="hourly-rate__price">Rp{{ number_format($studio['price'], 0, ',', '.') }}</span>
            <span class="hourly-rate__unit">per jam</span>
        </div>
        <a href="{{ route('studios.show', $studio['slug']) }}" class="btn btn--secondary btn--sm">
            <span>Lihat detail</span>
            <img src="{{ asset('icons/arrow-up-right.svg') }}" alt="" width="16" height="16">
        </a>
    </div>
</article>
