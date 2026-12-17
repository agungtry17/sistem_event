@extends('landing.layouts.app')

@section('title', $berita->judul)

@section('content')
<main>
    <section id="parallax" class="slider-area breadcrumb-area d-flex align-items-center justify-content-center fix"
        style="background-image:url({{ asset('landing/img/innerpage_bg_img.jpg') }})">
        <div class="container">
            <div class="row">
                <div class="col-xl-8 offset-xl-2 col-lg-10 offset-lg-1">
                    <div class="breadcrumb-wrap text-center">
                        <div class="breadcrumb-title mb-30">
                            <h2>Detail Berita</h2>
                        </div>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ url('/') }}">Beranda</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('berita') }}">Berita</a></li>
                                <li class="breadcrumb-item active" aria-current="page">{{ $berita->judul }}</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="inner-blog b-details-p pt-120 pb-140">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="blog-details-wrap">
                        <div class="details__content pb-50">
                            <div class="row align-items-center mb-30">
                                @if ($berita->gambar)
                                    <div class="col-md-3 mb-30 mb-md-0">
                                        <div class="details__content-img berita-detail-header-image">
                                            <img src="{{ asset('storage/berita/' . $berita->gambar) }}" alt="{{ $berita->judul }}">
                                        </div>
                                    </div>
                                @endif

                                <div class="{{ $berita->gambar ? 'col-md-9' : 'col-md-12' }}">
                                    <h2 class="mb-20">{{ $berita->judul }}</h2>
                                    <div class="meta__info mb-20">
                                        <ul>
                                            @if ($berita->penulis)
                                                <li><i class="far fa-user"></i>{{ $berita->penulis->name }}</li>
                                            @endif
                                            <li>
                                                <i class="far fa-calendar"></i>
                                                {{ ($berita->terbit_at ?? $berita->created_at)->locale('id')->translatedFormat('d F Y') }}
                                            </li>
                                            
                                        </ul>
                                    </div>
                                    @if ($berita->jenis_label)
                                        <li><i class="fas fa-tag"></i>{{ $berita->jenis_label }}</li>
                                    @endif
                                </div>
                            </div>

                            @if ($berita->ringkasan)
                                <p><strong>{{ $berita->ringkasan }}</strong></p>
                            @endif

                            <div class="berita-isi">
                                {!! $berita->isi !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection