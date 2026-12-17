@extends('layouts.admin-auth')

@section('title', 'Lupa Password')

@section('content')
  <div class="admin-login-brand">
    <img src="{{ asset('assets/sabar-logo.jpg') }}" alt="" width="78" height="78">
    <div><strong>SABAR SCHOOL<br>ADMIN PANEL</strong><span>Reset kredensial administrator</span></div>
  </div>

  <section class="admin-login-card" aria-labelledby="forgot-title">
    <header>
      <h1 id="forgot-title">Lupa Password</h1>
      <p>Masukkan email admin untuk menerima password baru</p>
    </header>

    @if (session('status'))
      <div class="admin-alert admin-alert--success" role="status">
        <span aria-hidden="true">✓</span>
        <p>{{ session('status') }}</p>
      </div>
    @endif

    @error('email')
      <div class="admin-alert admin-alert--error" role="alert">
        <span aria-hidden="true">!</span>
        <p>{{ $message }}</p>
      </div>
    @enderror

    <form action="{{ route('admin.password.reset') }}" method="POST" novalidate>
      @csrf

      <label for="reset-email">Email Admin</label>
      <div class="admin-input-wrap">
        <span aria-hidden="true">✉</span>
        <input id="reset-email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required>
      </div>
      <small>Link reset satu kali dikirim hanya ke email admin yang terdaftar.</small>

      <button class="admin-login-button" type="submit">Kirim Link Reset Password</button>
    </form>

    <footer>
      <a href="{{ route('admin.login') }}">← Kembali ke halaman login</a>
      <small>© {{ date('Y') }} TOPKIDS Islamic School • Admin Authentication System</small>
    </footer>
  </section>
@endsection
