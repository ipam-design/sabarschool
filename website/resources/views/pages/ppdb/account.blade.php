@extends('layouts.app')

@section('title', 'Akun Wali Murid PPDB — Sekolah Alam Baturraden')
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

    <div class="ppdb-account-header">
      <div>
        <span class="ppdb-status-pill"><span class="ppdb-status-dot" aria-hidden="true"></span> Akun {{ $account->nomor_akun }} · {{ $account->tahun_ajaran }}</span>
        <h1 style="margin-top: 10px;">Halo, {{ $account->nama_wali }}</h1>
        <p class="ppdb-student-meta">WhatsApp: <strong>{{ $account->no_hp }}</strong>@if ($account->email) · Email: {{ $account->email }}@endif</p>
      </div>
      <div class="ppdb-hero-actions">
        <a class="pill" href="{{ route('ppdb.index') }}">+ Daftarkan Anak Baru <span>›</span></a>
        <form method="post" action="{{ route('ppdb.logout') }}">
          @csrf
          <button type="submit" class="pill-secondary">Keluar</button>
        </form>
      </div>
    </div>

    <section class="ppdb-section" aria-labelledby="ppdb-children-title">
      <div class="ppdb-section-header">
        <div>
          <h2 id="ppdb-children-title">Daftar Pendaftaran Anak</h2>
          <p>Kelola dan pantau status seluruh calon siswa yang terdaftar melalui akun Anda.</p>
        </div>
      </div>

      @if ($registrations->isEmpty() && $account->students->isEmpty())
        <div class="ppdb-lookup-card">
          <p>Belum ada data calon siswa yang didaftarkan pada akun ini.</p>
          <a class="pill" href="{{ route('ppdb.index') }}" style="margin-top: 14px;">Pilih Jenjang &amp; Isi Formulir <span>›</span></a>
        </div>
      @else
        <div class="ppdb-account-list">
          @foreach ($registrations as $reg)
            <article class="ppdb-account-item">
              <div>
                <span class="ppdb-unit-badge" style="display:inline-grid;min-width:44px;height:32px;font-size:12px;">{{ strtoupper($reg->jenjang) }}</span>
                <h3 style="margin-top: 8px;">{{ $reg->student_name }}</h3>
                <p class="ppdb-student-meta">Nomor pendaftaran: <strong>{{ $reg->registration_code }}</strong> · Status: <strong>{{ $reg->statusLabel() }}</strong></p>
              </div>
              <div class="ppdb-unit-actions">
                <a class="pill" href="{{ route('ppdb.status', ['code' => $reg->registration_code]) }}">Pantau Status <span>›</span></a>
              </div>
            </article>
          @endforeach

          @foreach ($account->students as $student)
            @if ($registrations->where('student_name', $student->nama_lengkap)->isEmpty())
              <article class="ppdb-account-item">
                <div>
                  <span class="ppdb-unit-badge" style="display:inline-grid;min-width:44px;height:32px;font-size:12px;">{{ $student->jenjang }}</span>
                  <h3 style="margin-top: 8px;">{{ $student->nama_lengkap }}</h3>
                  <p class="ppdb-student-meta">Nomor pendaftaran: <strong>{{ $student->no_pendaftaran }}</strong> · Status: <strong>{{ str_replace('_', ' ', ucfirst($student->status_pendaftaran)) }}</strong></p>
                </div>
                <div class="ppdb-unit-actions">
                  <a class="pill-secondary" href="{{ route('ppdb.create') }}">Lengkapi Formulir</a>
                </div>
              </article>
            @endif
          @endforeach
        </div>
      @endif
    </section>
  </div>
@endsection
