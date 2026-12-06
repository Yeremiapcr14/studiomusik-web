@extends('layouts.customer')

@section('title', 'Login — Studio Positif')

@section('content')
    <div class="page-heading">
        <div class="title-group">
            <p class="eyebrow">STUDIO POSITIF</p>
            <h1 class="page-title">Login</h1>
            <p class="page-copy">Masuk untuk memesan studio dan mengelola reservasimu.</p>
        </div>
    </div>

    <section class="section-card">
        <div class="content-columns">
            <form action="{{ route('login.post') }}" method="POST" class="col-flex" style="padding:32px;gap:24px;">
                @csrf
                <h2 style="font-size:30px;font-weight:700;line-height:1.3;color:#000000;">Selamat datang kembali.</h2>
                <p class="hero-copy">Gunakan email dan kata sandi akun StudioKu kamu.</p>

                <div class="field">
                    <label class="field-label" for="login-email">Email</label>
                    <input id="login-email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" class="input-control">
                    @error('email')<p class="field-error">! {{ $message }}</p>@enderror
                </div>

                <div class="field">
                    <label class="field-label" for="login-password">Kata sandi</label>
                    <input id="login-password" type="password" name="password" placeholder="Masukkan kata sandi" class="input-control">
                    @error('password')<p class="field-error">! {{ $message }}</p>@enderror
                </div>

                <div style="display:flex;align-items:center;justify-content:space-between;gap:16px;width:100%;">
                    <label class="checkbox-row">
                        <input type="checkbox" name="remember" value="1" class="checkbox-input">
                        <span>Ingat saya</span>
                    </label>
                    <a href="{{ route('profile.index') }}" style="font-size:12px;font-weight:700;color:#000000;white-space:nowrap;">Lupa kata sandi?</a>
                </div>

                <div>
                    <button type="submit" class="btn btn--primary btn--lg">
                        <span>Login</span>
                        <img src="{{ asset('icons/arrow-right-white.svg') }}" alt="" width="16" height="16">
                    </button>
                </div>

                <p style="font-size:13px;color:#686868;text-align:center;">Belum punya akun?</p>

                <div>
                    <a href="{{ route('register') }}" class="btn btn--secondary btn--lg">Daftar akun baru</a>
                </div>

                <p class="field-hint">
                    Dengan masuk, kamu menyetujui Syarat &amp; Ketentuan dan Kebijakan Privasi StudioKu.
                </p>
            </form>

            <div class="col-flex" style="background-color:#f5f5f5;border-radius:24px;padding:32px;gap:24px;">
                <div style="width:100%;height:272px;border-radius:16px;background-color:#8a8a8a;overflow:hidden;">
                    <img src="{{ asset('images/login-studio.png') }}" alt="Ruang latihan StudioKu" style="width:100%;height:100%;object-fit:cover;display:block;">
                </div>

                <h2 style="font-size:32px;font-weight:700;line-height:1.4;color:#000000;">
                    Sesi berikutnya,<br>tinggal satu langkah.
                </h2>

                <p class="hero-copy">
                    Simpan jadwal latihan, pantau reservasi, dan laporkan kendala peralatan dari akunmu.
                </p>

                <p class="field-hint">Butuh bantuan? halo@studioku.id</p>
            </div>
        </div>
    </section>
@endsection
