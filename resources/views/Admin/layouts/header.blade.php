<header id="page-topbar">
    <div class="navbar-header">
        <!-- LOGO -->
        <div class="navbar-brand-box d-flex align-items-left">
            <a href="{{ route('admin-dashboard') }}" class="logo">
                <i class="mdi mdi-run"></i>
                <span>LariYuk</span>
            </a>

            <button type="button" class="btn btn-sm mr-2 d-lg-none px-3 font-size-16 header-item waves-effect waves-light" id="vertical-menu-btn">
                <i class="fa fa-fw fa-bars"></i>
            </button>
        </div>

        <div class="d-flex align-items-center">
            <div class="dropdown d-inline-block ml-2">
                @php
                    $namaUser = auth()->user()->name ?? 'Admin';
                @endphp

                <button type="button" class="btn header-item waves-effect waves-light" id="page-header-user-dropdown"
                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-success text-white font-weight-bold"
                        style="width:34px;height:34px;">
                        {{ mb_strtoupper(mb_substr($namaUser, 0, 1)) }}
                    </span>
                    <span class="d-none d-sm-inline-block ml-1">{{ $namaUser }}</span>
                    <i class="mdi mdi-chevron-down d-none d-sm-inline-block"></i>
                </button>

                <div class="dropdown-menu dropdown-menu-right">
                    <div class="dropdown-item-text">
                        <b>{{ $namaUser }}</b>
                        <small class="d-block text-muted">{{ auth()->user()->email ?? '' }}</small>
                    </div>
                    <div class="dropdown-divider"></div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item">
                            <i class="mdi mdi-logout mr-1"></i> Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>