<!doctype html>
<html lang="en">
<meta http-equiv="content-type" content="text/html;charset=utf-8" />
<head>
    <meta charset="UTF-8" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    
    
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>SGH Membership</title>
    <link rel="shortcut icon" href="assets/mobile/images/logo.png" type="image/x-icon"/>
    <link href="assets/plugins/spinner/dist/ladda-themeless.min.css?ver=1.0.0" rel="stylesheet" type="text/css" /> 
    <link href="assets/plugins/notify/pnotify.core.css?ver=1.0.0" rel="stylesheet" type="text/css">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.12/dist/sweetalert2.min.css" rel="stylesheet">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>


    <!-- DatePicker CSS -->
    <link rel="stylesheet" type="text/css" href="{{ url('assets/mobile/css/daterangepicker.css') }}"/>

     <link rel="stylesheet" href="{{ url('assets/mobile/css/swiper.min.css') }}" />
  <link href="{{ url('assets/mobile/css/style.css') }}" rel="stylesheet"></head>
  <body class="">


    @yield('content')
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <!-- ======= JavaScript Dependencies ======== -->
    <script src="{{ url('assets/mobile/js/main.js') }}"></script>
    <script src="{{ url('assets/mobile/js/plugins/swiper-bundle.min.js') }}"></script>
    <script src="{{ url('assets/mobile/js/plugins/plugin-custom.js') }}"></script>

    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    <script src="assets/plugins/spinner/dist/spin.min.js?ver=1.0.0"></script>
    <script src="assets/plugins/spinner/dist/ladda.min.js?ver=1.0.0"></script>
    <script type="text/javascript" src="assets/plugins/notify/pnotify.core.js?ver=1.0.0"></script>
    <script type="text/javascript" src="assets/plugins/notify/pnotify.buttons.js?ver=1.0.0"></script>
    <script type="text/javascript" src="assets/plugins/notify/pnotify.nonblock.js?ver=1.0.0"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.12/dist/sweetalert2.all.min.js"></script>
    
    <script src="{{ url('assets/plugins/mask/cleave.min.js?ver=1.0.1') }}"></script>

    {!! $script ?? '' !!}

  </body>
</html>
