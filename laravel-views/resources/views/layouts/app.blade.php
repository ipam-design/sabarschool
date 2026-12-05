<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#6C3DD6">
  <link rel="icon" href="data:,">
  <title>Edukids — Better Future for Your Kids</title>
  <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
  <script src="{{ asset('app.js') }}" defer></script>
</head>
<body>
<main class="page-frame">
  <section class="hero" data-spec-id="section-01">
    <x-site-header />
    @yield('hero')
  </section>
  @yield('content')
  <x-site-footer />
</main>
</body>
</html>
