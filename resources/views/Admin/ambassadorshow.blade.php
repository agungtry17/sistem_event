@extends('Admin.layouts.app')

@section('title', 'Detail Pacer / Ambassador')

@section('content')
    <main class="page-content">
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pr-3">Konten</div>
            <div class="pl-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0 bg-transparent">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin-dashboard') }}"><i class="mdi mdi-home-outline"></i></a>
                        </li>
                        <li class="breadcrumb-item"><a href="{{ route('admin-ambassador.index') }}">Pacer / Ambassador</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Detail</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!--end breadcrumb-->

        <h6 class="mb-0 text-uppercase">Detail Pacer / Ambassador</h6>
        <hr/>

        <div class="card">
            <div class="card-body">
                <div class="container mt-3 mb-3">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm rounded">
                                <div class="card-body">
                                    @if ($ambassador->foto)
                                        <img src="{{ asset('storage/ambassador/' . $ambassador->foto) }}" alt="{{ $ambassador->nama }}" class="rounded" style="max-width:100%;">
                                    @else
                                        <p class="text-muted text-center mb-0">Tidak ada foto</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="col-md-8">
                            <div class="card border-0 shadow-sm rounded">
                                <div class="card-body">
                                    <h3>{{ strtoupper($ambassador->nama) }}</h3>

                                    @if ($ambassador->status === 'aktif')
                                        <span class="badge badge-success">Aktif</span>
                                    @else
                                        <span class="badge badge-secondary">Nonaktif</span>
                                    @endif

                                    <span class="badge badge-info">{{ $ambassador->jenis_label }}</span>

                                    <hr>

                                    <p class="mb-1"><b>Event:</b> {{ $ambassador->event?->title ?? '-' }}</p>

                                    @if ($ambassador->jenis === 'pacer')
                                        <p class="mb-1"><b>Kategori:</b> {{ $ambassador->kategori?->nama ?? '-' }}</p>
                                        <p class="mb-1"><b>Target Waktu:</b> {{ $ambassador->target_waktu ? substr($ambassador->target_waktu, 0, 5) : '-' }}</p>
                                        @if ($ambassador->pace)
                                            <p class="mb-1"><b>Pace:</b> {{ $ambassador->pace }}</p>
                                        @endif
                                    @endif

                                    <p class="mb-1">
                                        <b>Instagram:</b>
                                        @if ($ambassador->instagram)
                                            <a href="https://instagram.com/{{ $ambassador->instagram }}" target="_blank" rel="noopener">&#64;{{ $ambassador->instagram }}</a>
                                        @else
                                            -
                                        @endif
                                    </p>
                                    <p class="mb-3"><b>Urutan Tampil:</b> {{ $ambassador->urutan }}</p>

                                    <b>Bio:</b>
                                    <p>{!! $ambassador->bio ? nl2br(e($ambassador->bio)) : '-' !!}</p>

                                    <a href="{{ route('admin-ambassador.edit', $ambassador->id) }}" class="btn btn-warning">UBAH</a>
                                    <a href="{{ route('admin-ambassador.index') }}" class="btn btn-secondary">KEMBALI</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection