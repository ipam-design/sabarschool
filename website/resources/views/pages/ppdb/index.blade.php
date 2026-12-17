@extends('layouts.app')

@section('title', 'PPDB / PMB 2026/2027 — Sekolah Alam Baturraden')
@section('page-class', 'ppdb-page')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/ppdb.css') }}">
@endpush

@section('content')
  <div class="ppdb-shell">
    @if (session('ppdb_success'))
      <div class="ppdb-top-banner" role="status">
        <span aria-hidden="true">✓</span>
        <span>{{ session('ppdb_success') }}</span>
      </div>
    @endif

    <div class="ppdb-stepper" aria-label="Tahapan pendaftaran PPDB">
      <p class="ppdb-stepper-label">Langkah {{ session()->has('ppdb_account_id') ? '2' : '1' }} dari 4</p>
      <div class="ppdb-stepper-track">
        <div class="ppdb-step-item {{ session()->has('ppdb_account_id') ? 'is-done' : 'is-current' }}">
          <span class="ppdb-step-bar"></span>
          <span>Buat akun</span>
        </div>
        <div class="ppdb-step-item {{ session()->has('ppdb_account_id') ? 'is-current' : '' }}">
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

    <section class="ppdb-hero-card" aria-labelledby="ppdb-title">
      <div class="ppdb-hero-copy">
        <span class="ppdb-status-pill"><span class="ppdb-status-dot" aria-hidden="true"></span> PMB 2026/2027 · Dibuka (1 Nov 2026 – 28 Feb 2027)</span>
        <h1 id="ppdb-title">Penerimaan Murid Baru (PPDB) SABar</h1>
        <p>Portal pendaftaran terpadu untuk Play Group &amp; TK Alam, SD Alam Baturraden, Sekolah Menengah &amp; Kemandirian (PKBM), serta Layanan Pendidikan Inklusi (SaNGaT).</p>
        <div class="ppdb-hero-actions">
          <a class="pill" href="{{ route('ppdb.create', $selectedJenjang !== '' ? ['jenjang' => $selectedJenjang] : []) }}">Daftar Online Sekarang <span>›</span></a>
          <a class="pill-secondary" href="/spmb/biaya">Informasi Biaya</a>
          <a class="pill-secondary" href="{{ route('ppdb.status') }}">Cek Status</a>
        </div>
      </div>
      <div class="ppdb-hero-media">
        <img src="{{ asset('assets/drive/1WQSdsEfuJGKLJ7ZXNU_it53NLSYQxadl.jpg') }}" alt="Kegiatan belajar dan pagelaran karya siswa Sekolah Alam Baturraden" width="2400" height="1344">
      </div>
    </section>

    <section class="ppdb-section" aria-labelledby="ppdb-units-title">
      <div class="ppdb-section-header">
        <div>
          <h2 id="ppdb-units-title">Pilih Jenjang Pendidikan</h2>
          <p>Setiap jenjang memiliki pendampingan observasi dan jalur pendaftaran yang sesuai tahap usia anak.</p>
        </div>
        <a class="curriculum-inline-link" href="/spmb/faq">Lihat Tanya Jawab PPDB ›</a>
      </div>

      <div class="ppdb-units-grid">
        @foreach ($units as $key => $unit)
          <article @class(['ppdb-unit-card', 'is-selected' => $selectedJenjang === $key])>
            <div class="ppdb-unit-thumb">
              <img src="{{ asset($unit['image']) }}" alt="{{ $unit['title'] }}" width="2400" height="1344" loading="lazy">
            </div>
            <div class="ppdb-unit-top">
              <span class="ppdb-unit-logo-wrap">
                <img src="{{ asset($unit['logo']) }}" alt="Logo {{ $unit['title'] }}" loading="lazy">
              </span>
              <div>
                <h3>{{ $unit['title'] }}</h3>
                <p class="ppdb-unit-sub">{{ $unit['subtitle'] }}</p>
              </div>
            </div>
            <p class="ppdb-unit-summary">{{ $unit['summary'] }}</p>
            <p class="ppdb-unit-docs"><strong>Berkas utama:</strong> {{ $unit['docs'] }}</p>
            <div class="ppdb-unit-actions">
              <a class="pill" href="{{ route('ppdb.create', ['jenjang' => $key]) }}">Daftar {{ $unit['badge'] }} <span>›</span></a>
              <a class="pill-secondary" href="{{ $unit['detail_url'] }}">Profil Unit</a>
            </div>
          </article>
        @endforeach
      </div>
    </section>

    <section class="ppdb-section" aria-labelledby="ppdb-flow-title">
      <div class="ppdb-section-header">
        <div>
          <h2 id="ppdb-flow-title">Alur Pendaftaran PPDB</h2>
          <p>Empat langkah mudah dari pengisian formulir hingga daftar ulang.</p>
        </div>
        <a class="curriculum-inline-link" href="{{ route('requirements') }}">Detail Persyaratan ›</a>
      </div>

      <div class="ppdb-steps-grid">
        <article class="ppdb-step-card">
          <span class="ppdb-step-num">1</span>
          <h3>Isi Formulir Online</h3>
          <p>Lengkapi data calon siswa, pilih jenjang, dan tentukan preferensi jadwal kunjungan sekolah.</p>
        </article>
        <article class="ppdb-step-card">
          <span class="ppdb-step-num">2</span>
          <h3>Simpan Kode Registrasi</h3>
          <p>Sistem menerbitkan kode registrasi unik (`PPDB-2026-...`) untuk memantau status pendaftaran.</p>
        </article>
        <article class="ppdb-step-card">
          <span class="ppdb-step-num">3</span>
          <h3>Observasi &amp; Wawancara</h3>
          <p>Calon siswa mengikuti observasi kesiapan belajar dan orang tua berdiskusi bersama tim SABar.</p>
        </article>
        <article class="ppdb-step-card">
          <span class="ppdb-step-num">4</span>
          <h3>Daftar Ulang &amp; Berkas</h3>
          <p>Serahkan dokumen persyaratan (Akta, KK, Pasfoto, KTP) dan selesaikan administrasi pendaftaran.</p>
        </article>
      </div>
    </section>

    <section class="ppdb-section" aria-labelledby="ppdb-check-title">
      <div class="ppdb-status-box">
        <div>
          <h2 id="ppdb-check-title">Sudah Mendaftar? Cek Status Anda</h2>
          <p>Masukkan kode registrasi yang Anda terima saat mengisi formulir PPDB online.</p>
        </div>
        <form class="ppdb-status-form" action="{{ route('ppdb.status') }}" method="get">
          <input type="text" name="code" placeholder="Contoh: PPDB-2026-AB12C" aria-label="Kode registrasi PPDB" required>
          <button class="pill" type="submit">Cek Status <span>›</span></button>
        </form>
      </div>
    </section>
  </div>
@endsection
