@extends('Landing.layouts.app')

@section('content')
@php
    $handle = fn ($v) => basename(rtrim(ltrim(trim((string) $v), '@'), '/'));
    $link = fn ($v, $base) => preg_match('~^https?://~i', (string) $v) ? $v : $base . $handle($v);

    $wa = preg_replace('/\D/', '', (string) $setting->whatsapp);
    $wa = preg_replace('/^0/', '62', $wa);

    $kartu = array_filter([
        $setting->alamat  ? ['fas fa-map-marker-alt', 'Alamat', $setting->alamat, 'https://maps.google.com/?q=' . urlencode($setting->alamat)] : null,
        $setting->email   ? ['fas fa-envelope', 'Email', $setting->email, 'mailto:' . $setting->email] : null,
        $setting->telepon ? ['fas fa-phone', 'Telepon', $setting->telepon, 'tel:' . preg_replace('/[^\d+]/', '', $setting->telepon)] : null,
        $wa               ? ['fab fa-whatsapp', 'WhatsApp', $setting->whatsapp, 'https://wa.me/' . $wa] : null,
    ]);

    $sosmed = array_filter([
        'fab fa-instagram'  => $setting->instagram ? $link($setting->instagram, 'https://instagram.com/') : null,
        'fab fa-facebook-f' => $setting->facebook  ? $link($setting->facebook, 'https://facebook.com/') : null,
        'fab fa-youtube'    => $setting->youtube   ? $link($setting->youtube, 'https://youtube.com/@') : null,
        'fab fa-tiktok'     => $setting->tiktok    ? $link($setting->tiktok, 'https://tiktok.com/@') : null,
    ]);
@endphp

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
                        <div class="section-title text-center">
                            <span>Kontak</span>
                            <h2 class="text-white mb-3">Hubungi {{ $setting->nama_situs }}</h2>
                            @if($setting->tagline)
                            <p class="text-white">{{ $setting->tagline }}</p>@endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- breadcrumb-area-end -->

<section class="pt-80 pb-120">
    <div class="container">
        <div class="row justify-content-center">
            @foreach($kartu as [$ikon, $judul, $teks, $url])
                <div class="col-lg-3 col-md-6 mb-30">
                    <a href="{{ $url }}" target="_blank" rel="noopener"
                       class="d-block text-center bg-white shadow-sm h-100"
                       style="padding:35px 20px; border-radius:12px;">
                        <i class="{{ $ikon }}" style="font-size:32px; color:#ff007a;"></i>
                        <h5 class="mt-3">{{ $judul }}</h5>
                        <p class="mb-0" style="overflow-wrap:anywhere;">{{ $teks }}</p>
                    </a>
                </div>
            @endforeach
        </div>

        @if($sosmed)
            <div class="team-social text-center mt-4 pb-4">
                @foreach($sosmed as $ikon => $url)
                    <a href="{{ $url }}" target="_blank" rel="noopener"><i class="{{ $ikon }}"></i></a>
                @endforeach
            </div>
        @endif

        @if($setting->alamat)
            <iframe class="mt-5" title="Lokasi"
                src="https://maps.google.com/maps?q={{ urlencode($setting->alamat) }}&output=embed"
                style="width:100%; height:380px; border:0; border-radius:12px;" loading="lazy"></iframe>
        @endif
    </div>
</section>
@endsection