@extends('landing.layouts.app')

@section('title', 'Kontak')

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
                            <h2>Kontak</h2>
                        </div>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ url('/') }}">Beranda</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Kontak</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- breadcrumb-area-end -->

    <!-- Contact Form Container -->
    <section class="contact-area pt-70 pb-70">
        <div class="container">
            <div class="contact-container">
                <form action="#" method="post" id="contact-form" class="contact-form">
                    @csrf
                    
                    <div class="row w-100 m-0">
                        <div class="col-md-6 pl-0 ps-0 mb-3">
                            <label for="name">Name</label>
                            <input type="text" id="name" name="name" placeholder="Your Name" required>
                        </div>
                        <div class="col-md-6 pr-0 pe-0 mb-3">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" placeholder="Email Address" required>
                        </div>
                    </div>

                    <div class="w-100 mb-3 position-relative">
                        <label for="object">Object</label>
                        <input type="text" id="object" name="object" placeholder="Object" required>
                    </div>

                    <div class="w-100 mb-3 position-relative">
                        <label for="message">Message</label>
                        <textarea name="message" id="message" placeholder="Message" required></textarea>
                    </div>

                    <div class="btn-wrap mt-2 message-group">
                        <button type="submit" class="btn">Send Message</button>
                    </div>
                </form>

                <div class="img-contact">
                    <img src="{{ asset('Landing/img/run_run.jpg') }}" alt="run-run">
                </div>
            </div>
        </div>
    </section>
</main>
@endsection
