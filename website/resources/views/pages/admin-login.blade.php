@extends('layouts.admin-auth')

@section('title', 'Login')

@section('content')
  <div class="admin-login-brand">
    <img src="{{ asset('assets/logo-sabar-mark.png') }}" alt="" width="78" height="78">
    <div><strong>SABAR SCHOOL<br>ADMIN PANEL</strong><span>Masuk ke Panel Administrasi</span></div>
  </div>

  <section class="admin-login-card" aria-labelledby="login-title">
    <header>
      <h1 id="login-title">Masuk Admin Panel</h1>
      <p>Silakan masukkan kredensial dan token keamanan Anda</p>
    </header>

    {{-- Error banner (step 8): always rendered above the form. --}}
    @if ($errors->has('login'))
      <div class="admin-alert admin-alert--error" role="alert">
        <span aria-hidden="true">!</span>
        <p>{{ $errors->first('login') }}</p>
      </div>
    @endif

    @if (! empty($mailFailed))
      <div class="admin-alert admin-alert--error" role="alert">
        <span aria-hidden="true">!</span>
        <p>Gagal mengirim token ke email admin. Periksa konfigurasi SMTP server.</p>
      </div>
    @endif

    @if (session('status'))
      <div class="admin-alert admin-alert--success" role="status">
        <span aria-hidden="true">✓</span>
        <p>{{ session('status') }}</p>
      </div>
    @endif

    {{-- UI-only countdown. It never locks the form: a stale timer can never block a valid login. --}}
    @if ($otpExpiresIn > 0)
      <p class="admin-otp-widget" hidden data-otp-widget data-otp-seconds="{{ $otpExpiresIn }}">
        <span aria-hidden="true">◷</span>
        <span>Token berlaku <strong data-otp-countdown>00:00</strong></span>
      </p>
    @endif

    <form action="{{ route('admin.login.attempt') }}" method="POST" novalidate>
      @csrf

      <label for="admin-email">Email Admin</label>
      <div class="admin-input-wrap">
        <span aria-hidden="true">✉</span>
        <input id="admin-email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required>
      </div>
      <small>Masukkan email admin...</small>
      @error('email')<small class="admin-field-error">{{ $message }}</small>@enderror

      <label for="admin-password">Password</label>
      <div class="admin-input-wrap">
        <span aria-hidden="true">♙</span>
        <input id="admin-password" name="password" type="password" value="" autocomplete="current-password" required>
        <button type="button" class="password-toggle" aria-label="Tampilkan password" data-password-toggle>◉</button>
      </div>
      <a class="forgot-password" href="{{ route('admin.password.request') }}">Lupa password?</a>
      @error('password')<small class="admin-field-error">{{ $message }}</small>@enderror

      <label for="admin-otp">Token Keamanan (OTP)</label>
      <p class="admin-field-help">Token 6-digit telah dikirim ke email admin</p>
      <div class="otp-row">
        <div class="admin-input-wrap otp-input">
          <input id="admin-otp" name="otp" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]*" maxlength="6" placeholder="1  2  3  4  5  6" aria-label="Token OTP" required>
        </div>
        <button class="otp-timer" type="submit" form="otp-resend-form" @if ($otpExpiresIn > 0) disabled @endif data-otp-resend>
          ◷ <span>Kirim ulang token<small>Token kedaluwarsa dalam <span data-otp-countdown>00:00</span></small></span>
        </button>
      </div>
      <p class="resend-note">@if ($otpExpiresIn > 0) Kirim ulang token (disabled / timer running) @else Token kedaluwarsa, minta token baru @endif</p>
      @error('otp')<small class="admin-field-error">{{ $message }}</small>@enderror

      <button class="admin-login-button" type="submit">Masuk ke Admin Panel</button>
    </form>

    <form id="otp-resend-form" action="{{ route('admin.login.otp') }}" method="POST" hidden>
      @csrf
    </form>

    <footer>
      <a href="{{ route('home') }}">← Kembali ke Halaman Utama Sekolah</a>
      <small>© {{ date('Y') }} SABAR well-being • Admin Authentication System</small>
    </footer>
  </section>
@endsection

@push('scripts')
<script>
document.querySelector('[data-password-toggle]')?.addEventListener('click', function () {
  const input = document.querySelector('#admin-password');
  input.type = input.type === 'password' ? 'text' : 'password';
  this.setAttribute('aria-label', input.type === 'password' ? 'Tampilkan password' : 'Sembunyikan password');
});

(function () {
  const widget = document.querySelector('[data-otp-widget]');
  if (!widget) return;
  let remaining = parseInt(widget.dataset.otpSeconds, 10) || 0;
  if (remaining <= 0) return;
  widget.hidden = false;

  const pad = (n) => String(n).padStart(2, '0');
  const render = () => {
    const text = pad(Math.floor(remaining / 60)) + ':' + pad(remaining % 60);
    document.querySelectorAll('[data-otp-countdown]').forEach((el) => { el.textContent = text; });
  };
  render();
  const tick = setInterval(() => {
    remaining -= 1;
    render();
    if (remaining <= 0) { clearInterval(tick); widget.hidden = true; }
  }, 1000);
})();
</script>
@endpush
