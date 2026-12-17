@extends('landing.layouts.app')

@section('title', $featured->title ?? 'Beranda')

@section('content')
<main>

    {{-- ===== HERO: event unggulan ===== --}}
    <section id="parallax" class="slider-area slider-bg second-slider-bg d-flex align-items-center justify-content-center fix"
        style="background-image:url({{ asset('landing/img/header1_bg_img.jpg') }})">
        <div class="slider-shape ss-one layer" data-depth="0.10"><img src="{{ asset('landing/img/shape/slider_shape01.png') }}" alt="shape"></div>
        <div class="slider-shape ss-two layer" data-depth="0.30"><img src="{{ asset('landing/img/shape/slider_shape02.png') }}" alt="shape"></div>
        <div class="slider-shape ss-three layer" data-depth="0.40"><img src="{{ asset('landing/img/shape/slider_shape03.png') }}" alt="shape"></div>
        <div class="slider-shape ss-four layer" data-depth="0.60"><img src="{{ asset('landing/img/shape/slider_shape04.png') }}" alt="shape"></div>
        <div class="slider-shape ss-five layer" data-depth="0.20"><img src="{{ asset('landing/img/shape/slider_shape05.png') }}" alt="shape"></div>
        <div class="slider-shape ss-six layer" data-depth="0.15"><img src="{{ asset('landing/img/shape/slider_shape06.png') }}" alt="shape"></div>
        <div class="slider-shape ss-eight layer" data-depth="0.50"><img src="{{ asset('landing/img/man_header1.png') }}" alt="shape"></div>

        <div class="slider-active">
            <div class="single-slider">
                <div class="container">
                    <div class="row">
                        <div class="col-8">
                            <div class="slider-content second-slider-content">
                                @if ($featured)
                                    <ul data-animation="fadeInUp animated" data-delay=".2s">
                                        <li><i class="fas fa-map-marker-alt"></i> {{ $featured->location }}</li>
                                        <li>
                                            <i class="far fa-clock"></i>
                                            {{ $featured->start_date->translatedFormat('d F Y') }}
                                            @if (! $featured->start_date->isSameDay($featured->end_date))
                                                - {{ $featured->end_date->translatedFormat('d F Y') }}
                                            @endif
                                        </li>
                                    </ul>
                                    <h2 data-animation="fadeInUp animated" data-delay=".4s">{{ strtoupper($featured->title) }}</h2>

                                    <div countdown class="conterdown wow fadeInDown animated" data-animation="fadeInDown animated"
                                        data-delay=".2s" data-date="{{ $featured->start_date->format('M j Y H:i:s') }}">
                                        <div class="timer">
                                            <div class="timer-outer bdr1">
                                                <span class="days" data-days>0</span>
                                                <div class="smalltext">Hari</div>
                                                <div class="value-bar"></div>
                                            </div>
                                            <div class="timer-outer bdr2">
                                                <span class="hours" data-hours>0</span>
                                                <div class="smalltext">Jam</div>
                                            </div>
                                            <div class="timer-outer bdr3">
                                                <span class="minutes" data-minutes>0</span>
                                                <div class="smalltext">Menit</div>
                                            </div>
                                            <div class="timer-outer bdr4">
                                                <span class="seconds" data-seconds>0</span>
                                                <div class="smalltext">Detik</div>
                                            </div>
                                            <p id="time-up"></p>
                                        </div>
                                    </div>
                                @else
                                    <h2 data-animation="fadeInUp animated" data-delay=".4s">Segera Hadir</h2>
                                    <p class="text-white">Event berikutnya sedang kami siapkan.</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== TENTANG ===== --}}
    @if ($featured)
    <section id="about" class="about-area about-p pt-120 pb-120 p-relative">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    @foreach ([
                        ['icon_1.png', 'Run & Fun'],
                        ['icon_2.png', 'Race Pack Lengkap'],
                        ['icon_3.png', 'Medali Finisher'],
                        ['icon_4.png', 'Seru Bersama'],
                    ] as $i => [$ikon, $judul])
                        <div class="feature-box wow fadeInDown animated" data-animation="fadeInDown animated" data-delay=".2s">
                            <div class="crl mb-30">
                                <img src="{{ asset('landing/img/' . $ikon) }}" alt="ikon">
                                <span>{{ $i + 1 }}</span>
                            </div>
                            <h4>{{ $judul }}</h4>
                        </div>
                    @endforeach
                </div>
                <div class="col-lg-6">
                    <div class="about-content s-about-content pl-30">
                        <div class="about-title second-atitle">
                            <div class="text-outline wow fadeInUp animated" data-animation="fadeInUp animated" data-delay=".2s">
                                <span>RUN</span>
                            </div>
                            <span class="wow fadeInUp animated" data-animation="fadeInUp animated" data-delay=".3s">Tentang Event</span>
                            <h2 class="wow fadeInUp animated" data-animation="fadeInUp animated" data-delay=".4s">Kenapa Harus Ikut?</h2>
                        </div>
                        <div class="wow fadeInDown animated" data-animation="fadeInUp animated" data-delay=".2s">
                            <p>{!! nl2br(e(\Illuminate\Support\Str::limit(strip_tags($featured->description), 500))) !!}</p>
                            <a href="{{ url('/event/' . $featured->slug) }}" class="btn mt-20">
                                <i class="fas fa-ticket"></i> Daftar Sekarang
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif

    @if($ambassadors->isNotEmpty())
        <section id="ambassador" class="team-area p-relative pt-120 pb-120 fix">
            <div class="section-t team-t paroller" data-paroller-factor="0.15" data-paroller-factor-lg="0.15" data-paroller-factor-md="0.15" data-paroller-factor-sm="0.15" data-paroller-type="foreground" data-paroller-direction="horizontal"><h2>Ambassador</h2></div>
            <div class="circal1 item-zoom-inout"></div>
            <div class="circal2 item-zoom-inout"></div>
            <div class="circal3 item-zoom-inout"></div>
            <div class="circal4 item-zoom-inout"></div>

            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-6 col-lg-8">
                        <div class="section-title text-center mb-80">
                            <span class="wow fadeInUp animated" data-animation="fadeInUp animated" data-delay=".2s">Runners</span>
                            <h2 class="wow fadeInUp animated" data-animation="fadeInUp animated" data-delay=".4s">Ambassador Kami</h2>
                        </div>
                    </div>
                </div>

                <div class="row justify-content-center">
                    @foreach($ambassadors as $a)
                        @php
                            $ig = basename(rtrim(strtok(ltrim(trim((string) $a->instagram), '@'), '?') ?: '', '/'));
                        @endphp

                        <div class="col-lg-3 col-md-6 wow fadeInDown animated" data-animation="fadeInUp animated" data-delay=".2s">
                            <div class="single-team text-center pt-50 pb-50 mb-30">
                                <div class="tag">{{ $a->jenis_label }}</div>

                                <div class="team-thumb">
                                    <img src="{{ asset('storage/ambassador/' . $a->foto) }}" alt="{{ $a->nama }}"
                                        style="width:140px; height:140px; object-fit:cover; border-radius:50%;">
                                </div>

                                <div class="team-info">
                                    <h5>{{ $a->nama }}</h5>
                                    <p>{{ $a->kategori?->nama ?? $a->jenis_label }}</p>
                                    <strong>{{ $a->event?->title }}</strong>

                                    @if($ig !== '')
                                        <div class="team-social pt-15 pb-15 mb-15">
                                            <a href="https://instagram.com/{{ $ig }}" target="_blank" rel="noopener" aria-label="Instagram {{ $a->nama }}"><i class="fab fa-instagram"></i></a>
                                        </div>
                                    @endif

                                    @if($a->pace)
                                        <span class="d-block">Pace {{ $a->pace }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ===== STATISTIK ===== --}}
    <div class="counter-area pt-120 pb-120"
        style="background-image:url({{ asset('landing/img/counter_bg.jpg') }});background-size: cover;">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-sm-6">
                    <div class="about-title second-atitle">
                        <span class="wow fadeInUp animated" data-animation="fadeInUp animated" data-delay=".2s">Bergabunglah</span>
                        <h2 class="wow fadeInUp animated" data-animation="fadeInUp animated" data-delay=".2s">Lari Bersama Ribuan Pelari</h2>
                        <h5 class="wow fadeInUp animated" data-animation="fadeInUp animated" data-delay=".2s">Pilih jarak yang sesuai dengan kemampuanmu</h5>
                    </div>
                </div>
                <div class="col-lg-6 col-sm-6">
                    <div class="single-counter text-center mb-30 cr1">
                        <div class="counter p-relative">
                            <span class="count">{{ $totalEvent }}</span>
                        </div>
                        <p>Event</p>
                    </div>
                    <div class="single-counter text-center mb-30 cr2">
                        <div class="counter p-relative">
                            <span class="count">{{ $totalKategori }}</span>
                        </div>
                        <p>Kategori Lomba</p>
                    </div>
                    <div class="single-counter text-center mb-30 cr3">
                        <div class="counter p-relative">
                            <span class="count">{{ $totalPeserta }}</span>
                        </div>
                        <p>Pelari Terdaftar</p>
                    </div>
                    <div class="cr4"></div>
                    <div class="cr5"></div>
                    <div class="cr6"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== DAFTAR EVENT ===== --}}
    <div class="event fix pt-120 pb-120">
        <div class="section-t team-t paroller" data-paroller-factor="0.15" data-paroller-factor-lg="0.15"
            data-paroller-factor-md="0.15" data-paroller-factor-sm="0.15" data-paroller-type="foreground"
            data-paroller-direction="horizontal"><h2>Event</h2></div>
        <div class="row justify-content-center">
            <div class="col-xl-6 col-lg-8">
                <div class="section-title text-center mb-80">
                    <span class="wow fadeInUp animated" data-animation="fadeInUp animated" data-delay=".2s">Event</span>
                    <h2 class="wow fadeInUp animated" data-animation="fadeInUp animated" data-delay=".2s">Event Terdekat</h2>
                </div>
            </div>
        </div>
        <div class="container">
            @forelse ($eventList as $e)
                <div class="row mb-30">
                    <div class="col-lg-2">
                        <div class="user">
                            <div class="title">
                                @if ($e->banner)
                                    <img src="{{ asset('storage/eventbanner/' . $e->banner) }}" alt="{{ $e->title }}"
                                        class="rounded" style="width:100%;height:230px;object-fit:cover;">
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-10">
                        <div class="event-list-content fix">
                            <ul>
                                <li><i class="fas fa-map-marker-alt"></i> {{ $e->location }}</li>
                                <li>
                                    <i class="far fa-clock"></i>
                                    {{ $e->start_date->translatedFormat('d F Y') }}
                                    @if (! $e->start_date->isSameDay($e->end_date))
                                        - {{ $e->end_date->translatedFormat('d F Y') }}
                                    @endif
                                </li>
                            </ul>
                            <h2>{{ strtoupper($e->title) }}</h2>
                            <p>{{ \Illuminate\Support\Str::limit(strip_tags($e->description), 220) }}</p>
                            <a href="{{ url('/event/' . $e->slug) }}" class="btn mt-20 mr-10">
                                <i class="fas fa-ticket"></i> Daftar
                            </a>
                            <a href="{{ url('/event/' . $e->slug) }}" class="btn mt-20">Selengkapnya</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center">
                    <p>Belum ada event yang dipublikasikan.</p>
                </div>
            @endforelse
        </div>
    </div>

    {{-- ===== KATEGORI LOMBA & HARGA (event unggulan) ===== --}}
    @if ($featured && $kategoriList->isNotEmpty())
    <section id="pricing" class="pricing-area pt-113 pb-90 fix"
        style="background-image:url({{ asset('landing/img/pricing_bg.jpg') }});background-size: cover;">
        <div class="section-t team-t paroller" data-paroller-factor="0.15" data-paroller-factor-lg="0.15"
            data-paroller-factor-md="0.15" data-paroller-factor-sm="0.15" data-paroller-type="foreground"
            data-paroller-direction="horizontal"><h2>Kategori</h2></div>
        <div class="row justify-content-center">
            <div class="col-xl-6 col-lg-8">
                <div class="section-title text-center mb-80">
                    <span class="wow fadeInUp animated" data-animation="fadeInUp animated" data-delay=".2s">Kategori Lomba</span>
                    <h2 class="wow fadeInUp animated" data-animation="fadeInUp animated" data-delay=".4s">Pilih Jarakmu</h2>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="row justify-content-center">
                @foreach ($kategoriList as $k)
                    @php
                        $persen = $k->kuota > 0 ? min(100, round($k->terdaftar / $k->kuota * 100)) : 0;
                        $penuh  = $k->kuota > 0 && $k->terdaftar >= $k->kuota;
                    @endphp
                    <div class="col-lg-4 col-md-6">
                        <div class="pricing-box {{ $loop->index === 1 ? 'active' : '' }} text-center mb-30 wow fadeInDown animated"
                            data-animation="fadeInDown animated" data-delay=".2s">
                            @if ($penuh)
                                <div class="tag">Penuh</div>
                            @endif
                            <div class="pricing-head">
                                <h4>{{ $k->nama }}</h4>
                                <div class="price-count mb-30">
                                    @if ($k->biaya > 0)
                                        <h2 style="font-size: 55px;"><small>Rp</small>{{ number_format($k->biaya, 0, ',', '.') }}</h2>
                                    @else
                                        <h2>Gratis</h2>
                                    @endif
                                </div>
                            </div>
                            <div class="pricing-body mb-40">
                                <p>Kuota {{ number_format($k->kuota) }} pelari.</p>
                                <div class="bar"><span style="width:{{ $persen }}%;"></span></div>
                                <div class="bar-no">{{ $k->terdaftar }}/{{ $k->kuota }} terdaftar</div>
                                <div class="pricing-btn mt-40">
                                    @if ($penuh)
                                        <a href="#" class="btn disabled" aria-disabled="true">Kuota Penuh</a>
                                    @else
                                        <a href="{{ url('/event/' . $featured->slug) }}" class="btn">
                                            <i class="fas fa-ticket"></i> Daftar
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif
    
</main>
@endsection