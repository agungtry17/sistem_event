@extends('landing.layouts.app')

@section('title', $event->title)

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
                            <h2>{{ $event->title }}</h2>
                        </div>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ url('/') }}">Beranda</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Detail Event</li>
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
                <div class="col-lg-8 offset-lg-2">
                    <div class="bsingle__post mb-50">
                        @if ($event->banner)
                            <div class="bsingle__post-thumb">
                                <img src="{{ asset('storage/' . $event->banner) }}" alt="{{ $event->title }}">
                            </div>
                        @endif
                        <div class="bsingle__content">
                            <div class="meta-info">
                                <ul>
                                    <li><i class="far fa-calendar"></i>{{ \Carbon\Carbon::parse($event->start_date)->locale('id')->translatedFormat('d F Y, H:i') }} sampai {{ \Carbon\Carbon::parse($event->end_date)->locale('id')->translatedFormat('d F Y, H:i') }}</li>
                                    <li><i class="fas fa-map-marker-alt"></i>{{ $event->location }}</li>
                                </ul>
                            </div>
                            <h2>{{ $event->title }}</h2>
                            <p>{!! nl2br(e($event->description)) !!}</p>
                            <div class="blog__btn">
                                <a href="{{ route('Event') }}" class="btn">Kembali ke Daftar Event</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection