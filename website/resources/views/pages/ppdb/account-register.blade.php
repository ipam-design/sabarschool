@extends('layouts.app')

@section('title', 'Buat Akun Wali Murid PPDB — Sekolah Alam Baturraden')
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
      <span>Buat Akun Wali Murid</span>
    </nav>

    <div class="ppdb-stepper" aria-label="Tahapan pendaftaran PPDB">
      <p class="ppdb-stepper-label">Langkah 1 dari 4</p>
      <div class="ppdb-stepper-track">
        <div class="ppdb-step-item is-current">
          <span class="ppdb-step-bar"></span>
          <span>Buat akun</span>
        </div>
        <div class="ppdb-step-item">
          <span class="ppdb-step-bar"></span>
          <span>Pilih jenjang</span>
        </div>
        <div class="ppdb-step-item">
          <span class="ppdb-step-bar"></span>
          <span>Isi formulir</span>
        </div>
        <div class="ppdb-step-item">
          <span class="ppdb-step-bar"></span>
          <span>Pantau status</span>
        </div>
      </div>
    </div>

    <div class="ppdb-auth-grid">
      <section class="ppdb-form-card" aria-labelledby="ppdb-register-account-title">
        <h1 id="ppdb-register-account-title">Buat Akun Wali Murid</h1>
        <p class="ppdb-auth-lead">Satu akun wali murid dapat digunakan untuk mendaftarkan satu atau lebih calon siswa di SABar School.</p>

        <form action="{{ route('ppdb.account.store') }}" method="post">
          @csrf
          <div class="ppdb-form-grid">
            <div class="ppdb-field is-full">
              <label for="nama_wali">Nama Lengkap Orang Tua / Wali *</label>
              <input id="nama_wali" type="text" name="nama_wali" value="{{ old('nama_wali') }}" placeholder="Contoh: Siti Aminah" required autofocus>
              @error('nama_wali')<p class="ppdb-error">{{ $message }}</p>@enderror
            </div>

            <div class="ppdb-field">
              <label for="no_hp">Nomor WhatsApp Aktif *</label>
              <input id="no_hp" type="tel" name="no_hp" value="{{ old('no_hp') }}" placeholder="0812xxxxxxxx" required>
              @error('no_hp')<p class="ppdb-error">{{ $message }}</p>@enderror
            </div>

            <div class="ppdb-field">
              <label for="email">Alamat Email (opsional)</label>
              <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com">
              @error('email')<p class="ppdb-error">{{ $message }}</p>@enderror
            </div>

            <div class="ppdb-field">
              <label for="password">Password *</label>
              <input id="password" type="password" name="password" placeholder="Minimal 6 karakter" required>
              @error('password')<p class="ppdb-error">{{ $message }}</p>@enderror
            </div>

            <div class="ppdb-field">
              <label for="password_confirmation">Ulangi Password *</label>
              <input id="password_confirmation" type="password" name="password_confirmation" placeholder="Ketik ulang password" required>
            </div>
          </div>

          <div class="ppdb-form-actions">
            <button class="pill" type="submit">Buat Akun &amp; Lanjut Pilih Jenjang <span>›</span></button>
            <a class="pill-secondary" href="{{ route('ppdb.login') }}">Sudah Punya Akun? Masuk</a>
          </div>
        </form>
      </section>

      <aside class="ppdb-aside-card">
        <img class="ppdb-aside-photo" src="{{ asset('assets/drive/19kOKvmDONLK6o0ePYOTD7xyonCthW-Cv.jpg') }}" alt="Kegiatan observasi siswa Sekolah Alam Baturraden" width="2400" height="1344" loading="lazy">
        <h2>Keuntungan Akun Wali Murid</h2>
        <ul>
          <li>Mendapatkan nomor akun resmi (`PPDB26-xxxx`).</li>
          <li>Bisa mendaftarkan lebih dari 1 anak dalam satu akun.</li>
          <li>Data kontak wali terisi otomatis saat mengisi formulir anak.</li>
          <li>Pantau status verifikasi dan jadwal observasi kapan saja.</li>
        </ul>
      </aside>
    </div>
  </div>
@endsection
