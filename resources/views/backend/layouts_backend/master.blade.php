<!doctype html>
<html lang="en">


<head>

<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-223606149-1"></script>

<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-223606149-1');

</script>


        <meta charset="utf-8" />
        <title>@yield('title') </title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="Quality at its best" name="description" />
        <meta content="WANDIE CMS" name="author" />
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <!-- App favicon -->
        @include('partials.favicon')

        <!-- plugin css -->
        <link href="{{ asset('assets/backend_assets/assets/libs/admin-resources/jquery.vectormap/jquery-jvectormap-1.2.2.css') }}" rel="stylesheet" type="text/css" />

        <!-- preloader css -->
        <!-- <link rel="stylesheet" href="{{ asset('assets/backend_assets/assets/css/preloader.min.css') }}" type="text/css" /> -->

        <!-- Bootstrap Css -->
        <link href="{{ asset('assets/backend_assets/assets/css/bootstrap.min.css') }}" id="bootstrap-style" rel="stylesheet" type="text/css" />
        <!-- Icons Css -->
        <link href="{{ asset('assets/backend_assets/assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
        <!-- App Css-->
        <link href="{{ asset('assets/backend_assets/assets/css/app.min.css') }}" id="app-style" rel="stylesheet" type="text/css" />



    </head>


    @yield('extra_styles')
    <body>

    <!-- <body data-layout="horizontal"> -->

        <!-- Begin page -->
        <div id="layout-wrapper">


            <!-- Header top bar -->
            @include('backend.includes_backend.header_top_bar')

            <!-- ========== Left Sidebar Start ========== -->
            @include('backend.includes_backend.admin_sidebar')
            <!-- Left Sidebar End -->




            <!-- ============================================================== -->
            <!-- Start right Content here  -->
            <!-- ============================================================== -->
            <div class="main-content">

                <!-- Page content -->
                @yield('content')

                <!-- End Page-content -->


                @include('backend.includes_backend.footer')
            </div>
            <!-- end main content-->

        </div>
        <!-- END layout-wrapper -->


        <!-- Right Sidebar -->
       @include('backend.includes_backend.admin_rightbar')
        <!-- /Right-bar -->

        <!-- Right bar overlay-->
        <div class="rightbar-overlay"></div>

        <!-- JAVASCRIPT -->
        <script src="{{ asset('assets/backend_assets/assets/libs/jquery/jquery.min.js') }}"></script>
        <script src="{{ asset('assets/backend_assets/assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
        <script src="{{ asset('assets/backend_assets/assets/libs/metismenu/metisMenu.min.js') }}"></script>
        <script src="{{ asset('assets/backend_assets/assets/libs/simplebar/simplebar.min.js') }}"></script>
        <script src="{{ asset('assets/backend_assets/assets/libs/node-waves/waves.min.js') }}"></script>
        <script src="{{ asset('assets/backend_assets/assets/libs/feather-icons/feather.min.js') }}"></script>
        <!-- pace js -->
        <script src="{{ asset('assets/backend_assets/assets/libs/pace-js/pace.min.js') }}"></script>

        <!-- apexcharts -->
        {{-- <script src="{{ asset('assets/backend_assets/assets/libs/apexcharts/apexcharts.min.js') }}"></script> --}}

        <!-- Plugins js-->
        <script src="{{ asset('assets/backend_assets/assets/libs/admin-resources/jquery.vectormap/jquery-jvectormap-1.2.2.min.js') }}"></script>
        <script src="{{ asset('assets/backend_assets/assets/libs/admin-resources/jquery.vectormap/maps/jquery-jvectormap-world-mill-en.js') }}"></script>
        <!-- dashboard init -->
        <script src="{{ asset('assets/backend_assets/assets/js/pages/dashboard.init.js') }}"></script>




        <!-- pace js -->
        <script src="{{ asset('assets/backend_assets/assets/libs/pace-js/pace.min.js') }}"></script>

        <!-- ckeditor -->
        <!-- <script src="assets/backend_assets/assets/libs/ckeditor/ckeditor5-build-classic/build/ckeditor.js"></script> -->

        <!-- init js -->
        <script src="{{ asset('assets/backend_assets/assets/js/pages/form-editor.init.js') }}"></script>

        <!-- Chart JS -->
        <script src="{{ asset('assets/backend_assets/assets/libs/chart.js/Chart.bundle.min.js') }}"></script>
        <!-- chartjs init -->
        <script src="{{ asset('assets/backend_assets/assets/js/pages/chartjs.init.js') }}"></script>

         <!-- echarts js -->
         <script src="{{ asset('assets/backend_assets/assets/libs/echarts/echarts.min.js') }}"></script>
         <!-- echarts init -->
         <script src="{{ asset('assets/backend_assets/assets/js/pages/echarts.init.js') }}"></script>

          <!-- apexcharts js -->
        <script src="{{ asset('assets/backend_assets/assets/libs/apexcharts/apexcharts.min.js') }}"></script>

        <!-- apexcharts init -->
        <script src="{{ asset('assets/backend_assets/assets/js/pages/apexcharts.init.js') }}"></script>

        <script src="{{ asset('assets/backend_assets/assets/js/app.js') }}"></script>

        {{-- data tables --}}
          <!-- Required datatable js -->
          <script src="{{ asset('assets/backend_assets/assets/libs/datatables.net/js/jquery.dataTables.min.js') }}"></script>
          <script src="{{ asset('assets/backend_assets/assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
          {{-- <!-- Buttons examples --> --}}
          <script src="{{ asset('assets/backend_assets/assets/libs/datatables.net-buttons/js/dataTables.buttons.min.js') }}"></script>
          <script src="{{ asset('assets/backend_assets/assets/libs/datatables.net-buttons-bs4/js/buttons.bootstrap4.min.js') }}"></script>
          <script src="{{ asset('assets/backend_assets/assets/libs/jszip/jszip.min.js') }}"></script>
          <script src="{{ asset('assets/backend_assets/assets/libs/pdfmake/build/pdfmake.min.js') }}"></script>
          <script src="{{ asset('assets/backend_assets/assets/libs/pdfmake/build/vfs_fonts.js') }}"></script>
          <script src="{{ asset('assets/backend_assets/assets/libs/datatables.net-buttons/js/buttons.html5.min.js') }}"></script>
          <script src="{{ asset('assets/backend_assets/assets/libs/datatables.net-buttons/js/buttons.print.min.js') }}"></script>
          <script src="{{ asset('assets/backend_assets/assets/libs/datatables.net-buttons/js/buttons.colVis.min.js') }}"></script>

        <!-- Datatable init js -->
        <script src="{{ asset('assets/backend_assets/assets/js/pages/datatables.init.js') }}"></script>
         <!-- Responsive examples -->
         <script src="{{ asset('assets/backend_assets/assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
         <script src="{{ asset('assets/backend_assets/assets/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>








    @include('partials.remove_service_worker')

    {{-- extra scripts --}}
    @yield('extra_scripts')
    {{-- @include('partials.mobile_bottom_nav') --}}
    @include('partials.page_loader')

    </body>


</html>
