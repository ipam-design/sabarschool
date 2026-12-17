@extends('layouts.app')

@section('title', 'Formulir Pendaftaran PPDB 2026/2027 — Sekolah Alam Baturraden')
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
      <span>Formulir Pendaftaran</span>
    </nav>

    <div class="ppdb-stepper" aria-label="Tahapan pendaftaran PPDB">
      <p class="ppdb-stepper-label">Langkah 3 dari 4</p>
      <div class="ppdb-stepper-track">
        <div class="ppdb-step-item is-done">
          <span class="ppdb-step-bar"></span>
          <span>Buat akun</span>
        </div>
        <div class="ppdb-step-item is-done">
          <span class="ppdb-step-bar"></span>
          <span>Pilih jenjang</span>
        </div>
        <div class="ppdb-step-item is-current">
          <span class="ppdb-step-bar"></span>
          <span>Isi formulir</span>
        </div>
        <div class="ppdb-step-item">
          <span class="ppdb-step-bar"></span>
          <span>Pantau status</span>
        </div>
      </div>
    </div>

    <div class="ppdb-section-header">
      <div>
        <h1>Formulir Pendaftaran Online PPDB</h1>
        <p>Gelombang 2026/2027 · Periode 1 Nov 2026 – 28 Feb 2027</p>
      </div>
    </div>

    <div class="ppdb-register-layout">
      <div class="ppdb-form-card">
        <form action="{{ route('ppdb.store') }}" method="post" enctype="multipart/form-data">
          @csrf
          <div class="ppdb-form-grid">
            <div class="ppdb-field is-full">
              <label for="jenjang">Jenjang Pendidikan yang Dituju *</label>
              <select id="jenjang" name="jenjang" required>
                @foreach ($units as $key => $unit)
                  <option value="{{ $key }}" @selected(old('jenjang', $selectedJenjang) === $key)>
                    {{ $unit['title'] }} ({{ $unit['subtitle'] }})
                  </option>
                @endforeach
              </select>
              @error('jenjang') <span class="ppdb-error">{{ $message }}</span> @enderror
            </div>

            <div class="ppdb-field">
              <label for="student_name">Nama Lengkap Calon Siswa *</label>
              <input id="student_name" name="student_name" type="text" value="{{ old('student_name') }}" placeholder="Sesuai Akta Kelahiran" required>
              @error('student_name') <span class="ppdb-error">{{ $message }}</span> @enderror
            </div>

            <div class="ppdb-field">
              <label for="nik">NIK Calon Siswa (Opsional)</label>
              <input id="nik" name="nik" type="text" value="{{ old('nik') }}" placeholder="16 digit NIK sesuai KK">
              @error('nik') <span class="ppdb-error">{{ $message }}</span> @enderror
            </div>

            <div class="ppdb-field">
              <label for="birth_date">Tanggal Lahir *</label>
              <input id="birth_date" name="birth_date" type="date" value="{{ old('birth_date') }}" required>
              @error('birth_date') <span class="ppdb-error">{{ $message }}</span> @enderror
            </div>

            <div class="ppdb-field">
              <label for="gender">Jenis Kelamin *</label>
              <select id="gender" name="gender" required>
                <option value="">-- Pilih --</option>
                <option value="L" @selected(old('gender') === 'L')>Laki-laki</option>
                <option value="P" @selected(old('gender') === 'P')>Perempuan</option>
              </select>
              @error('gender') <span class="ppdb-error">{{ $message }}</span> @enderror
            </div>

            <div class="ppdb-field">
              <label for="previous_school">Asal Sekolah / PAUD (Opsional)</label>
              <input id="previous_school" name="previous_school" type="text" value="{{ old('previous_school') }}" placeholder="Nama TK / SD sebelumnya jika ada">
              @error('previous_school') <span class="ppdb-error">{{ $message }}</span> @enderror
            </div>

            <div class="ppdb-field">
              <label for="parent_name">Nama Orang Tua / Wali *</label>
              <input id="parent_name" name="parent_name" type="text" value="{{ old('parent_name', $account?->nama_wali) }}" placeholder="Nama lengkap Ayah / Bunda / Wali" required>
              @error('parent_name') <span class="ppdb-error">{{ $message }}</span> @enderror
            </div>

            <div class="ppdb-field">
              <label for="parent_phone">Nomor WhatsApp / Telepon Aktif *</label>
              <input id="parent_phone" name="parent_phone" type="tel" value="{{ old('parent_phone', $account?->no_hp) }}" placeholder="08xxxxxxxxxx" required>
              @error('parent_phone') <span class="ppdb-error">{{ $message }}</span> @enderror
            </div>

            <div class="ppdb-field">
              <label for="parent_email">Email Orang Tua (Opsional)</label>
              <input id="parent_email" name="parent_email" type="email" value="{{ old('parent_email', $account?->email) }}" placeholder="email@contoh.com">
              @error('parent_email') <span class="ppdb-error">{{ $message }}</span> @enderror
            </div>

            <div class="ppdb-field">
              <label for="visit_date">Rencana Tanggal Kunjungan / Observasi (Opsional)</label>
              <input id="visit_date" name="visit_date" type="date" value="{{ old('visit_date') }}">
              @error('visit_date') <span class="ppdb-error">{{ $message }}</span> @enderror
            </div>

            <div class="ppdb-field is-full">
              <label for="address">Alamat Domisili Lengkap *</label>
              <textarea id="address" name="address" placeholder="Jalan, RT/RW, Desa/Kelurahan, Kecamatan, Kabupaten" required>{{ old('address') }}</textarea>
              @error('address') <span class="ppdb-error">{{ $message }}</span> @enderror
            </div>

            <div class="ppdb-field">
              <label for="photo">Pasfoto Calon Siswa 3x4 (Opsional)</label>
              <input id="photo" name="photo" type="file" accept="image/*">
              @error('photo') <span class="ppdb-error">{{ $message }}</span> @enderror
            </div>

            <div class="ppdb-field">
              <label for="document_akta">Scan Akta Kelahiran (Opsional, PDF/JPG)</label>
              <input id="document_akta" name="document_akta" type="file" accept=".pdf,image/*">
              @error('document_akta') <span class="ppdb-error">{{ $message }}</span> @enderror
            </div>

            <div class="ppdb-field is-full">
              <label for="notes">Catatan Tambahan / Kebutuhan Khusus Anak (Opsional)</label>
              <textarea id="notes" name="notes" placeholder="Informasi minat anak, riwayat kesehatan, atau pertanyaan untuk tim fasilitator">{{ old('notes') }}</textarea>
              @error('notes') <span class="ppdb-error">{{ $message }}</span> @enderror
            </div>
          </div>

          <div class="ppdb-unit-actions" style="margin-top: 24px;">
            <button class="pill" type="submit">Kirim Pendaftaran PPDB <span>›</span></button>
            <a class="pill-secondary" href="{{ route('ppdb.index') }}">Kembali ke Portal PPDB</a>
          </div>
        </form>
      </div>

      <aside class="ppdb-register-aside" aria-label="Panduan pendaftaran PPDB">
        <div class="ppdb-aside-card">
          <img class="ppdb-aside-photo" src="{{ asset('assets/drive/19kOKvmDONLK6o0ePYOTD7xyonCthW-Cv.jpg') }}" alt="Kegiatan belajar dan observasi siswa SABar" width="2400" height="1344" loading="lazy">
          <h2>Dokumen yang Disiapkan</h2>
          <ul class="ppdb-aside-list">
            <li>Fotokopi Akta Kelahiran (3 lembar)</li>
            <li>Fotokopi Kartu Keluarga (3 lembar)</li>
            <li>Pasfoto terbaru 3x4 (4 lembar)</li>
            <li>Fotokopi KTP Orang Tua / Wali</li>
          </ul>
          <p class="ppdb-aside-note">Dokumen fisik diserahkan saat jadwal kunjungan &amp; observasi di kampus.</p>
          <div class="ppdb-aside-links">
            <a href="/spmb/biaya">Rincian Biaya Pendidikan ›</a>
            <a href="/spmb/faq">Tanya Jawab PPDB ›</a>
            <a href="{{ route('ppdb.status') }}">Sudah daftar? Cek Status ›</a>
          </div>
        </div>
      </aside>
    </div>
  </div>
@endsection
