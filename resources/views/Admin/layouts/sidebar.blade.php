        <div class="vertical-menu">

            <div data-simplebar class="h-100">

                <!--- Sidemenu -->
                <div id="sidebar-menu">
                    <!-- Left Menu Start -->
                    <ul class="metismenu list-unstyled" id="side-menu">
                        <li class="menu-title">Menu</li>

                        <li class="{{ request()->routeIs('admin-dashboard') ? 'mm-active' : '' }}">
                            <a href="{{ route('admin-dashboard') }}" class="waves-effect {{ request()->routeIs('admin-dashboard') ? 'active' : '' }}">
                                <i class="feather-airplay"></i><span>Dashboard</span>
                            </a>
                        </li>
                        

                        <li class="{{ request()->routeIs('admin-events.*') ? 'mm-active' : '' }}">
                            <a href="javascript: void(0);" class="has-arrow waves-effect">
                                <i class="feather-briefcase"></i><span>Event</span>
                            </a>
                            <ul class="sub-menu" aria-expanded="{{ request()->routeIs('admin-events.*') ? 'true' : 'false' }}">
                                <li>
                                    <a href="{{ route('admin-events.index') }}"class="{{ request()->routeIs('admin-events.index', 'admin-events.show', 'admin-events.edit') ? 'active' : '' }}">Data Event</a>
                                </li>
                               
                                <li>
                                    <li><a href="{{ route('admin-kategori.index') }}" class="{{ request()->routeIs('admin-kategori.*') ? 'active' : '' }}">Kategori Lomba</a></li>
                                </li>
                            </ul>
                        </li>

                        <li>
                            <a href="javascript: void(0);" class="has-arrow waves-effect"><i class="feather-list"></i><span>Pendaftaran</span></a>
                            <ul class="sub-menu" aria-expanded="false">
                                 <li>
                                    <a href="{{ route('admin-peserta.index') }}" class="{{ request()->routeIs('admin-peserta.*') ? 'active' : '' }}">Data Peserta</a>
                                </li>
                                <li>
                                    <a href="{{ route('admin-pembayaran.index') }}" class="{{ request()->routeIs('admin-pembayaran.*') ? 'active' : '' }}">Verifikasi Pembayaran</a>
                                </li>
                                <li><a href="{{ route('admin-nomordada.index') }}" class="{{ request()->routeIs('admin-nomordada.*') ? 'active' : '' }}">Nomor Dada</a></li>
                            </ul>
                        </li>

                        <li>
                            <a href="javascript: void(0);" class="has-arrow waves-effect"><i class="feather-bar-chart-2"></i><span>Hasil Lomba</span></a>
                            <ul class="sub-menu" aria-expanded="false">
                                 <li><a href="{{ route('admin-hasil.index') }}" class="{{ request()->routeIs('admin-hasil.*') ? 'active' : '' }}">Input Hasil</a></li>
                                <li><a href="#">Peringkat Keseluruhan</a></li>
                                <li><a href="#">Peringkat per Kategori</a></li>
                            </ul>
                        </li>

                        <li>
                            <a href="javascript: void(0);" class="has-arrow waves-effect"><i class="feather-book"></i><span>Race Pack</span></a>
                            <ul class="sub-menu" aria-expanded="false">
                                <li><a href="#">Pengambilan</a></li>
                                <li><a href="#">Check-in (QR)</a></li>
                                <li><a href="#">Ukuran Jersey</a></li>
                            </ul>
                        </li>

                        <li>
                            <a href="javascript: void(0);" class="has-arrow waves-effect"><i class="feather-box"></i><span>Konten</span></a>
                            <ul class="sub-menu" aria-expanded="false">
                                <li><a href="#">Sponsor</a></li>
                                <li><a href="#">Berita</a></li>
                                <li><a href="#">Pacer / Ambassador</a></li>
                            </ul>
                        </li>

                        <li class="menu-title">More</li>

                        <li>
                            <a href="javascript: void(0);" class="has-arrow waves-effect"><i class="feather-copy"></i><span>Laporan</span></a>
                            <ul class="sub-menu" aria-expanded="false">
                                <li><a href="#">Rekap Pendaftar</a></li>
                                <li><a href="#">Rekap Pendapatan</a></li>
                                <li><a href="#">Export Data</a></li>
                            </ul>
                        </li>

                        <li><a href="calendar.html" class=" waves-effect"><i class="feather-calendar"></i><span>Rundown</span></a></li>

                        <li>
                            <a href="javascript: void(0);" class="has-arrow waves-effect"><i class="feather-map"></i><span>Rute & Lokasi</span></a>
                            <ul class="sub-menu" aria-expanded="false">
                                <li><a href="#">Rute Lomba</a></li>
                                <li><a href="#">Start / Finish</a></li>
                                <li><a href="#">Water Station</a></li>
                            </ul>
                        </li>

                        <li>
                            <a href="javascript: void(0);" class="has-arrow waves-effect"><i class="mdi mdi-share-variant"></i><span>Pengaturan</span></a>
                            <ul class="sub-menu" aria-expanded="true">
                                <li><a href="#">Info Umum</a></li>
                                <li><a href="javascript: void(0);" class="has-arrow">Pengguna</a>
                                    <ul class="sub-menu" aria-expanded="false">
                                        <li><a href="#">Admin</a></li>
                                        <li><a href="#">Petugas Lapangan</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </li>

                    </ul>

                    <div class="help-box">
                        <h5 class="text-muted font-size-15 mb-3">For Help & Support</h5>
                        <p class="font-size-13"><span class="font-weight-bold">Email:</span> <br> info@domain.com</p>
                        <p class="mb-0 font-size-13"><span class="font-weight-bold">Call:</span> <br> (+123) 123 456 789</p>
                    </div>
                </div>
                <!-- Sidebar -->
            </div>
        </div>