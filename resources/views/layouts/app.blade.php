<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="UTF-8">
    <title>@yield('title', 'CATALOG')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Подключение CSS -->

    <!-- ::::::::::::::Favicon icon::::::::::::::-->
    <link rel="icon" href="{{ asset('favicon.png') }}" type="image/png">
    <!-- Main CSS -->
    <link rel="stylesheet" href="/css/modalForm.css">

    <!-- Include All CSS -->
    <link rel="stylesheet" href="/assets/css/bootstrap.min.css"/>
    <link rel="stylesheet" href="/assets/css/themewar-icons.css"/>
    <link rel="stylesheet" href="/assets/css/flaticon.css"/>
    <link rel="stylesheet" href="/assets/css/animate.css"/>
    <link rel="stylesheet" href="/assets/css/owl.carousel.min.css">
    <link rel="stylesheet" href="/assets/css/owl.theme.default.min.css">
    <link rel="stylesheet" href="/assets/css/settings.css">
    <link rel="stylesheet" href="/assets/css/lightcase.css">
    <link rel="stylesheet" href="/assets/css/preset.css"/>
    <link rel="stylesheet" href="/assets/css/ignore_in_wp.css"/>
    <link rel="stylesheet" href="/assets/css/theme.css"/>
    <link rel="stylesheet" href="/assets/css/responsive.css"/>
    <!-- End Include All CSS -->



</head>
<body>
<!-- Preloader Start -->
<div class="preloader" id="preloader">
    <div class="la-ball-scale-multiple la-2x">
        <div></div>
        <div></div>
        <div></div>
    </div>
</div>
<!-- Preloader End -->



<!-- Основной контент -->

    @yield('content')

<!-- Include All JS -->
<script src="/assets/js/jquery.js"></script>
<script src="/assets/js/bootstrap.min.js"></script>
<script src="/assets/js/modernizr.custom.js"></script>
<script src="/assets/js/jquery.appear.js"></script>
<script src="/assets/js/jquery-ui.js"></script>
<script src="/assets/js/owl.carousel.min.js"></script>
<script src="/assets/js/jquery.shuffle.min.js"></script>
<script src="/assets/js/lightcase.js"></script>
<script src="/assets/js/jquery.easing.1.3.js"></script>
<script src="/assets/js/jquery.plugin.min.js"></script>
<script src="/assets/js/jquery.countdown.min.js"></script>
<script src="/assets/js/tweenmax.min.js"></script>

<script src="/assets/js/jquery.themepunch.tools.min.js"></script>
<script src="/assets/js/jquery.themepunch.revolution.min.js"></script>

<!-- Rev slider Add on Start -->
<script src="/assets/js/extensions/revolution.extension.actions.min.js"></script>
<script src="/assets/js/extensions/revolution.extension.carousel.min.js"></script>
<script src="/assets/js/extensions/revolution.extension.kenburn.min.js"></script>
<script src="/assets/js/extensions/revolution.extension.layeranimation.min.js"></script>
<script src="/assets/js/extensions/revolution.extension.migration.min.js"></script>
<script src="/assets/js/extensions/revolution.extension.navigation.min.js"></script>
<script src="/assets/js/extensions/revolution.extension.parallax.min.js"></script>
<script src="/assets/js/extensions/revolution.extension.slideanims.min.js"></script>
<script src="/assets/js/extensions/revolution.extension.video.min.js"></script>
<!-- Rev slider Add on End -->

<script src="/assets/js/theme.js"></script>
<script src="/assets/js/theme.js"></script>

<script src="/js/modalForm.js"></script>
</body>
</html>
