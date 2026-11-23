@extends('layouts.app')

@section('title', $studio->name . ' — Studio Positif')
@section('simple_footer', true)

@section('content')

<a href="{{ route('studios.index') }}" class="text-xs font-semibold text-[#0f1f3d] hover:underline">← Kembali ke daftar studio</a>

<section class="mt-4 grid overflow-hidden rounded-2xl bg-white shadow-sm md:grid-cols-2">
    {{-- Foto --}}
    <div class="min-h-[280px] bg-gradient-to-br from-gray-300 to-gray-500">
        @if ($studio->image && file_exists(public_path($studio->image)))
            <img src="{{ asset($studio->image) }}" alt="{{ $studio->name }}" class="h-full w-full object-cover">
        @endif
    </div>

    {{-- Info --}}
    <div class="p-8">
        <span class="rounded-full border border-[#0f1f3d] px-3 py-1 text-[10px] font-semibold">{{ $studio->type }}</span>
        <h1 class="mt-3 text-2xl font-extrabold">{{ $studio->name }}</h1>
        <p class="mt-2 text-xs text-gray-500">{{ $studio->description }}</p>

        <dl class="mt-5 space-y-3 text-xs">
            <div>
                <dt class="font-bold">Kapasitas</dt>
                <dd class="text-gray-500">{{ $studio->capacity }} orang</dd>
            </div>
            <div>
                <dt class="font-bold">Fasilitas</dt>
                <dd class="mt-1 flex flex-wrap gap-1.5">
                    @foreach ($studio->facilities ?? [] as $f)
                        <span class="rounded-full bg-[#f1f1ec] px-2.5 py-1 text-[10px] font-semibold">{{ $f }}</span>
                    @endforeach
                </dd>
            </div>
            <div>
                <dt class="font-bold">Peralatan</dt>
                <dd class="text-gray-500">{{ implode(' · ', $studio->equipment ?? []) }}</dd>
            </div>
        </dl>

        <div class="mt-6 flex items-end justify-between border-t border-gray-100 pt-5">
            <div>
                <p class="text-xl font-extrabold">Rp{{ number_format($studio->price_per_hour, 0, ',', '.') }}</p>
                <p class="text-[10px] text-gray-400">per jam</p>
            </div>
            {{-- Menuju form "Cari ketersediaan" di Beranda --}}
            <a href="{{ route('home') }}#cari" class="rounded-full bg-[#0f1f3d] px-5 py-2.5 text-xs font-semibold text-white hover:bg-[#1b2f57]">
                Cek ketersediaan →
            </a>
        </div>
    </div>
</section>

@endsection
