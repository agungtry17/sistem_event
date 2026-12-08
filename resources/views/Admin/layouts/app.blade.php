<!DOCTYPE html>
<html lang="en">

<head>
   @include('admin.layouts.head')

</head>

<body>

    <!-- Begin page -->
    <div id="layout-wrapper">
        @include('admin.layouts.header')
        

        <!-- ========== Left Sidebar Start ========== -->
        @include('admin.layouts.sidebar')
        <!-- Left Sidebar End -->

        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
       <div class="main-content">

            @yield('content')

        </div>
        <!-- end main content-->
        </div>
        <!-- END layout-wrapper -->
        </div>
        <!-- end main content-->
        @include('admin.layouts.footer')
    </div>
    <!-- END layout-wrapper -->

    <!-- Overlay-->
    <div class="menu-overlay"></div>

    @include('admin.layouts.script')
    <!-- jQuery  -->
   

</body>

</html>