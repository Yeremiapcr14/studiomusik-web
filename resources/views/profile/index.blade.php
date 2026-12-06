@extends('layouts.customer')

@section('title', 'Profil — Studio Positif')

@section('content')
    <div class="page-heading">
        <div class="title-group">
            <p class="eyebrow">STUDIO POSITIF</p>
            <h1 class="page-title">Profil</h1>
            <p class="page-copy">Kelola informasi pribadi dan keamanan akunmu.</p>
        </div>
    </div>

    <div class="content-columns">
        <!-- Left Summary Card -->
        <aside class="profile-sidebar">
            <section class="section-card">
                <div class="avatar-circle avatar-circle--lg">{{ $profile['initials'] }}</div>
                <h2 class="section-title">{{ $profile['name'] }}</h2>
                <div style="font-size:13px;line-height:1.5;color:#686868;">
                    <p>{{ $profile['email'] }}</p>
                    <p>{{ $profile['joined'] }}</p>
                </div>

                <div>
                    <input id="profile-photo-input" type="file" accept="image/*" hidden>
                    <button type="button" class="btn btn--secondary btn--lg" data-file-trigger="profile-photo-input">Ubah foto</button>
                </div>

                <p class="kv-line">
                    <span class="kv-line__key">Total reservasi &nbsp;/&nbsp; </span>
                    <span class="kv-line__val">{{ $totalBookings }} sesi</span>
                </p>
                <p class="kv-line">
                    <span class="kv-line__key">Sesi selesai &nbsp;/&nbsp; </span>
                    <span class="kv-line__val">{{ $completedBookings }} sesi</span>
                </p>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn--secondary btn--lg">
                        <span>Logout</span>
                        <img src="{{ asset('icons/log-out-16.svg') }}" alt="" width="16" height="16">
                    </button>
                </form>
            </section>
        </aside>

        <!-- Right Forms -->
        <div class="col-flex">
            <form action="{{ route('profile.update') }}" method="POST" class="section-card">
                @csrf
                <div class="section-heading">
                    <h2 class="section-title">Informasi pribadi</h2>
                </div>

                <div class="grid-2">
                    <div class="field">
                        <label class="field-label" for="prof-name">Nama lengkap</label>
                        <input id="prof-name" type="text" name="name" value="{{ old('name', $profile['name']) }}" class="input-control">
                    </div>
                    <div class="field">
                        <label class="field-label" for="prof-band">Nama band</label>
                        <input id="prof-band" type="text" name="band" value="{{ old('band', $profile['band']) }}" class="input-control">
                    </div>
                </div>

                <div class="grid-2">
                    <div class="field">
                        <label class="field-label" for="prof-email">Email</label>
                        <input id="prof-email" type="email" name="email" value="{{ old('email', $profile['email']) }}" class="input-control">
                    </div>
                    <div class="field">
                        <label class="field-label" for="prof-wa">Nomor WhatsApp</label>
                        <input id="prof-wa" type="text" name="whatsapp" value="{{ old('whatsapp', $profile['whatsapp']) }}" class="input-control">
                    </div>
                </div>

                <label class="checkbox-row">
                    <input type="checkbox" name="email_notifications" value="1" class="checkbox-input" @checked($profile['email_notifications'])>
                    <span>Kirim informasi reservasi melalui email</span>
                </label>

                <div>
                    <button type="submit" class="btn btn--primary btn--lg">Simpan perubahan</button>
                </div>
            </form>

            <form action="{{ route('profile.password') }}" method="POST" class="section-card">
                @csrf
                <div class="section-heading">
                    <h2 class="section-title">Ubah kata sandi</h2>
                    <p class="section-subtitle">Gunakan kombinasi huruf dan angka untuk menjaga keamanan akun.</p>
                </div>

                <div class="field">
                    <label class="field-label" for="prof-cur-pass">Kata sandi saat ini</label>
                    <input id="prof-cur-pass" type="password" name="current_password" placeholder="Masukkan kata sandi saat ini" class="input-control">
                </div>

                <div class="grid-2">
                    <div class="field">
                        <label class="field-label" for="prof-new-pass">Kata sandi baru</label>
                        <input id="prof-new-pass" type="password" name="password" placeholder="Minimal 8 karakter" class="input-control">
                    </div>
                    <div class="field">
                        <label class="field-label" for="prof-conf-pass">Konfirmasi kata sandi baru</label>
                        <input id="prof-conf-pass" type="password" name="password_confirmation" placeholder="Ulangi kata sandi baru" class="input-control">
                    </div>
                </div>

                <div>
                    <button type="submit" class="btn btn--secondary btn--lg">Perbarui kata sandi</button>
                </div>
            </form>
        </div>
    </div>
@endsection
