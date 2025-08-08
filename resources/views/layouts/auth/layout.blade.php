<!DOCTYPE html>
<html dir="ltr">

    <head>
          <!-- Required meta tags-->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="au theme template">
    <meta name="author" content="Hau Nguyen">
    <meta name="keywords" content="au theme template">

    <!-- Title Page-->
    <title>@yield('title')</title>

    <!-- Fontfaces CSS-->
    <link href="{{url ('css/font-face.css') }}" rel="stylesheet" media="all">
    <link href="{{url ('vendor/font-awesome-4.7/css/font-awesome.min.css') }}" rel="stylesheet" media="all">
    <link href="{{url ('vendor/font-awesome-5/css/fontawesome-all.min.css') }}" rel="stylesheet" media="all">
    <link href="{{url ('vendor/mdi-font/css/material-design-iconic-font.min.css') }}" rel="stylesheet" media="all">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-toast-plugin/1.3.2/jquery.toast.min.css" integrity="sha512-wJgJNTBBkLit7ymC6vvzM1EcSWeM9mmOu+1USHaRBbHkm6W9EgM0HY27+UtUaprntaYQJF75rc8gjxllKs5OIQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Bootstrap CSS-->
    <link href="{{url ('vendor/bootstrap-4.1/bootstrap.min.css') }}" rel="stylesheet" media="all">

    <!-- Vendor CSS-->
    <link href="{{url ('vendor/animsition/animsition.min.css') }}" rel="stylesheet" media="all">
    <link href="{{url ('vendor/bootstrap-progressbar/bootstrap-progressbar-3.3.4.min.css') }}" rel="stylesheet" media="all">
    <link href="{{url ('vendor/wow/animate.css') }}" rel="stylesheet" media="all">
    <link href="{{url ('vendor/css-hamburgers/hamburgers.min.css') }}" rel="stylesheet" media="all">
    <link href="{{url ('vendor/slick/slick.css') }}" rel="stylesheet" media="all">
    <link href="{{url ('vendor/select2/select2.min.css') }}" rel="stylesheet" media="all">
    <link href="{{url ('vendor/perfect-scrollbar/perfect-scrollbar.css') }}" rel="stylesheet" media="all">

    <!-- Main CSS-->
    <link href="{{url ('css/theme.css') }}" rel="stylesheet" media="all">
    </head>

    <body>

        <div class="container-fluid">
        @yield('content')
        </div>

        <!-- Jquery JS-->
        <script src="{{ asset('vendor/jquery-3.2.1.min.js') }}"></script>
        <!-- Bootstrap JS-->
        <script src="{{ asset('vendor/bootstrap-4.1/popper.min.js') }}"></script>
        <script src="{{ asset('vendor/bootstrap-4.1/bootstrap.min.js')}}"></script>
        <!-- Vendor JS       -->
        <script src="{{ asset('vendor/slick/slick.min.js')}}">
        </script>
        <script src="{{ asset('vendor/wow/wow.min.js')}}"></script>
        <script src="{{ asset('vendor/animsition/animsition.min.js')}}"></script>
        <script src="{{ asset('vendor/bootstrap-progressbar/bootstrap-progressbar.min.js')}}">
        </script>
        <script src="{{ asset('vendor/counter-up/jquery.waypoints.min.js')}}"></script>
        <script src="{{ asset('vendor/counter-up/jquery.counterup.min.js')}}"></script>
        <script src="{{ asset('vendor/circle-progress/circle-progress.min.js')}}"></script>
        <script src="{{ asset('vendor/perfect-scrollbar/perfect-scrollbar.js')}}"></script>
        <script src="{{ asset('vendor/chartjs/Chart.bundle.min.js')}}"></script>
        <script src="{{ asset('vendor/select2/select2.min.js')}}"></script>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-toast-plugin/1.3.2/jquery.toast.min.js" integrity="sha512-zlWWyZq71UMApAjih4WkaRpikgY9Bz1oXIW5G0fED4vk14JjGlQ1UmkGM392jEULP8jbNMiwLWdM8Z87Hu88Fw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <!-- Main JS-->
        <script src="{{ asset('js/main.js') }}"></script>
        @stack('scripts')

    </body>


</html>
