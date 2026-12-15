@extends('layouts.app')

@section('title', 'Status Pendaftaran PPDB — Sekolah Alam Baturraden')
@section('page-class', 'ppdb-page')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/ppdb.css') }}">
@endpush

@section('content')
  <div class="ppdb-shell">
    <nav class="wp-breadcrumb" aria-label="Breadcrumb">
      <a href="{{ route('home') }}">Beranda</a>
      <span aria-hidden="true">›</span>
      <a href="{{ route('ppdb.index') }}">PPDB 2026/2027</a>
      <span aria-hidden="true">›</span>
      <span>Cek Status</span>
    </nav>

    <div class="ppdb-section-header">
      <div>
        <h1>Status Pendaftaran PPDB</h1>
        <p>Pantau progres berkas dan jadwal observasi menggunakan kode registrasi Anda.</p>
      </div>
    </div>

    @if (session('ppdb_success'))
      <div class="ppdb-alert ppdb-alert-success" role="status">
        {{ session('ppdb_success') }}
      </div>
    @endif

    <div class="ppdb-form-card">
      <form class="ppdb-status-form" action="{{ route('ppdb.status') }}" method="get" style="width: 100%; margin-bottom: 24px;">
        <input
          type="text"
          name="code"
          value="{{ $code }}"
          placeholder="Masukkan kode registrasi (contoh: PPDB-2026-AB12C)"
          aria-label="Kode registrasi PPDB"
          style="background: var(--color-surface); color: var(--color-ink); border-color: var(--color-border-subtle);"
          required
        >
        <button class="pill" type="submit">Cari Kode <span>›</span></button>
      </form>

      @if ($registration)
        <h2>Detail Pendaftaran: {{ $registration->registration_code }}</h2>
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
              <th>Nama Calon Siswa</th>
              <td>{{ $registration->student_name }}</td>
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
      @elseif ($code !== '')
        <div class="ppdb-alert ppdb-alert-warn" role="status">
          Kode registrasi <strong>{{ $code }}</strong> tidak ditemukan. Periksa kembali penulisan kode atau <a href="{{ route('ppdb.create') }}" style="text-decoration: underline;">buat pendaftaran baru</a>.
        </div>
      @else
        <p style="color: var(--color-muted-candidate); font-size: 14px;">
          Belum memiliki kode registrasi? <a href="{{ route('ppdb.create') }}" style="color: var(--color-primary); font-weight: 700; text-decoration: underline;">Isi formulir pendaftaran PPDB di sini</a>.
        </p>
      @endif
    </div>
  </div>
@endsection
