<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#6C3DD6">
  <link rel="icon" href="data:,">
  <title>@yield('title', 'Edukids — Better Future for Your Kids')</title>
  <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
  @stack('styles')
  <script src="{{ asset('app.js') }}" defer></script>
</head>
<body>
<main class="page-frame @yield('page-class')">
  @hasSection('hero')
  <section class="hero" data-spec-id="section-01">
    <x-site-header />
    @yield('hero')
  </section>
  @else
    <x-site-header />
  @endif
  @yield('content')
  <x-site-footer />
</main>
</body>
</html>
