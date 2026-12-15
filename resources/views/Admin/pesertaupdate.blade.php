@extends('admin.layouts.app')
@section('title', 'Ubah Peserta')

@section('content')
<div class="page-content">
    <div class="container-fluid">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="font-size-18">Ubah Peserta</h4>
            <ol class="breadcrumb m-0">
                <li class="breadcrumb-item"><a href="{{ route('admin-dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin-peserta.index') }}">Data Peserta</a></li>
                <li class="breadcrumb-item active">Ubah</li>
            </ol>
        </div>

        @php
            $peserta = $pendaftaran->peserta;
            $tglLahir = $peserta->tanggal_lahir ? \Carbon\Carbon::parse($peserta->tanggal_lahir)->format('Y-m-d') : '';
        @endphp

        <div class="row">
            <div class="col-xl-8">
                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Form Ubah Peserta</h4>
                        <p class="card-subtitle mb-4">Perbarui data peserta dan status pendaftaran.</p>

                        <form action="{{ route('admin-peserta.update', $pendaftaran->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label>Event</label>
                                    <input type="text" class="form-control" value="{{ $pendaftaran->kategori->event->title ?? '-' }}" disabled>
                                </div>
                                <div class="col-md-6 form-group">
                                    <label>Kategori Lomba</label>
                                    <input type="text" class="form-control" value="{{ $pendaftaran->kategori->nama ?? '-' }} ({{ $pendaftaran->kategori->jarak_km ?? '-' }} K)" disabled>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="nama">Nama Lengkap</label>
                                <input type="text" id="nama" name="nama" value="{{ old('nama', $peserta->nama) }}" class="form-control @error('nama') is-invalid @enderror">
                                @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label for="nik">NIK</label>
                                    <input type="text" id="nik" name="nik" maxlength="16" value="{{ old('nik', $peserta->nik) }}" class="form-control @error('nik') is-invalid @enderror">
                                    @error('nik') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="tanggal_lahir">Tanggal Lahir</label>
                                    <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir', $tglLahir) }}" class="form-control @error('tanggal_lahir') is-invalid @enderror">
                                    @error('tanggal_lahir') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label for="jenis_kelamin">Jenis Kelamin</label>
                                    <select id="jenis_kelamin" name="jenis_kelamin" class="form-control @error('jenis_kelamin') is-invalid @enderror">
                                        <option value="putra" {{ old('jenis_kelamin', $peserta->jenis_kelamin) == 'putra' ? 'selected' : '' }}>Putra</option>
                                        <option value="putri" {{ old('jenis_kelamin', $peserta->jenis_kelamin) == 'putri' ? 'selected' : '' }}>Putri</option>
                                    </select>
                                    @error('jenis_kelamin') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="golongan_darah">Golongan Darah</label>
                                    <select id="golongan_darah" name="golongan_darah" class="form-control @error('golongan_darah') is-invalid @enderror">
                                        @foreach (['-', 'A', 'B', 'AB', 'O'] as $gd)
                                            <option value="{{ $gd }}" {{ old('golongan_darah', $peserta->golongan_darah) == $gd ? 'selected' : '' }}>{{ $gd == '-' ? 'Tidak tahu' : $gd }}</option>
                                        @endforeach
                                    </select>
                                    @error('golongan_darah') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label for="telepon">Telepon / WhatsApp</label>
                                    <input type="text" id="telepon" name="telepon" value="{{ old('telepon', $peserta->telepon) }}" class="form-control @error('telepon') is-invalid @enderror">
                                    @error('telepon') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="email">Email</label>
                                    <input type="email" id="email" name="email" value="{{ old('email', $peserta->email) }}" class="form-control @error('email') is-invalid @enderror">
                                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label for="kontak_darurat_nama">Nama Kontak Darurat</label>
                                    <input type="text" id="kontak_darurat_nama" name="kontak_darurat_nama" value="{{ old('kontak_darurat_nama', $peserta->kontak_darurat_nama) }}" class="form-control @error('kontak_darurat_nama') is-invalid @enderror">
                                    @error('kontak_darurat_nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="kontak_darurat_telp">Telepon Kontak Darurat</label>
                                    <input type="text" id="kontak_darurat_telp" name="kontak_darurat_telp" value="{{ old('kontak_darurat_telp', $peserta->kontak_darurat_telp) }}" class="form-control @error('kontak_darurat_telp') is-invalid @enderror">
                                    @error('kontak_darurat_telp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="ukuran_jersey">Ukuran Jersey</label>
                                <select id="ukuran_jersey" name="ukuran_jersey" class="form-control @error('ukuran_jersey') is-invalid @enderror">
                                    @foreach (['XS', 'S', 'M', 'L', 'XL', 'XXL'] as $u)
                                        <option value="{{ $u }}" {{ old('ukuran_jersey', $peserta->ukuran_jersey) == $u ? 'selected' : '' }}>{{ $u }}</option>
                                    @endforeach
                                </select>
                                @error('ukuran_jersey') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <hr>

                            <div class="row">
                                <div class="col-md-4 form-group">
                                    <label for="nomor_dada">Nomor Dada</label>
                                    <input type="text" id="nomor_dada" name="nomor_dada" value="{{ old('nomor_dada', $pendaftaran->nomor_dada) }}" placeholder="Opsional" class="form-control @error('nomor_dada') is-invalid @enderror">
                                    @error('nomor_dada') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-4 form-group">
                                    <label for="status_bayar">Status Bayar</label>
                                    <select id="status_bayar" name="status_bayar" class="form-control @error('status_bayar') is-invalid @enderror">
                                        @foreach (['menunggu' => 'Menunggu', 'lunas' => 'Lunas', 'batal' => 'Batal'] as $val => $label)
                                            <option value="{{ $val }}" {{ old('status_bayar', $pendaftaran->status_bayar) == $val ? 'selected' : '' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    @error('status_bayar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-4 form-group">
                                    <label for="status_racepack">Status Racepack</label>
                                    <select id="status_racepack" name="status_racepack" class="form-control @error('status_racepack') is-invalid @enderror">
                                        @foreach (['belum' => 'Belum diambil', 'sudah' => 'Sudah diambil'] as $val => $label)
                                            <option value="{{ $val }}" {{ old('status_racepack', $pendaftaran->status_racepack) == $val ? 'selected' : '' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    @error('status_racepack') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            <button type="submit" class="btn btn-success waves-effect waves-light">Simpan</button>
                            <a href="{{ route('admin-peserta.index') }}" class="btn btn-secondary waves-effect">Batal</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection