@props([
    'title',
    'copy',
    'warm' => false,
    'navyTitle' => false,
])
<div class="inline-alert {{ $warm ? 'inline-alert--warm' : '' }}">
    <img src="{{ asset('icons/info.svg') }}" alt="" width="20" height="20" style="flex-shrink:0;">
    <div class="inline-alert__content">
        <p class="inline-alert__title" style="{{ $navyTitle ? 'color:#0a2947;' : '' }}">{{ $title }}</p>
        <p class="inline-alert__copy">{{ $copy }}</p>
    </div>
</div>
