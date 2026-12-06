@extends('layouts.customer')

@section('title', 'Daftar Akun — Studio Positif')

@section('content')
    <div class="page-heading">
        <div class="title-group">
            <p class="eyebrow">STUDIO POSITIF</p>
            <h1 class="page-title">Daftar Akun</h1>
            <p class="page-copy">Buat akun gratis dan siapkan sesi latihan pertamamu.</p>
        </div>
    </div>

    <div class="content-columns">
        <form action="{{ route('register.post') }}" method="POST" class="section-card" style="flex:1;">
            @csrf
            <div class="section-heading">
                <h2 class="section-title">Data akun</h2>
                <p class="section-subtitle">Semua kolom bertanda * wajib diisi.</p>
            </div>

            <div class="field">
                <label class="field-label" for="reg-name">Nama lengkap *</label>
                <input id="reg-name" type="text" name="name" value="{{ old('name', 'Andi Pratama') }}" class="input-control">
                @error('name')<p class="field-error">! {{ $message }}</p>@enderror
            </div>

            <div class="grid-2">
                <div class="field">
                    <label class="field-label" for="reg-email">Email *</label>
                    <input id="reg-email" type="email" name="email" value="{{ old('email', 'andi.pratama@email.com') }}" class="input-control">
                    @error('email')<p class="field-error">! {{ $message }}</p>@enderror
                </div>

                <div class="field">
                    <label class="field-label" for="reg-wa">Nomor WhatsApp *</label>
                    <input id="reg-wa" type="text" name="whatsapp" value="{{ old('whatsapp', '0812-8899-0011') }}" class="input-control">
                    @error('whatsapp')<p class="field-error">! {{ $message }}</p>@enderror
                </div>
            </div>

            <div class="field">
                <label class="field-label" for="reg-pass">Kata sandi *</label>
                <input id="reg-pass" type="password" name="password" value="••••••••••••" class="input-control">
                @error('password')<p class="field-error">! {{ $message }}</p>@enderror
                <p class="field-hint">Minimal 8 karakter, dengan huruf dan angka.</p>
            </div>

            <div class="field">
                <label class="field-label" for="reg-pass-conf">Konfirmasi kata sandi *</label>
                <input id="reg-pass-conf" type="password" name="password_confirmation" value="••••••••••••" class="input-control">
            </div>

            <label class="checkbox-row">
                <input type="checkbox" name="agree" value="1" class="checkbox-input" checked>
                <span>Saya menyetujui Syarat &amp; Ketentuan dan Kebijakan Privasi StudioKu.</span>
            </label>
            @error('agree')<p class="field-error">! {{ $message }}</p>@enderror

            <div>
                <button type="submit" class="btn btn--primary btn--lg">
                    <span>Daftar sekarang</span>
                    <img src="{{ asset('icons/arrow-right-white.svg') }}" alt="" width="16" height="16">
                </button>
            </div>

            <p style="font-size:13px;color:#686868;text-align:center;">Sudah punya akun?</p>

            <div>
                <a href="{{ route('login') }}" class="btn btn--secondary btn--lg">Login ke akun</a>
            </div>
        </form>

        <aside class="benefits-sidebar">
            <div class="helpful-box">
                <h2 class="section-title">Satu akun, lebih praktis</h2>

                <div class="step-list">
                    <div class="step-item">
                        <div class="step-marker">
                            <div class="step-circle">01</div>
                            <div class="step-line"></div>
                        </div>
                        <div class="step-copy">
                            <p class="step-copy__title" style="color:#000000;">Temukan studio</p>
                            <p class="step-copy__desc">Bandingkan fasilitas dan harga sesuai kebutuhan.</p>
                        </div>
                    </div>

                    <div class="step-item">
                        <div class="step-marker">
                            <div class="step-circle">02</div>
                            <div class="step-line"></div>
                        </div>
                        <div class="step-copy">
                            <p class="step-copy__title" style="color:#000000;">Simpan reservasi</p>
                            <p class="step-copy__desc">Jadwal dan bukti reservasi selalu mudah diakses.</p>
                        </div>
                    </div>

                    <div class="step-item">
                        <div class="step-marker">
                            <div class="step-circle">03</div>
                        </div>
                        <div class="step-copy">
                            <p class="step-copy__title" style="color:#000000;">Latihan tanpa ribet</p>
                            <p class="step-copy__desc">Pantau konfirmasi dan dapatkan bantuan admin.</p>
                        </div>
                    </div>
                </div>

                <x-inline-alert
                    title="Data kamu aman"
                    copy="Email dan nomor telepon hanya digunakan untuk informasi reservasi dan layanan StudioKu."
                />
            </div>
        </aside>
    </div>
@endsection
