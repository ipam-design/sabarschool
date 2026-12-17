@extends('layouts.app')

@section('title', 'Masuk Akun Wali Murid PPDB — Sekolah Alam Baturraden')
@section('page-class', 'ppdb-page')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/ppdb.css') }}">
@endpush

@section('content')
  <div class="ppdb-shell ppdb-auth-shell">
    <nav class="wp-breadcrumb" aria-label="Breadcrumb">
      <a href="{{ route('home') }}">Beranda</a>
      <span aria-hidden="true">›</span>
      <a href="{{ route('ppdb.index') }}">PPDB 2026/2027</a>
      <span aria-hidden="true">›</span>
      <span>Masuk Akun</span>
    </nav>

    <div class="ppdb-auth-grid">
      <section class="ppdb-form-card" aria-labelledby="ppdb-login-title">
        <span class="ppdb-status-pill"><span class="ppdb-status-dot" aria-hidden="true"></span> Portal Wali Murid PPDB</span>
        <h1 id="ppdb-login-title" style="margin-top: 12px;">Masuk ke Akun PPDB</h1>
        <p class="ppdb-auth-lead">Pantau status pendaftaran anak, lengkapi biodata, atau daftarkan lebih dari satu anak dalam satu akun wali murid.</p>

        <form action="{{ route('ppdb.login.submit') }}" method="post">
          @csrf
          <div class="ppdb-form-grid">
            <div class="ppdb-field is-full">
              <label for="identity">Nomor WhatsApp atau Email *</label>
              <input id="identity" type="text" name="identity" value="{{ old('identity') }}" placeholder="0812xxxxxxxx atau nama@email.com" required autofocus>
              @error('identity')<p class="ppdb-error">{{ $message }}</p>@enderror
            </div>

            <div class="ppdb-field is-full">
              <label for="password">Password *</label>
              <input id="password" type="password" name="password" placeholder="Masukkan password akun" required>
              @error('password')<p class="ppdb-error">{{ $message }}</p>@enderror
            </div>
          </div>

          <div class="ppdb-form-actions">
            <button class="pill" type="submit">Masuk Akun <span>›</span></button>
            <a class="pill-secondary" href="{{ route('ppdb.account.register') }}">Buat Akun Baru</a>
          </div>
        </form>
      </section>

      <aside class="ppdb-aside-card">
        <h2>Cek Status Tanpa Login?</h2>
        <p>Jika Anda sudah mendaftar sebelumnya dan memiliki kode registrasi (`PPDB-2026-...`), Anda tetap bisa memantau status secara langsung.</p>
        <a class="pill-secondary" href="{{ route('ppdb.status') }}">Cek dengan Kode Registrasi</a>
        <hr class="ppdb-aside-divider">
        <h3>Alur Pendaftaran 4 Langkah</h3>
        <ol class="ppdb-mini-flow">
          <li><strong>Buat akun wali murid</strong> (1 akun bisa untuk beberapa anak)</li>
          <li><strong>Pilih jenjang</strong> (TK, SD, PKBM, atau Inklusi)</li>
          <li><strong>Isi formulir &amp; unggah berkas</strong></li>
          <li><strong>Pantau status</strong> verifikasi &amp; observasi</li>
        </ol>
      </aside>
    </div>
  </div>
@endsection
