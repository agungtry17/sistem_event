@extends('Admin.layouts.app')

@section('title', 'Tambah Lokasi Start / Finish')

@section('content')
<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-flex align-items-center justify-content-between">
                    <h4 class="mb-0 font-size-18">Tambah Lokasi</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin-startfinish.index') }}">Start / Finish</a></li>
                            <li class="breadcrumb-item active">Tambah Lokasi</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <!-- end page title -->

        <div class="row">
            <div class="col-xl-8">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Form Lokasi Start / Finish</h4>
                        <p class="card-subtitle mb-4">Titik start atau finish yang ditampilkan di landing page.</p>

                        <form action="{{ route('admin-startfinish.store') }}" method="POST">
                            @csrf

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="jenis">Jenis</label>
                                        <select id="jenis" name="jenis" class="form-control @error('jenis') is-invalid @enderror">
                                            @foreach ($daftarJenis as $nilai => $label)
                                                <option value="{{ $nilai }}" {{ old('jenis', 'start') === $nilai ? 'selected' : '' }}>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                        @error('jenis')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="event_id">Event</label>
                                        <select id="event_id" name="event_id" class="form-control @error('event_id') is-invalid @enderror">
                                            <option value="">-- Pilih Event --</option>
                                            @foreach ($daftarEvent as $event)
                                                <option value="{{ $event->id }}" {{ old('event_id') == $event->id ? 'selected' : '' }}>
                                                    {{ strtoupper($event->title) }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('event_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="nama">Nama Lokasi</label>
                                <input type="text" id="nama" name="nama" value="{{ old('nama') }}" maxlength="150"
                                       class="form-control @error('nama') is-invalid @enderror"
                                       placeholder="Contoh: Simpang Lima Semarang">
                                @error('nama')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="kategori_id">Kategori</label>
                                <select id="kategori_id" name="kategori_id" class="form-control @error('kategori_id') is-invalid @enderror">
                                    <option value="">-- Semua Kategori --</option>
                                    @foreach ($daftarKategori as $k)
                                        <option value="{{ $k->id }}" data-event="{{ $k->event_id }}" {{ old('kategori_id') == $k->id ? 'selected' : '' }}>
                                            {{ $k->nama }} ({{ $k->jarak_km }} K)
                                        </option>
                                    @endforeach
                                </select>
                                @error('kategori_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <span class="help-block"><small>Kosongkan bila titik ini dipakai semua kategori.</small></span>
                            </div>

                            <div class="form-group">
                                <label for="alamat">Alamat</label>
                                <input type="text" id="alamat" name="alamat" value="{{ old('alamat') }}" maxlength="255"
                                       class="form-control @error('alamat') is-invalid @enderror"
                                       placeholder="Alamat lengkap lokasi">
                                @error('alamat')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="latitude">Latitude</label>
                                        <input type="number" step="any" id="latitude" name="latitude" value="{{ old('latitude') }}"
                                               class="form-control @error('latitude') is-invalid @enderror"
                                               placeholder="-6.9932">
                                        @error('latitude')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="longitude">Longitude</label>
                                        <input type="number" step="any" id="longitude" name="longitude" value="{{ old('longitude') }}"
                                               class="form-control @error('longitude') is-invalid @enderror"
                                               placeholder="110.4203">
                                        @error('longitude')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="link_maps">Link Google Maps</label>
                                <input type="url" id="link_maps" name="link_maps" value="{{ old('link_maps') }}" maxlength="255"
                                       class="form-control @error('link_maps') is-invalid @enderror"
                                       placeholder="https://maps.app.goo.gl/...">
                                @error('link_maps')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <span class="help-block"><small>Opsional. Koordinat dan link boleh diisi salah satu atau keduanya.</small></span>
                            </div>

                            <div class="form-group mb-3">
                                <label for="keterangan">Keterangan</label>
                                <textarea id="keterangan" name="keterangan" rows="3" maxlength="500"
                                          class="form-control @error('keterangan') is-invalid @enderror"
                                          placeholder="Contoh: area parkir, akses masuk, titik kumpul">{{ old('keterangan') }}</textarea>
                                @error('keterangan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <span class="help-block"><small>Maksimal 500 karakter.</small></span>
                            </div>

                            <button type="submit" class="btn btn-success waves-effect waves-light">Simpan</button>
                            <a href="{{ route('admin-startfinish.index') }}" class="btn btn-secondary waves-effect">Batal</a>
                        </form>

                    </div> <!-- end card-body-->
                </div> <!-- end card -->
            </div> <!-- end col -->
        </div>
        <!-- end row-->

    </div> <!-- container-fluid -->
</div>

<script>
    window.addEventListener('load', function () {
        // kategori disaring sesuai event
        const selEvent = document.getElementById('event_id');
        const selKategori = document.getElementById('kategori_id');

        function saringKategori() {
            Array.from(selKategori.options).forEach(function (o) {
                if (!o.value) return;
                const cocok = o.dataset.event === selEvent.value;
                o.hidden = !cocok;
                o.disabled = !cocok;
            });

            const terpilih = selKategori.options[selKategori.selectedIndex];
            if (terpilih && terpilih.value && terpilih.disabled) selKategori.value = '';
        }

        selEvent.addEventListener('change', saringKategori);
        saringKategori();
    });
</script>
@endsection