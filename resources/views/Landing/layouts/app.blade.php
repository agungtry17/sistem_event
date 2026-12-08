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
        @include('landing.layouts.footer')
        <!-- footer-end -->



		<!-- JS here -->
        @include('landing.layouts.script')
    </body>
</html>
