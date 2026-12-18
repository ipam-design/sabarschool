@extends('layouts.admin-auth')

@section('title', 'Reset Password')

@section('content')
  <div class="admin-login-brand">
    <img src="{{ asset('assets/logo-sabar-mark.png') }}" alt="" width="78" height="78">
    <div><strong>SABAR SCHOOL<br>ADMIN PANEL</strong><span>Reset password administrator</span></div>
  </div>

  <section class="admin-login-card" aria-labelledby="reset-title">
    <header>
      <h1 id="reset-title">Reset Password</h1>
      <p>Buat password baru untuk akun admin Anda</p>
    </header>

    @if ($errors->any())
      <div class="admin-alert admin-alert--error" role="alert"><span>!</span><p>{{ $errors->first() }}</p></div>
    @endif

    <form action="{{ route('admin.password.reset.update') }}" method="POST">
      @csrf
      <input type="hidden" name="token" value="{{ $token }}">
      <label for="reset-email">Email Admin</label>
      <div class="admin-input-wrap"><span aria-hidden="true">✉</span><input id="reset-email" name="email" type="email" value="{{ old('email', $email) }}" required></div>
      <label for="reset-password">Password Baru</label>
      <div class="admin-input-wrap"><input id="reset-password" name="password" type="password" minlength="12" required></div>
      <label for="reset-password-confirmation">Konfirmasi Password Baru</label>
      <div class="admin-input-wrap"><input id="reset-password-confirmation" name="password_confirmation" type="password" minlength="12" required></div>
      <button class="admin-login-button" type="submit">Reset Password</button>
    </form>

    <footer><a href="{{ route('admin.login') }}">← Kembali ke halaman login</a></footer>
  </section>
@endsection
