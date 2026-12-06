@extends('layouts.admin')

@section('title', 'Form Tambah/Edit Studio — Admin StudioKu')
@section('workspace', 'Form Tambah/Edit Studio')

@section('content')
    <div class="page-heading">
        <div class="title-group">
            <p class="eyebrow">ADMIN / 14</p>
            <h1 class="page-title">Form Tambah/Edit Studio</h1>
            <p class="page-copy">
                Data Studio / {{ $mode === 'edit' ? 'Edit '.$studio['name'] : 'Tambah studio baru' }}
            </p>
        </div>
        <a href="{{ route('admin.studios.index') }}" class="btn btn--secondary btn--lg">Kembali</a>
    </div>

    <div class="pill-tabs">
        <a href="{{ route('admin.studios.edit', $studio['slug'] ?: 'studio-a') }}"
           class="btn btn--sm {{ $mode === 'edit' ? 'btn--primary' : 'btn--secondary' }}">
            Edit studio
        </a>
        <a href="{{ route('admin.studios.create') }}"
           class="btn btn--sm {{ $mode === 'create' ? 'btn--primary' : 'btn--secondary' }}">
            Tambah studio
        </a>
    </div>

    <form action="{{ route('admin.studios.store') }}" method="POST" enctype="multipart/form-data" style="display:flex;flex-direction:column;gap:24px;width:100%;">
        @csrf
        <input type="hidden" name="slug" value="{{ $studio['slug'] }}">

        <div class="content-columns">
            <div class="col-flex">
                <section class="section-card">
                    <div class="section-heading">
                        <h2 class="section-title">Informasi studio</h2>
                        <p class="section-subtitle">Data ini ditampilkan di halaman pelanggan.</p>
                    </div>

                    <div class="field">
                        <label class="field-label" for="form-studio-name">Nama studio *</label>
                        <input id="form-studio-name" type="text" name="name" value="{{ old('name', $studio['name']) }}" placeholder="Contoh: Studio D — Acoustic" class="input-control">
                    </div>

                    <div class="field">
                        <label class="field-label" for="form-studio-desc">Deskripsi *</label>
                        <textarea id="form-studio-desc" name="description" class="textarea-control" placeholder="Jelaskan keunggulan dan akustik studio...">{{ old('description', $studio['description']) }}</textarea>
                    </div>

                    <div class="grid-2">
                        <div class="field">
                            <label class="field-label" for="form-studio-cat">Kategori *</label>
                            <div class="select-wrap">
                                <select id="form-studio-cat" name="category" class="select-control">
                                    @foreach(['Studio band', 'Studio latihan', 'Studio premium'] as $cat)
                                        <option value="{{ $cat }}" @selected(old('category', $studio['category']) === $cat)>{{ $cat }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="field">
                            <label class="field-label" for="form-studio-cap">Kapasitas *</label>
                            <input id="form-studio-cap" type="text" name="capacity" value="{{ old('capacity', $studio['capacity'].' orang') }}" class="input-control">
                        </div>
                    </div>

                    <div class="grid-2">
                        <div class="field">
                            <label class="field-label" for="form-studio-price">Harga per jam *</label>
                            <input id="form-studio-price" type="text" name="price" value="{{ old('price', 'Rp'.number_format($studio['price'], 0, ',', '.')) }}" class="input-control">
                        </div>

                        <div class="field">
                            <label class="field-label" for="form-studio-area">Luas ruangan</label>
                            <input id="form-studio-area" type="text" name="area" value="{{ old('area', $studio['area']) }}" class="input-control">
                        </div>
                    </div>

                    <div class="grid-2">
                        <div class="field">
                            <label class="field-label" for="form-studio-open">Jam buka</label>
                            <div class="select-wrap">
                                <select id="form-studio-open" name="open_time" class="select-control">
                                    <option value="10.00 WIB">10.00 WIB</option>
                                    <option value="09.00 WIB">09.00 WIB</option>
                                </select>
                            </div>
                        </div>

                        <div class="field">
                            <label class="field-label" for="form-studio-close">Jam tutup</label>
                            <div class="select-wrap">
                                <select id="form-studio-close" name="close_time" class="select-control">
                                    <option value="22.00 WIB">22.00 WIB</option>
                                    <option value="23.00 WIB">23.00 WIB</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="section-card">
                    <div class="section-heading">
                        <h2 class="section-title">Fasilitas &amp; status</h2>
                    </div>

                    <div class="grid-2" style="gap:16px;">
                        <div style="display:flex;flex-direction:column;gap:16px;">
                            @foreach(['AC', 'Wi-Fi', 'Parkir luas'] as $fac)
                                <label class="checkbox-row">
                                    <input type="checkbox" name="facilities[]" value="{{ $fac }}" class="checkbox-input" @checked(in_array($fac, $studio['facilities'] ?? [], true) || $fac === 'Parkir luas')>
                                    <span>{{ $fac === 'Parkir luas' ? 'Parkir' : $fac }}</span>
                                </label>
                            @endforeach
                        </div>
                        <div style="display:flex;flex-direction:column;gap:16px;">
                            <label class="checkbox-row">
                                <input type="checkbox" name="facilities[]" value="Rekaman stereo" class="checkbox-input" @checked(in_array('Rekaman stereo', $studio['facilities'] ?? [], true))>
                                <span>Rekaman stereo</span>
                            </label>
                            <label class="checkbox-row">
                                <input type="checkbox" name="facilities[]" value="Ruang tunggu" class="checkbox-input" checked>
                                <span>Ruang tunggu</span>
                            </label>
                            <label class="checkbox-row">
                                <input type="checkbox" name="studio_active" value="1" class="checkbox-input" @checked($studio['active'] ?? true)>
                                <span>Studio aktif</span>
                            </label>
                        </div>
                    </div>

                    <div class="field">
                        <label class="field-label" for="form-main-eq">Peralatan utama</label>
                        <textarea id="form-main-eq" name="main_equipment" class="textarea-control">{{ old('main_equipment', 'Drum Pearl, Marshall MG100, Yamaha PA, Shure SM58') }}</textarea>
                    </div>
                </section>
            </div>

            <aside class="guidance-sidebar">
                <section class="section-card">
                    <div class="section-heading">
                        <h2 class="section-title">Galeri studio</h2>
                    </div>

                    <div style="width:100%;height:200px;border-radius:16px;background-color:#8a8a8a;overflow:hidden;">
                        <img src="{{ asset('images/login-studio.png') }}" alt="Foto utama studio" style="width:100%;height:100%;object-fit:cover;display:block;">
                    </div>

                    <div>
                        <button type="button" class="btn btn--secondary btn--sm">Hapus foto utama</button>
                    </div>

                    <div class="upload-field">
                        <img src="{{ asset('icons/upload-cloud-28.svg') }}" alt="" width="28" height="28">
                        <p style="font-size:14px;font-weight:700;color:#000000;">Tambah foto studio</p>
                        <p id="studio-photo-label" class="field-hint">JPG/PNG · maksimal 5 foto, 5 MB/foto</p>
                        <input id="studio-photo-input" type="file" name="photos[]" accept="image/png,image/jpeg" multiple hidden>
                        <button type="button" class="btn btn--secondary btn--sm" data-file-trigger="studio-photo-input" data-file-label="studio-photo-label">
                            Pilih file
                        </button>
                    </div>

                    <p class="field-hint">Foto pertama digunakan sebagai sampul kartu studio.</p>
                </section>

                <x-inline-alert
                    title="Mode tambah studio"
                    copy="Pilih tab Tambah studio untuk membuat data baru. Kolom dan fasilitas menggunakan struktur yang sama."
                />
            </aside>
        </div>

        <section class="section-card">
            <div style="display:flex;flex-wrap:wrap;gap:8px;">
                <button type="submit" class="btn btn--primary btn--lg">
                    <span>Simpan perubahan</span>
                    <img src="{{ asset('icons/check-16.svg') }}" alt="" width="16" height="16">
                </button>
                <a href="{{ route('admin.studios.index') }}" class="btn btn--secondary btn--lg">Batal</a>
            </div>
            <p class="field-hint">* Wajib diisi · Harga baru tidak mengubah reservasi yang sudah ada.</p>
        </section>
    </form>
@endsection
