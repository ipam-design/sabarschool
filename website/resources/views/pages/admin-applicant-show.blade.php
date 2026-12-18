@extends('layouts.admin')

@section('title', 'Detail Pendaftar')
@section('admin-title', 'Detail Pendaftar')

@section('content')
  @php
    $statusLabels = [
      'draft' => 'Draft',
      'menunggu_verifikasi' => 'Menunggu Verifikasi',
      'diterima' => 'Diterima',
      'ditolak' => 'Ditolak',
    ];
    $clean = fn ($value, $fallback = '—') => filled($value) ? $value : $fallback;
  @endphp

  <div class="admin-applicant-detail-page">
    <div class="admin-applicant-detail-head">
      <div>
        <h2>{{ $student->nama_lengkap }}</h2>
        <p>{{ $student->no_pendaftaran }} · {{ $student->jenjang }}</p>
      </div>
      <a class="admin-secondary-button" href="{{ route('admin.applicants') }}">← Kembali ke Data Pendaftar</a>
    </div>

    @if (session('status'))
      <div class="admin-alert admin-alert--success" role="status"><span>✓</span><p>{{ session('status') }}</p></div>
    @endif
    @if ($errors->any())
      <div class="admin-alert admin-alert--error" role="alert"><span>!</span><p>{{ $errors->first() }}</p></div>
    @endif

    <form class="admin-applicant-detail-form" action="{{ route('admin.applicants.update', $student->id) }}" method="POST">
      @csrf
      @method('PUT')

      <section class="admin-detail-card">
        <h3>Status Pendaftaran</h3>
        <div class="admin-applicant-status-row">
          <div class="admin-form-field">
            <label for="status-pendaftaran">Status Pendaftaran</label>
            <select id="status-pendaftaran" name="status_pendaftaran" required>
              @foreach ($statusLabels as $value => $label)
                <option value="{{ $value }}" @selected(old('status_pendaftaran', $student->status_pendaftaran) === $value)>{{ $label }}</option>
              @endforeach
            </select>
          </div>
          <button class="admin-primary-button" type="submit">Simpan Status</button>
        </div>
        <p class="admin-detail-hint">Status saat ini: <span class="applicant-status">{{ $statusLabels[$student->status_pendaftaran] ?? $student->status_pendaftaran }}</span></p>
      </section>

      <section class="admin-detail-card">
        <h3>Data Akun Pendaftar</h3>
        <div class="admin-detail-grid">
          <div class="admin-form-field"><label>Nomor Akun</label><input value="{{ $clean($account->nomor_akun ?? null) }}" readonly></div>
          <div class="admin-form-field"><label>Nama Wali</label><input value="{{ $clean($account->nama_wali ?? null) }}" readonly></div>
          <div class="admin-form-field"><label>No. HP</label><input value="{{ $clean($account->no_hp ?? null) }}" readonly></div>
          <div class="admin-form-field"><label>Email</label><input value="{{ $clean($account->email ?? null) }}" readonly></div>
          <div class="admin-form-field"><label>Tahun Ajaran</label><input value="{{ $clean($account->tahun_ajaran ?? null) }}" readonly></div>
          <div class="admin-form-field"><label>Tanggal Akun Dibuat</label><input value="{{ $account && $account->created_at ? \Illuminate\Support\Carbon::parse($account->created_at)->format('d M Y H:i') : '—' }}" readonly></div>
        </div>
      </section>

      <section class="admin-detail-card">
        <h3>Data Calon Siswa</h3>
        <div class="admin-detail-grid">
          <div class="admin-form-field"><label>No. Pendaftaran</label><input value="{{ $clean($student->no_pendaftaran) }}" readonly></div>
          <div class="admin-form-field"><label>Nama Lengkap</label><input value="{{ $clean($student->nama_lengkap) }}" readonly></div>
          <div class="admin-form-field"><label>NIK</label><input value="{{ $clean($student->nik) }}" readonly></div>
          <div class="admin-form-field"><label>Tempat Lahir</label><input value="{{ $clean($student->tempat_lahir) }}" readonly></div>
          <div class="admin-form-field"><label>Tanggal Lahir</label><input value="{{ $student->tanggal_lahir ? \Illuminate\Support\Carbon::parse($student->tanggal_lahir)->format('d M Y') : '—' }}" readonly></div>
          <div class="admin-form-field"><label>Jenis Kelamin</label><input value="{{ $student->jenis_kelamin === 'L' ? 'Laki-laki' : ($student->jenis_kelamin === 'P' ? 'Perempuan' : '—') }}" readonly></div>
          <div class="admin-form-field"><label>Jenjang</label><input value="{{ $clean($student->jenjang) }}" readonly></div>
          <div class="admin-form-field"><label>Tahun Ajaran</label><input value="{{ $clean($student->tahun_ajaran) }}" readonly></div>
          <div class="admin-form-field"><label>Asal Sekolah</label><input value="{{ $clean($student->asal_sekolah) }}" readonly></div>
          <div class="admin-form-field"><label>Tanggal Mendaftar</label><input value="{{ $student->created_at ? \Illuminate\Support\Carbon::parse($student->created_at)->format('d M Y H:i') : '—' }}" readonly></div>
          <div class="admin-form-field admin-form-field--wide"><label>Alamat</label><textarea rows="2" readonly>{{ $clean($student->alamat) }}</textarea></div>
        </div>
      </section>

      @if ($registration)
        <section class="admin-detail-card">
          <h3>Data Formulir Pendaftaran</h3>
          <div class="admin-detail-grid">
            <div class="admin-form-field"><label>Kode Registrasi</label><input value="{{ $clean($registration->registration_code) }}" readonly></div>
            <div class="admin-form-field"><label>Folder Dokumen</label><input value="{{ $clean($registration->document_folder) }}" readonly></div>
            <div class="admin-form-field"><label>Jadwal Kunjungan</label><input value="{{ $registration->visit_date ? \Illuminate\Support\Carbon::parse($registration->visit_date)->format('d M Y') : '—' }}" readonly></div>
            <div class="admin-form-field"><label>Status Formulir</label><input value="{{ $clean($registration->status) }}" readonly></div>
            <div class="admin-form-field admin-form-field--wide"><label>Catatan</label><textarea rows="2" readonly>{{ $clean($registration->notes) }}</textarea></div>
          </div>
        </section>
      @endif
    </form>
  </div>
@endsection

@push('scripts')
<script>document.querySelector('[data-admin-menu]')?.addEventListener('click',()=>document.querySelector('.admin-sidebar')?.classList.toggle('is-open'));</script>
@endpush
