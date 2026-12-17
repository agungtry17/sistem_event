@extends('landing.layouts.app')

@section('title', 'Daftar Event')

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
                            <h2>Daftar Event</h2>
                        </div>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ url('/') }}">Beranda</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Event</li>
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
                        @forelse ($events as $event)
                            <div class="bsingle__post mb-50 col-8 col-lg-6">
                                @if ($event->banner)
                                    <div class="bsingle__post-thumb">
                                        <img src="{{ asset('storage/eventbanner/' . $event->banner) }}" alt="{{ $event->title }}">
                                    </div>
                                @endif
                                <div class="bsingle__content">
                                    <div class="meta-info">
                                        <ul class="row">
                                            <li class="col-12 mb-2"><i class="far fa-calendar"></i>{{ \Carbon\Carbon::parse($event->start_date)->locale('id')->translatedFormat('d F Y') }}</li>
                                            <li class="col-12 mb-2"><i class="fas fa-map-marker-alt"></i>{{ \Illuminate\Support\Str::limit(strip_tags($event->location), 45) }}</li>
                                        </ul>
                                    </div>
                                    <h4><a href="{{ route('event.show', $event->slug) }}">{{ $event->title }}</a></h4>
                                    <p>{{ \Illuminate\Support\Str::limit(strip_tags($event->description), 130) }}</p>
                                    <div class="blog__btn">
                                        <a href="{{ route('event.show', $event->slug) }}" class="btn">Lihat Detail</a>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p>Event tidak ditemukan. <a href="{{ route('Event') }}">Lihat semua event</a></p>
                        @endforelse
                        <div class="pagination-wrap mb-50">
                            {{ $events->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
                </div>

                <div class="col-lg-3">
                    <aside>
                        <div class="widget mb-40">
                            <div class="widget-title text-center">
                                <h4>Cari Event</h4>
                            </div>
                            <div class="slidebar__form">
                                <form action="{{ route('Event') }}" method="GET">
                                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Ketik nama event...">
                                    <button type="submit"><i class="fas fa-search"></i></button>
                                </form>
                            </div>
                        </div>
                    </aside>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection