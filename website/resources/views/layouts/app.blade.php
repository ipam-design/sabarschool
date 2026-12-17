<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#6C3DD6">
  <link rel="icon" href="{{ asset('assets/logo-sabar-official.png') }}">
  <title>@yield('title', 'Sekolah Alam Baturraden (SABar) — Belajar Bersama Alam')</title>
  <script>
    (function () {
      var saved = localStorage.getItem('sabar-theme');
      var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
      document.documentElement.dataset.theme = saved || (prefersDark ? 'dark' : 'light');
    })();
  </script>
  <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
  <link rel="stylesheet" href="{{ asset('css/nav.css') }}">
  @stack('styles')
  <script src="{{ asset('app.js') }}" defer></script>
</head>
<body>
<a class="skip-link" href="#main-content">Lewati ke konten utama</a>
<main class="page-frame @yield('page-class')">
  <x-site-header />
  <x-site-nav-drawer />
  <div id="main-content" tabindex="-1">
    @hasSection('hero')
      <section class="hero" data-spec-id="section-01">
        @yield('hero')
      </section>
    @endif
    @yield('content')
  </div>
  <x-site-footer />
</main>
</body>
</html>
