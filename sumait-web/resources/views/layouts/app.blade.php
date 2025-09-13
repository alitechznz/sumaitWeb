<!DOCTYPE html>
<html lang="{{ str_replace('_','-',app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', config('app.name'))</title>
  <meta name="description" content="@yield('meta_description','Official website of Abdulrahman Al‑Sumait University (SUMAIT)')">
  <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.png">

      <!-- CSS here -->
      <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.css')}}">
      <link rel="stylesheet" href="{{ asset('assets/css/meanmenu.css')}}">
      <link rel="stylesheet" href="{{ asset('assets/css/animate.css')}}">
      <link rel="stylesheet" href="{{ asset('assets/css/owl-carousel.css')}}">
      <link rel="stylesheet" href="{{ asset('assets/css/swiper-bundle.css')}}">
      <link rel="stylesheet" href="{{ asset('assets/css/backtotop.css')}}">
      <link rel="stylesheet" href="{{ asset('assets/css/magnific-popup.css')}}">
      <link rel="stylesheet" href="{{ asset('assets/css/nice-select.css')}}">
      <link rel="stylesheet" href="{{ asset('assets/css/font-awesome-pro.css')}}">
      <link rel="stylesheet" href="{{ asset('assets/css/spacing.css')}}">
      <link rel="stylesheet" href="{{ asset('assets/css/style.css')}}">
  <link rel="canonical" href="{{ url()->current() }}" />
  @stack('meta')
  @vite(['resources/css/app.css','resources/js/app.js'])
  @livewireStyles
</head>
<body class="d-flex flex-column min-vh-100">
  <a class="visually-hidden-focusable" href="#main">Skip to content</a>
  @include('partials.nav')
  <main id="main" class="flex-fill container py-4">
    {{ $slot ?? '' }}
  </main>
  @include('partials.footer')
    <!-- JS here -->
    <script src="{{ asset('assets/js/vendor/jquery.js')}}"></script>
    <script src="{{ asset('assets/js/vendor/waypoints.js')}}"></script>
    <script src="{{ asset('assets/js/bootstrap-bundle.js')}}"></script>
    <script src="{{ asset('assets/js/meanmenu.js')}}"></script>
    <script src="{{ asset('assets/js/swiper-bundle.js')}}"></script>
    <script src="{{ asset('assets/js/owl-carousel.js')}}"></script>
    <script src="{{ asset('assets/js/magnific-popup.js')}}"></script>
    <script src="{{ asset('assets/js/parallax.js')}}"></script>
    <script src="{{ asset('assets/js/backtotop.js')}}"></script>
    <script src="{{ asset('assets/js/nice-select.js')}}"></script>
    <script src="{{ asset('assets/js/counterup.js')}}"></script>
    <script src="{{ asset('assets/js/wow.js')}}"></script>
    <script src="{{ asset('assets/js/isotope-pkgd.js')}}"></script>
    <script src="{{ asset('assets/js/imagesloaded-pkgd.js')}}"></script>
    <script src="{{ asset('assets/js/ajax-form.js')}}"></script>
    <script src="{{ asset('assets/js/main.js')}}"></script>
  @livewireScripts
</body>
</html>