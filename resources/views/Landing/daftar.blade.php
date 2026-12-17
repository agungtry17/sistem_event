@extends('landing.layouts.app')

@section('content')
<section class="pb-80">
    <div style='background:#002691; height:110px;'></div>

    <div class="container pt-100">
        <h3>Pendaftaran {{ $event->title }}</h3>
        <p>Kategori <strong>{{ $kategori->nama }}</strong> ({{ $kategori->jarak_km }} km),
           biaya <strong>{{ $kategori->biaya_rupiah }}</strong>, sisa kuota {{ $sisa }}</p>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif

        @if($sisa > 0)
        <form method="POST" action="{{ route('daftar.store', [$event->slug, $kategori->id]) }}">
            @csrf
            <div class="row">
                <div class="col-md-6 form-group"><label>Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" value="{{ old('nama') }}" required></div>
                <div class="col-md-6 form-group"><label>NIK (16 digit)</label>
                    <input type="text" name="nik" class="form-control" maxlength="16" value="{{ old('nik') }}" required></div>
                <div class="col-md-6 form-group"><label>Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required></div>
                <div class="col-md-6 form-group"><label>No. Telepon</label>
                    <input type="text" name="telepon" class="form-control" value="{{ old('telepon') }}" required></div>
                <div class="col-md-4 form-group"><label>Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir') }}" required></div>
                <div class="col-md-4 form-group"><label>Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-control" required>
                        <option value="">Pilih</option>
                        <option value="putra" @selected(old('jenis_kelamin')==='putra')>Laki-laki</option>
                        <option value="putri" @selected(old('jenis_kelamin')==='putri')>Perempuan</option>
                    </select></div>
                <div class="col-md-4 form-group"><label>Golongan Darah (opsional)</label>
                    <select name="golongan_darah" class="form-control">
                        <option value="">-</option>
                        @foreach(['A','B','AB','O'] as $g)
                            <option value="{{ $g }}" @selected(old('golongan_darah')===$g)>{{ $g }}</option>
                        @endforeach
                    </select></div>
                <div class="col-md-4 form-group"><label>Kontak Darurat (Nama)</label>
                    <input type="text" name="kontak_darurat_nama" class="form-control" value="{{ old('kontak_darurat_nama') }}" required></div>
                <div class="col-md-4 form-group"><label>Kontak Darurat (Telepon)</label>
                    <input type="text" name="kontak_darurat_telp" class="form-control" value="{{ old('kontak_darurat_telp') }}" required></div>
                <div class="col-md-4 form-group"><label>Ukuran Jersey</label>
                    <select name="ukuran_jersey" class="form-control" required>
                        <option value="">Pilih</option>
                        @foreach(['S','M','L','XL','XXL'] as $u)
                            <option value="{{ $u }}" @selected(old('ukuran_jersey')===$u)>{{ $u }}</option>
                        @endforeach
                    </select></div>
            </div>
            <button type="submit" class="btn">Daftar</button>
        </form>
        @else
            <div class="alert alert-warning">Kuota kategori ini sudah penuh.</div>
        @endif
    </div>
</section>
@endsection