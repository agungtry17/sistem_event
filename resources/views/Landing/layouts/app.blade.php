<!doctype html>
<html class="no-js" lang="zxx">
    <head>
      @include('landing.layouts.head')
    </head>
    <body>
        <!-- header -->
        @include('landing.layouts.header')
        <!-- header-end -->
        <!-- main-area -->
        @yield('content')
        <!-- main-area-end -->
        <!-- footer -->
        @if (! request()->routeIs('daftar.create', 'daftar.status', 'kontak'))
            @include('landing.layouts.footer')
        @endif
        <!-- footer-end -->



		<!-- JS here -->
        @include('landing.layouts.script')
    </body>
</html>
