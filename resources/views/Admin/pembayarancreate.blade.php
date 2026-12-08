@extends('admin.layouts.app')
@section('title', 'Catat Pembayaran')

@section('content')
<div class="page-content">
    <div class="container-fluid">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="font-size-18">Catat Pembayaran</h4>
            <ol class="breadcrumb m-0">
                <li class="breadcrumb-item"><a href="{{ route('admin-dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin-pembayaran.index') }}">Verifikasi Pembayaran</a></li>
                <li class="breadcrumb-item active">Catat</li>
            </ol>
        </div>

        <div class="row">
            <div class="col-xl-8">
                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Form Pembayaran</h4>
                        <p class="card-subtitle mb-4">Hanya pendaftaran yang belum lunas yang muncul di pilihan.</p>

                        <form action="{{ route('admin-pembayaran.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="form-group">
                                <label for="pendaftaran_id">Pendaftaran</label>
                                <select id="pendaftaran_id" name="pendaftaran_id" class="form-control @error('pendaftaran_id') is-invalid @enderror">
                                    <option value="">-- Pilih peserta --</option>
                                    @foreach ($daftarPendaftaran as $p)
                                        <option value="{{ $p->id }}" {{ old('pendaftaran_id') == $p->id ? 'selected' : '' }}>
                                            {{ $p->peserta->nama }} - {{ $p->kategori->event->title }} / {{ $p->kategori->nama }}
                                            (Rp {{ number_format($p->kategori->biaya, 0, ',', '.') }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('pendaftaran_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label for="jumlah">Jumlah Dibayar (Rp)</label>
                                    <input type="number" id="jumlah" name="jumlah" min="1" value="{{ old('jumlah') }}" class="form-control @error('jumlah') is-invalid @enderror">
                                    @error('jumlah') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="tanggal_bayar">Tanggal Bayar</label>
                                    <input type="date" id="tanggal_bayar" name="tanggal_bayar" value="{{ old('tanggal_bayar', date('Y-m-d')) }}" class="form-control @error('tanggal_bayar') is-invalid @enderror">
                                    @error('tanggal_bayar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label for="metode">Metode</label>
                                    <select id="metode" name="metode" class="form-control @error('metode') is-invalid @enderror">
                                        @foreach (['transfer' => 'Transfer Bank', 'qris' => 'QRIS', 'tunai' => 'Tunai'] as $nilai => $label)
                                            <option value="{{ $nilai }}" {{ old('metode', 'transfer') == $nilai ? 'selected' : '' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    @error('metode') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="nama_pengirim">Nama Pengirim</label>
                                    <input type="text" id="nama_pengirim" name="nama_pengirim" value="{{ old('nama_pengirim') }}" class="form-control @error('nama_pengirim') is-invalid @enderror">
                                    @error('nama_pengirim') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="bukti">Bukti Pembayaran (JPG/PNG, maks 2 MB)</label>
                                <input type="file" id="bukti" name="bukti" class="form-control-file @error('bukti') is-invalid @enderror">
                                @error('bukti') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                                <small class="text-muted">Wajib kecuali metode tunai.</small>
                            </div>

                            <button type="submit" class="btn btn-success waves-effect waves-light">Simpan</button>
                            <a href="{{ route('admin-pembayaran.index') }}" class="btn btn-secondary waves-effect">Batal</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection