<header id="home" class="header-area">
    <div id="header-sticky" class="menu-area">
        <div class="container">
            <div class="second-menu">
                <div class="row align-items-center">
                    <div class="col-xl-2 col-lg-3">
                        <div class="logo">
                            <a href="{{ url('/') }}" style="display:inline-flex; align-items:center; gap:8px; color:#fff; font-size:28px; font-weight:800; white-space:nowrap;">
                                <i class="mdi mdi-run" style="font-size:38px; line-height:1;"></i>
                                <span>LARI<span style="color:#ff007a;">YUK</span></span>
                            </a>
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
                                    <li class="{{ request()->is('berita*') ? 'active' : '' }}">
                                        <a href="{{ url('/berita') }}">Berita</a>
                                    </li>
                                    <li><a href="{{ url('/kontak') }}">Kontak</a></li>
                                </ul>
                            </nav>
                        </div>
                    </div>

                    <div class="col-xl-3 text-right d-none d-xl-block">
                        <div class="header-btn second-header-btn">
                            <a href="{{ url('/event') }}" class="btn"><i class="fas fa-ticket"></i> Daftar Sekarang</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>