@extends('Admin.layouts.app')

@section('title', 'Detail Berita')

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
                        <li class="breadcrumb-item"><a href="{{ route('admin-berita.index') }}">Data Berita</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Detail Berita</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!--end breadcrumb-->

        <h6 class="mb-0 text-uppercase">Detail Berita</h6>
        <hr/>

        <div class="card">
            <div class="card-body">
                <div class="container mt-3 mb-3">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm rounded">
                                <div class="card-body">
                                    @if ($berita->gambar)
                                        <img src="{{ asset('storage/berita/' . $berita->gambar) }}" alt="{{ $berita->judul }}" class="rounded" style="max-width:100%;">
                                    @else
                                        <p class="text-muted text-center mb-0">Tidak ada gambar</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="col-md-8">
                            <div class="card border-0 shadow-sm rounded">
                                <div class="card-body">
                                    <h3>{{ strtoupper($berita->judul) }}</h3>

                                    @if (strtolower($berita->status) === 'terbit' || $berita->status === 'published')
                                        <span class="badge badge-success">Terbit</span>
                                    @else
                                        <span class="badge badge-secondary">Draft</span>
                                    @endif

                                    <span class="badge badge-info">{{ ucfirst($berita->jenis) }}</span>

                                    <hr>

                                    <p class="mb-1"><b>Event:</b> {{ $berita->event->title ?? 'Umum (tanpa event)' }}</p>
                                    <p class="mb-3">
                                        <b>Tanggal Terbit:</b>
                                        {{ $berita->tanggal_terbit ? \Carbon\Carbon::parse($berita->tanggal_terbit)->translatedFormat('d F Y H:i') : '-' }}
                                    </p>

                                    @if ($berita->ringkasan)
                                        <b>Ringkasan:</b>
                                        <p>{{ $berita->ringkasan }}</p>
                                    @endif

                                    <b>Isi Berita:</b>
                                    <p>{!! nl2br(e($berita->isi)) !!}</p>

                                    <a href="{{ route('admin-berita.edit', $berita->id) }}" class="btn btn-warning">UBAH</a>
                                    <a href="{{ route('admin-berita.index') }}" class="btn btn-secondary">KEMBALI</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection