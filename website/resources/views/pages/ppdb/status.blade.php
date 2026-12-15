@extends('layouts.app')

@section('title', 'Status Pendaftaran PPDB — Sekolah Alam Baturraden')
@section('page-class', 'ppdb-page')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/ppdb.css') }}">
@endpush

@section('content')
  <div class="ppdb-shell ppdb-status-shell">
    @if (session('ppdb_success'))
      <div class="ppdb-top-banner" role="status">
        <span aria-hidden="true">✓</span>
        <span>{{ session('ppdb_success') }}</span>
      </div>
    @elseif ($registration)
      <div class="ppdb-top-banner" role="status">
        <span aria-hidden="true">✓</span>
        <span>Pendaftaran terkirim. Nomor pendaftaran: <strong>{{ $registration->registration_code }}</strong></span>
      </div>
    @endif

    <div class="ppdb-stepper" aria-label="Tahapan pendaftaran PPDB">
      <p class="ppdb-stepper-label">Langkah {{ $registration ? '4' : '4' }} dari 4</p>
      <div class="ppdb-stepper-track">
        <div class="ppdb-step-item is-done">
          <span class="ppdb-step-bar"></span>
          <span>Pilih jenjang</span>
        </div>
        <div class="ppdb-step-item is-done">
          <span class="ppdb-step-bar"></span>
          <span>Isi formulir</span>
        </div>
        <div class="ppdb-step-item is-done">
          <span class="ppdb-step-bar"></span>
          <span>Kirim data</span>
        </div>
        <div class="ppdb-step-item is-current">
          <span class="ppdb-step-bar"></span>
          <span>Pantau status</span>
        </div>
      </div>
    </div>

    <div class="ppdb-status-main">
      <a class="ppdb-back-link" href="{{ route('ppdb.index') }}">← Portal PPDB</a>

      @if ($registration)
        <div class="ppdb-student-head">
          <div>
            <h1>{{ $registration->student_name }}</h1>
            <p class="ppdb-student-meta">
              Nomor pendaftaran <strong>{{ $registration->registration_code }}</strong>
              · {{ strtoupper($registration->jenjang) }} · 2026/2027
            </p>
          </div>
          <span class="ppdb-pill-badge">
            {{ $registration->status === 'accepted' ? 'Diterima' : ($registration->status === 'observation_scheduled' ? 'Jadwal Observasi' : 'Menunggu Verifikasi') }}
          </span>
        </div>

        <section class="ppdb-dark-status-card" aria-label="Status pemeriksaan pendaftaran">
          <div class="ppdb-dark-status-title">
            <span class="ppdb-clock-icon" aria-hidden="true">◷</span>
            <h2>{{ $registration->status === 'accepted' ? 'Pendaftaran diterima' : ($registration->status === 'observation_scheduled' ? 'Jadwal observasi ditetapkan' : 'Sedang diperiksa sekolah') }}</h2>
          </div>
          <p class="ppdb-dark-status-desc">
            Admin sekolah sedang memeriksa data dan dokumen Anda. Status akan berubah di halaman ini, dan sekolah dapat menghubungi Anda lewat WhatsApp <strong>{{ $registration->parent_phone }}</strong>.
          </p>
          <div class="ppdb-dark-status-actions">
            <a class="ppdb-btn-light" href="{{ route('ppdb.create', ['jenjang' => $registration->jenjang]) }}">Ubah data atau dokumen</a>
            <a class="ppdb-btn-outline-light" href="{{ route('contact') }}">Tanya sekolah</a>
          </div>
        </section>

        <p class="ppdb-helper-note">
          Simpan nomor pendaftaran di atas untuk keperluan komunikasi dengan sekolah.
        </p>

        <details class="ppdb-details-drawer">
          <summary>Lihat ringkasan data pendaftar</summary>
          <table class="ppdb-summary-table">
            <tbody>
              <tr>
                <th>Status Saat Ini</th>
                <td><strong>{{ $registration->statusLabel() }}</strong></td>
              </tr>
              <tr>
                <th>Jenjang Tujuan</th>
                <td>{{ $registration->jenjangLabel() }}</td>
              </tr>
              <tr>
                <th>Orang Tua / Wali</th>
                <td>{{ $registration->parent_name }} ({{ $registration->parent_phone }})</td>
              </tr>
              @if ($registration->visit_date)
                <tr>
                  <th>Rencana Kunjungan</th>
                  <td>{{ $registration->visit_date->format('d M Y') }}</td>
                </tr>
              @endif
              <tr>
                <th>Tanggal Daftar</th>
                <td>{{ $registration->created_at->format('d M Y, H:i') }} WIB</td>
              </tr>
            </tbody>
          </table>
        </details>
      @else
        <div class="ppdb-form-card" style="margin-top: 16px;">
          <h1 style="font-size: 28px; margin-bottom: 8px;">Pantau Status Pendaftaran</h1>
          <p style="color: var(--color-muted-candidate); margin-bottom: 18px;">
            Masukkan nomor pendaftaran yang Anda terima setelah mengisi formulir PPDB.
          </p>
          <form class="ppdb-status-form" action="{{ route('ppdb.status') }}" method="get" style="width: 100%; margin-bottom: 16px;">
            <input
              type="text"
              name="code"
              value="{{ $code }}"
              placeholder="Masukkan nomor pendaftaran (contoh: PPDB-2026-AB12C)"
              aria-label="Kode registrasi PPDB"
              style="background: var(--color-surface); color: var(--color-ink); border-color: var(--color-border-subtle);"
              required
            >
            <button class="pill" type="submit">Cari Kode <span>›</span></button>
          </form>

          @if ($code !== '')
            <div class="ppdb-alert ppdb-alert-warn" role="status">
              Kode registrasi <strong>{{ $code }}</strong> tidak ditemukan. Periksa kembali penulisan kode atau <a href="{{ route('ppdb.create') }}" style="text-decoration: underline;">buat pendaftaran baru</a>.
            </div>
          @else
            <p style="color: var(--color-muted-candidate); font-size: 14px;">
              Belum memiliki nomor pendaftaran? <a href="{{ route('ppdb.create') }}" style="color: var(--color-primary); font-weight: 700; text-decoration: underline;">Isi formulir pendaftaran PPDB di sini</a>.
            </p>
          @endif
        </div>
      @endif
    </div>
  </div>
@endsection
