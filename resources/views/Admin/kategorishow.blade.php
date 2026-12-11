@extends('Admin.layouts.app')

@section('title', 'Detail Kategori Lomba')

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
                        <li class="breadcrumb-item active" aria-current="page">Detail Kategori</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!--end breadcrumb-->

        <h6 class="mb-0 text-uppercase">Detail Kategori Lomba</h6>
        <hr/>

        @php
            $jarak  = rtrim(rtrim(number_format($kategori->jarak_km, 2, ',', '.'), '0'), ',');
            $persen = $kategori->kuota > 0 ? min(100, round($terisi / $kategori->kuota * 100)) : 0;
            $sisa   = max(0, $kategori->kuota - $terisi);
        @endphp

        <div class="card">
            <div class="card-body">
                <div class="container mt-3 mb-3">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm rounded">
                                <div class="card-body text-center">
                                    <h1 class="display-3 font-weight-bold mb-0">{{ $jarak }}</h1>
                                    <p class="text-muted mb-3">KILOMETER</p>

                                    <h4 class="mb-0">{{ $kategori->biaya_rupiah }}</h4>
                                    <p class="text-muted mb-4">Biaya Pendaftaran</p>

                                    <div class="progress mb-2" style="height:10px;">
                                        <div class="progress-bar bg-success" style="width: {{ $persen }}%"></div>
                                    </div>
                                    <p class="mb-0">
                                        Terdaftar <b>{{ $terisi }}</b> dari {{ number_format($kategori->kuota, 0, ',', '.') }}
                                    </p>
                                    <small class="text-muted">{{ $lunas }} lunas &middot; sisa kuota {{ $sisa }}</small>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-8">
                            <div class="card border-0 shadow-sm rounded">
                                <div class="card-body">
                                    <h3>{{ strtoupper($kategori->nama) }}</h3>

                                    @if ($kategori->status === 'aktif')
                                        <span class="badge badge-success">Aktif</span>
                                    @else
                                        <span class="badge badge-secondary">Nonaktif</span>
                                    @endif

                                    <span class="badge badge-info">{{ ucfirst($kategori->jenis_kelamin) }}</span>

                                    <hr>

                                    <p class="mb-1"><b>Event:</b> {{ strtoupper($kategori->event?->title) }}</p>
                                    <p class="mb-1"><b>Kuota:</b> {{ number_format($kategori->kuota, 0, ',', '.') }} peserta</p>
                                    <p class="mb-1"><b>Usia Minimum:</b> {{ $kategori->usia_minimum }} tahun</p>
                                    <p class="mb-1">
                                        <b>Waktu Start:</b>
                                        {{ $kategori->waktu_mulai ? \Carbon\Carbon::parse($kategori->waktu_mulai)->format('H:i') . ' WIB' : '-' }}
                                    </p>
                                    <p class="mb-1"><b>Batas Waktu Tempuh:</b> {{ $kategori->batas_waktu }}</p>
                                    <p class="mb-3"><b>Nomor Dada Awal:</b> {{ $kategori->nomor_dada_mulai ?? '-' }}</p>

                                    <b>Deskripsi:</b>
                                    <p>{!! nl2br(e($kategori->deskripsi ?: '-')) !!}</p>

                                    <a href="{{ route('admin-kategori.edit', $kategori->id) }}" class="btn btn-warning">UBAH</a>
                                    <a href="{{ route('admin-kategori.index') }}" class="btn btn-secondary">KEMBALI</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection