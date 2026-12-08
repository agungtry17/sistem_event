@extends('admin.layouts.app')
@section('title', 'Detail Pembayaran')

@section('content')
@php
    $p     = $pembayaran->pendaftaran;
    $biaya = $p->kategori->biaya;
    $warna = ['menunggu' => 'warning', 'diverifikasi' => 'success', 'ditolak' => 'danger'][$pembayaran->status];
@endphp
<div class="page-content">
    <div class="container-fluid">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="font-size-18">Detail Pembayaran</h4>
            <ol class="breadcrumb m-0">
                <li class="breadcrumb-item"><a href="{{ route('admin-dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin-pembayaran.index') }}">Verifikasi Pembayaran</a></li>
                <li class="breadcrumb-item active">Detail</li>
            </ol>
        </div>

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="row">
            <div class="col-xl-7">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title mb-3">Data Pembayaran</h4>
                        <table class="table table-borderless mb-0">
                            <tr><th style="width:35%">Peserta</th><td>{{ $p->peserta->nama }} ({{ $p->peserta->nik }})</td></tr>
                            <tr><th>Event</th><td>{{ $p->kategori->event->title ?? '-' }}</td></tr>
                            <tr><th>Kategori</th><td>{{ $p->kategori->nama }}</td></tr>
                            <tr><th>Biaya Kategori</th><td>Rp {{ number_format($biaya, 0, ',', '.') }}</td></tr>
                            <tr><th>Jumlah Dibayar</th><td>Rp {{ number_format($pembayaran->jumlah, 0, ',', '.') }}</td></tr>
                            <tr><th>Metode</th><td>{{ strtoupper($pembayaran->metode) }}</td></tr>
                            <tr><th>Nama Pengirim</th><td>{{ $pembayaran->nama_pengirim ?? '-' }}</td></tr>
                            <tr><th>Tanggal Bayar</th><td>{{ $pembayaran->tanggal_bayar->format('d-m-Y') }}</td></tr>
                            <tr><th>Status</th><td><span class="badge badge-{{ $warna }}">{{ ucfirst($pembayaran->status) }}</span></td></tr>
                            @if ($pembayaran->diverifikasi_pada)
                                <tr><th>Diproses Pada</th><td>{{ $pembayaran->diverifikasi_pada->format('d-m-Y H:i') }}</td></tr>
                            @endif
                            @if ($pembayaran->catatan_admin)
                                <tr><th>Catatan</th><td>{{ $pembayaran->catatan_admin }}</td></tr>
                            @endif
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-xl-5">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title mb-3">Bukti Pembayaran</h4>
                        @if ($pembayaran->bukti)
                            <a href="{{ asset('storage/' . $pembayaran->bukti) }}" target="_blank">
                                <img src="{{ asset('storage/' . $pembayaran->bukti) }}" alt="Bukti pembayaran" class="img-fluid rounded">
                            </a>
                        @else
                            <p class="text-muted mb-0">Tidak ada bukti (pembayaran tunai).</p>
                        @endif
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title mb-3">Verifikasi</h4>

                        @if ($pembayaran->jumlah < $biaya)
                            <div class="alert alert-warning">Jumlah dibayar kurang dari biaya kategori.</div>
                        @endif

                        <form action="{{ route('admin-pembayaran.update', $pembayaran->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="form-group">
                                <label for="status">Keputusan</label>
                                <select id="status" name="status" class="form-control @error('status') is-invalid @enderror">
                                    <option value="diverifikasi" {{ old('status', $pembayaran->status) == 'diverifikasi' ? 'selected' : '' }}>Setujui (lunas)</option>
                                    <option value="ditolak" {{ old('status', $pembayaran->status) == 'ditolak' ? 'selected' : '' }}>Tolak</option>
                                </select>
                                @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="form-group">
                                <label for="catatan_admin">Catatan <small class="text-muted">(wajib jika ditolak)</small></label>
                                <textarea id="catatan_admin" name="catatan_admin" rows="3" class="form-control @error('catatan_admin') is-invalid @enderror">{{ old('catatan_admin', $pembayaran->catatan_admin) }}</textarea>
                                @error('catatan_admin') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <button type="submit" class="btn btn-success waves-effect waves-light">Simpan Keputusan</button>
                            <a href="{{ route('admin-pembayaran.index') }}" class="btn btn-secondary waves-effect">Kembali</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection