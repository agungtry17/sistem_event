@extends('admin.layouts.app')

@section('title', 'Tambah Kategori Lomba')

@section('content')
<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-flex align-items-center justify-content-between">
                    <h4 class="mb-0 font-size-18">Tambah Kategori Lomba</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin-kategori.index') }}">Kategori Lomba</a></li>
                            <li class="breadcrumb-item active">Tambah Kategori Lomba</li>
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
                        <h4 class="card-title">Form Kategori Lomba</h4>
                        <p class="card-subtitle mb-4">Isi data kategori lomba dengan lengkap.</p>

                        <form action="{{ route('admin-kategori.store') }}" method="POST">
                            @csrf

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

                            <div class="form-group">
                                <label for="nama">Nama Kategori</label>
                                <input type="text" id="nama" name="nama" value="{{ old('nama') }}"
                                       class="form-control @error('nama') is-invalid @enderror"
                                       placeholder="Contoh: 10K Umum">
                                @error('nama')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="jarak_km">Jarak (km)</label>
                                        <input type="number" step="0.01" min="0.1" id="jarak_km" name="jarak_km"
                                               value="{{ old('jarak_km') }}"
                                               class="form-control @error('jarak_km') is-invalid @enderror"
                                               placeholder="Contoh: 10">
                                        @error('jarak_km')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="biaya">Biaya Pendaftaran (Rp)</label>
                                        <input type="number" min="0" id="biaya" name="biaya"
                                               value="{{ old('biaya', 0) }}"
                                               class="form-control @error('biaya') is-invalid @enderror"
                                               placeholder="Contoh: 250000">
                                        @error('biaya')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="kuota">Kuota Peserta</label>
                                        <input type="number" min="1" id="kuota" name="kuota"
                                               value="{{ old('kuota') }}"
                                               class="form-control @error('kuota') is-invalid @enderror"
                                               placeholder="Contoh: 500">
                                        @error('kuota')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="usia_minimum">Usia Minimum (tahun)</label>
                                        <input type="number" min="0" max="100" id="usia_minimum" name="usia_minimum"
                                               value="{{ old('usia_minimum', 0) }}"
                                               class="form-control @error('usia_minimum') is-invalid @enderror"
                                               placeholder="Contoh: 17">
                                        @error('usia_minimum')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="jenis_kelamin">Jenis Kelamin</label>
                                        <select id="jenis_kelamin" name="jenis_kelamin" class="form-control @error('jenis_kelamin') is-invalid @enderror">
                                            <option value="umum" {{ old('jenis_kelamin', 'umum') === 'umum' ? 'selected' : '' }}>Umum</option>
                                            <option value="putra" {{ old('jenis_kelamin') === 'putra' ? 'selected' : '' }}>Putra</option>
                                            <option value="putri" {{ old('jenis_kelamin') === 'putri' ? 'selected' : '' }}>Putri</option>
                                        </select>
                                        @error('jenis_kelamin')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="status">Status</label>
                                        <select id="status" name="status" class="form-control @error('status') is-invalid @enderror">
                                            <option value="aktif" {{ old('status', 'aktif') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                                            <option value="nonaktif" {{ old('status') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                                        </select>
                                        @error('status')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="waktu_mulai">Waktu Start</label>
                                        <input type="time" id="waktu_mulai" name="waktu_mulai"
                                               value="{{ old('waktu_mulai') }}"
                                               class="form-control @error('waktu_mulai') is-invalid @enderror">
                                        @error('waktu_mulai')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="batas_waktu_menit">Batas Waktu Tempuh (menit)</label>
                                        <input type="number" min="1" id="batas_waktu_menit" name="batas_waktu_menit"
                                               value="{{ old('batas_waktu_menit') }}"
                                               class="form-control @error('batas_waktu_menit') is-invalid @enderror"
                                               placeholder="Contoh: 150">
                                        @error('batas_waktu_menit')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="nomor_dada_mulai">Nomor Dada Awal</label>
                                <input type="number" min="1" id="nomor_dada_mulai" name="nomor_dada_mulai"
                                       value="{{ old('nomor_dada_mulai') }}"
                                       class="form-control @error('nomor_dada_mulai') is-invalid @enderror"
                                       placeholder="Contoh: 1000">
                                @error('nomor_dada_mulai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <span class="help-block"><small>Nomor dada peserta kategori ini akan dimulai dari angka ini.</small></span>
                            </div>

                            <div class="form-group mb-3">
                                <label for="deskripsi">Deskripsi</label>
                                <textarea id="deskripsi" name="deskripsi" rows="4"
                                          class="form-control @error('deskripsi') is-invalid @enderror"
                                          placeholder="Deskripsi kategori lomba">{{ old('deskripsi') }}</textarea>
                                @error('deskripsi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-success waves-effect waves-light">Simpan</button>
                            <a href="{{ route('admin-kategori.index') }}" class="btn btn-secondary waves-effect">Batal</a>
                        </form>

                    </div> <!-- end card-body-->
                </div> <!-- end card -->
            </div> <!-- end col -->
        </div>
        <!-- end row-->

    </div> <!-- container-fluid -->
</div>
@endsection