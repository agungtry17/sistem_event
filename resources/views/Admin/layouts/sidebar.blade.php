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
                                <li><a href="{{ route('admin-peringkat.index') }}" class="{{ request()->routeIs('admin-peringkat.*') ? 'active' : '' }}">Peringkat Keseluruhan</a></li>
                                <li><a href="{{ route('admin-peringkat-kategori.index') }}" class="{{ request()->routeIs('admin-peringkat-kategori.*') ? 'active' : '' }}">Peringkat per Kategori</a></li>
                            </ul>
                        </li>

                        <li>
                            <a href="javascript: void(0);" class="has-arrow waves-effect"><i class="feather-book"></i><span>Race Pack</span></a>
                            <ul class="sub-menu" aria-expanded="false">
                                <li><a href="{{ route('admin-racepack.index') }}" class="{{ request()->routeIs('admin-racepack.*') ? 'active' : '' }}">Pengambilan Race Pack</a></li>
                                <li><a href="{{ route('admin-checkin.index') }}" class="{{ request()->routeIs('admin-checkin.*') ? 'active' : '' }}">Check-in</a></li>
                                <li><a href="{{ route('admin-jersey.index') }}" class="{{ request()->routeIs('admin-jersey.*') ? 'active' : '' }}">Jersey</a></li>
                            </ul>
                        </li>

                        <li>
                            <a href="javascript: void(0);" class="has-arrow waves-effect"><i class="feather-box"></i><span>Konten</span></a>
                            <ul class="sub-menu" aria-expanded="false">
                                <li><a href="{{ route('admin-sponsor.index') }}" class="{{ request()->routeIs('admin-sponsor.*') ? 'active' : '' }}">Sponsor</a></li>
                                <li><a href="{{ route('admin-berita.index') }}" class="{{ request()->routeIs('admin-berita.*') ? 'active' : '' }}">Berita</a></li>
                                <li><a href="{{ route('admin-ambassador.index') }}" class="{{ request()->routeIs('admin-ambassador.*') ? 'active' : '' }}">Ambassador</a></li>
                            </ul>
                        </li>

                        <li class="menu-title">More</li>

                        <li>
                            <a href="javascript: void(0);" class="has-arrow waves-effect"><i class="feather-copy"></i><span>Laporan</span></a>
                            <ul class="sub-menu" aria-expanded="false">
                                <li><a href="{{ route('admin-rekap-pendaftar.index') }}" class="{{ request()->routeIs('admin-rekap-pendaftar.*') ? 'active' : '' }}">Rekap Pendaftar</a></li>
                                <li><a href="{{ route('admin-rekap-pendapatan.index') }}" class="{{ request()->routeIs('admin-rekap-pendapatan.*') ? 'active' : '' }}">Rekap Pendapatan</a></li>
                                <li><a href="{{ route('admin-export.index') }}" class="{{ request()->routeIs('admin-export.*') ? 'active' : '' }}">Export Data</a></li>
                            </ul>
                        </li>

                        <li><a href="{{ route('admin-rundown.index') }}" class="waves-effect {{ request()->routeIs('admin-rundown.*') ? 'active' : '' }}"></i><span>Rundown</span></a></li>

                        <li>
                            <a href="javascript: void(0);" class="has-arrow waves-effect"><i class="feather-map"></i><span>Rute & Lokasi</span></a>
                            <ul class="sub-menu" aria-expanded="false">
                                <li><a href="{{ route('admin-rute.index') }}" class="{{ request()->routeIs('admin-rute.*') ? 'active' : '' }}">Rute Lomba</a></li>
                                <li><a href="{{ route('admin-startfinish.index') }}" class="{{ request()->routeIs('admin-startfinish') ? 'active' : '' }}">Start / Finish</a></li>
                                <li><a href="{{ route('admin-waterstation.index') }}" class="{{ request()->routeIs('admin-waterstation.*') ? 'active' : '' }}">Water Station</a></li>
                            </ul>
                        </li>

                        <li>
                            <a href="javascript: void(0);" class="has-arrow waves-effect"><i class="mdi mdi-share-variant"></i><span>Pengaturan</span></a>
                            <ul class="sub-menu" aria-expanded="true">
                                <li><a href="{{ route('admin-pengaturan.index') }}" class="{{ request()->routeIs('admin-pengaturan.*') ? 'active' : '' }}">Info Umum</a></li>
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
                        <p class="font-size-13"><span class="font-weight-bold">Email:</span> <br> funrun@gmail.com</p>
                        <p class="mb-0 font-size-13"><span class="font-weight-bold">Call:</span> <br> 081234567890</p>
                    </div>
                </div>
                <!-- Sidebar -->
            </div>
        </div>