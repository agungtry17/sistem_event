<header id="home" class="header-area">
    <div id="header-sticky" class="menu-area">
        <div class="container">
            <div class="second-menu">
                <div class="row align-items-center">
                    <div class="col-xl-2 col-lg-3">
                        <div class="logo">
                            <a href="{{ url('/') }}"><img src="{{ asset('landing/img/logo/logo.png') }}" alt="logo"></a>
                        </div>
                    </div>
                    <div class="col-xl-7 col-lg-9">
                        <div class="responsive"><i class="icon dripicons-align-right"></i></div>
                        <div class="main-menu text-right text-xl-center">
                            <nav id="mobile-menu">
                                <ul>
                                    <li class="{{ request()->is('/') ? 'active' : '' }}">
                                        <a href="{{ url('/') }}">Beranda</a>
                                    </li>
                                    <li class="{{ request()->is('event*') ? 'active' : '' }}">
                                        <a href="{{ route('Event') }}">Event</a>
                                    </li>
                                    <li class="{{ request()->is('rute-rundown*') ? 'active' : '' }}">
                                        <a href="{{ url('/rute-rundown') }}">Rute & Rundown</a>
                                    </li>
                                    <li class="{{ request()->is('hasil*') ? 'active' : '' }}">
                                        <a href="{{ url('/hasil') }}">Hasil</a>
                                    </li>
                                    <li class="{{ request()->is('berita*') ? 'active' : '' }}">
                                        <a href="{{ url('/berita') }}">Berita</a>
                                    </li>
                                    <li><a href="{{ url('/') }}#kontak">Kontak</a></li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                    <div class="col-xl-3 text-right d-none d-xl-block">
                        <div class="header-btn second-header-btn">
                            <a href="{{ url('/event') }}" class="btn"><i class="far fa-ticket-alt"></i> Daftar Sekarang</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>