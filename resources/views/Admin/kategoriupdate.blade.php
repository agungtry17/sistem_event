@extends('Admin.layouts.app')

@section('title', 'Ubah Kategori Lomba')

@section('content')
    <main class="page-content">
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pr-3">Event</div>
            <div class="pl-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0 bg-transparent">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin-dashboard') }}"><i class="mdi mdi-home-outline"></i></a>
                        </li>
                        <li class="breadcrumb-item"><a href="{{ route('admin-kategori.index') }}">Kategori Lomba</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Ubah Kategori</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!--end breadcrumb-->

        <h6 class="mb-0 text-uppercase">Ubah Kategori Lomba</h6>
        <hr/>

        @php
            $jamMulai = $kategori->waktu_mulai ? \Carbon\Carbon::parse($kategori->waktu_mulai)->format('H:i') : '';
        @endphp

        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin-kategori.update', $kategori->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group mb-3">
                        <label class="font-weight-bold">EVENT</label>
                        <select name="event_id" class="form-control @error('event_id') is-invalid @enderror">
                            <option value="">-- Pilih Event --</option>
                            @foreach ($daftarEvent as $event)
                                <option value="{{ $event->id }}" @selected(old('event_id', $kategori->event_id) == $event->id)>
                                    {{ strtoupper($event->title) }}
                                </option>
                            @endforeach
                        </select>

                        @error('event_id')
                            <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label class="font-weight-bold">NAMA KATEGORI</label>
                        <input type="text" class="form-control @error('nama') is-invalid @enderror"
                            name="nama" value="{{ old('nama', $kategori->nama) }}" placeholder="Contoh: 10K Umum">

                        @error('nama')
                            <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6 mb-3">
                            <label class="font-weight-bold">JARAK (KM)</label>
                            <input type="number" step="0.01" min="0.1" class="form-control @error('jarak_km') is-invalid @enderror"
                                name="jarak_km" value="{{ old('jarak_km', $kategori->jarak_km) }}" placeholder="Contoh: 10">

                            @error('jarak_km')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group col-md-6 mb-3">
                            <label class="font-weight-bold">BIAYA PENDAFTARAN (RP)</label>
                            <input type="number" min="0" class="form-control @error('biaya') is-invalid @enderror"
                                name="biaya" value="{{ old('biaya', $kategori->biaya) }}" placeholder="Contoh: 250000">

                            @error('biaya')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6 mb-3">
                            <label class="font-weight-bold">KUOTA PESERTA</label>
                            <input type="number" min="1" class="form-control @error('kuota') is-invalid @enderror"
                                name="kuota" value="{{ old('kuota', $kategori->kuota) }}" placeholder="Contoh: 500">

                            @error('kuota')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group col-md-6 mb-3">
                            <label class="font-weight-bold">USIA MINIMUM (TAHUN)</label>
                            <input type="number" min="0" max="100" class="form-control @error('usia_minimum') is-invalid @enderror"
                                name="usia_minimum" value="{{ old('usia_minimum', $kategori->usia_minimum) }}" placeholder="Contoh: 17">

                            @error('usia_minimum')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6 mb-3">
                            <label class="font-weight-bold">JENIS KELAMIN</label>
                            <select name="jenis_kelamin" class="form-control @error('jenis_kelamin') is-invalid @enderror">
                                <option value="umum" @selected(old('jenis_kelamin', $kategori->jenis_kelamin) === 'umum')>Umum</option>
                                <option value="putra" @selected(old('jenis_kelamin', $kategori->jenis_kelamin) === 'putra')>Putra</option>
                                <option value="putri" @selected(old('jenis_kelamin', $kategori->jenis_kelamin) === 'putri')>Putri</option>
                            </select>

                            @error('jenis_kelamin')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group col-md-6 mb-3">
                            <label class="font-weight-bold">STATUS</label>
                            <select name="status" class="form-control @error('status') is-invalid @enderror">
                                <option value="aktif" @selected(old('status', $kategori->status) === 'aktif')>Aktif</option>
                                <option value="nonaktif" @selected(old('status', $kategori->status) === 'nonaktif')>Nonaktif</option>
                            </select>

                            @error('status')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6 mb-3">
                            <label class="font-weight-bold">WAKTU START</label>
                            <input type="time" class="form-control @error('waktu_mulai') is-invalid @enderror"
                                name="waktu_mulai" value="{{ old('waktu_mulai', $jamMulai) }}">

                            @error('waktu_mulai')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group col-md-6 mb-3">
                            <label class="font-weight-bold">BATAS WAKTU TEMPUH (MENIT)</label>
                            <input type="number" min="1" class="form-control @error('batas_waktu_menit') is-invalid @enderror"
                                name="batas_waktu_menit" value="{{ old('batas_waktu_menit', $kategori->batas_waktu_menit) }}" placeholder="Contoh: 150">

                            @error('batas_waktu_menit')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label class="font-weight-bold">NOMOR DADA AWAL</label>
                        <input type="number" min="1" class="form-control @error('nomor_dada_mulai') is-invalid @enderror"
                            name="nomor_dada_mulai" value="{{ old('nomor_dada_mulai', $kategori->nomor_dada_mulai) }}" placeholder="Contoh: 1000">
                        <small class="text-muted">Mengubah angka ini tidak mengganti nomor dada peserta yang sudah terbit.</small>

                        @error('nomor_dada_mulai')
                            <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-4">
                        <label class="font-weight-bold">DESKRIPSI</label>
                        <textarea class="form-control @error('deskripsi') is-invalid @enderror" rows="4"
                            name="deskripsi" placeholder="Deskripsi kategori lomba">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>

                        @error('deskripsi')
                            <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">SIMPAN</button>
                    <a href="{{ route('admin-kategori.index') }}" class="btn btn-secondary">BATAL</a>
                </form>
            </div>
        </div>
    </main>
@endsection