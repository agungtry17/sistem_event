@extends('landing.layouts.app')

@section('title', 'Blog')

@section('content')
<main>
    <!-- breadcrumb-area -->
    <section id="parallax" class="slider-area breadcrumb-area d-flex align-items-center justify-content-center fix"
        style="background-image:url({{ asset('landing/img/innerpage_bg_img.jpg') }})">
        <div class="slider-shape ss-one layer" data-depth="0.10"><img src="{{ asset('landing/img/doddle_6.png') }}" alt=""></div>
        <div class="slider-shape ss-three layer" data-depth="0.40"><img src="{{ asset('landing/img/doddle_9.png') }}" alt=""></div>
        <div class="slider-shape ss-four layer" data-depth="0.60"><img src="{{ asset('landing/img/doddle_7.png') }}" alt=""></div>
        <div class="container">
            <div class="row">
                <div class="col-xl-6 offset-xl-3 col-lg-8 offset-lg-2">
                    <div class="breadcrumb-wrap text-center">
                        <div class="breadcrumb-title mb-30">
                            <h2>Berita</h2>
                        </div>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ url('/') }}">Beranda</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Berita</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- breadcrumb-area-end -->

    <section class="inner-blog pt-120 pb-140">
        <div class="container">
            <div class="row">
                <div class="col-lg-9">
                    <div class="row">
                        @forelse ($beritaList as $berita)
                            <div class="bsingle__post mb-50 col-8 col-lg-6">
                                @if ($berita->gambar)
                                    <div class="bsingle__post-thumb-news">
                                        <img src="{{ asset('storage/berita/' . $berita->gambar) }}" alt="{{ $berita->judul }}" class="rounded">
                                    </div>
                                @endif
                                <div class="bsingle__content-news">
                                    <div class="meta-info">
                                        <ul class="row">
                                            <li class="col-12 mb-2">
                                                <i class="far fa-calendar"></i>
                                                {{ $berita->terbit_at?->locale('id')->translatedFormat('d F Y') ?? $berita->created_at->locale('id')->translatedFormat('d F Y') }}
                                            </li>
                                        </ul>
                                    </div>
                                    <h4>
                                        <a href="{{ route('berita.show', $berita->slug) }}">{{ $berita->judul }}</a>
                                    </h4>
                                    <p>{{ \Illuminate\Support\Str::limit(strip_tags($berita->ringkasan ?: $berita->isi), 130) }}</p>
                                    <div class="blog__btn">
                                        <a href="{{ route('berita.show', $berita->slug) }}" class="btn">Selengkapnya</a>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p>Berita tidak ditemukan.</p>
                        @endforelse
                        <div class="pagination-wrap mb-50">
                            {{ $beritaList->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection
