<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#5B3DF5">
  <link rel="icon" href="{{ asset('assets/logo-sabar-mark.png') }}">
  <title>@yield('title', 'Masuk Admin Panel') — SABAR</title>
  <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
  <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="admin-body admin-auth-body">
  <main class="admin-login-page">
    @yield('content')
  </main>
  @stack('scripts')
</body>
</html>
