<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#5B3DF5">
  <link rel="icon" href="{{ asset('assets/logo-sabar-mark.png') }}">
  <title>@yield('title', 'Admin Panel') — SABAR</title>
  <script>
    (function () {
      var saved = localStorage.getItem('sabar-theme');
      var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
      document.documentElement.dataset.theme = saved || (prefersDark ? 'dark' : 'light');
    })();
  </script>
  <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="admin-body">
  <a class="skip-link" href="#admin-content">Lewati ke konten utama</a>
  <div class="admin-shell">
    <x-admin-header />
    <div class="admin-main">
      <x-admin-sidebar />
      <main id="admin-content" class="admin-content" tabindex="-1">
        @yield('content')
        <x-admin-footer />
      </main>
    </div>
  </div>
  @stack('scripts')
  <script>
    // Idle watch: mirrors the server-side 15-minute timeout so an unattended tab
    // returns to the login page instead of leaving admin data on screen.
    (function () {
      if ({{ config('admin.auth_bypass') ? 'true' : 'false' }}) return;
      var timeout = {{ (int) config('admin.idle_timeout', 15) * 60 * 1000 }};
      var timer;
      var loginUrl = {{ Illuminate\Support\Js::from(route('admin.login')) }};
      function reset() {
        clearTimeout(timer);
        timer = setTimeout(function () { window.location.href = loginUrl; }, timeout);
      }
      ['pointerdown', 'keydown', 'scroll', 'visibilitychange'].forEach(function (event) {
        document.addEventListener(event, reset, { passive: true });
      });
      reset();
    })();
  </script>
</body>
</html>
