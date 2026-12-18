@extends('layouts.admin')

@section('title', 'Pengaturan PPDB')
@section('admin-title', 'Pengaturan PPDB')

@section('content')
  <div class="admin-ppdb-page">
    @if (session('status'))<div class="admin-alert admin-alert--success" role="status"><span>✓</span><p>{{ session('status') }}</p></div>@endif
    @if ($errors->any())<div class="admin-alert admin-alert--error" role="alert"><span>!</span><p>{{ $errors->first() }}</p></div>@endif

    <form class="admin-ppdb-card" action="{{ route('admin.settings.update') }}" method="POST">
      @csrf @method('PUT')
      <h2>Pengaturan Penerimaan Peserta Didik Baru (PPDB)</h2>

      <div class="admin-form-field"><label for="academic-year">Tahun Ajaran</label><select id="academic-year" name="academic_year" required>@foreach(range(now()->year - 1, now()->year + 5) as $year)<option value="{{ $year }}/{{ $year + 1 }}" @selected(old('academic_year', $setting->academic_year) === "$year/".($year + 1))>{{ $year }}/{{ $year + 1 }}</option>@endforeach</select></div>
      <div class="admin-form-field"><label for="head-title">Judul Utama (Head Title)</label><input id="head-title" name="head_title" value="{{ old('head_title', $setting->head_title) }}" required></div>
      <div class="admin-form-field"><label for="subtitle">Subjudul (Subtitle)</label><input id="subtitle" name="subtitle" value="{{ old('subtitle', $setting->subtitle) }}"></div>

      <div class="admin-ppdb-grid">
        <div class="admin-form-field"><label for="registration-status">Status Pendaftaran</label><select id="registration-status" name="is_active"><option value="1" @selected(old('is_active', $setting->is_active))>Buka (Aktif)</option><option value="0" @selected(!old('is_active', $setting->is_active))>Tutup (Nonaktif)</option></select></div>
        <div class="admin-form-field"><label for="quota">Kuota Siswa</label><div class="admin-input-suffix"><input id="quota" name="quota" type="number" min="0" value="{{ old('quota', $setting->quota) }}" required><span>Siswa</span></div></div>
      </div>

      <div class="admin-ppdb-grid admin-ppdb-dates"><div class="admin-form-field"><label for="start-date">Periode Pendaftaran — Mulai</label><input id="start-date" name="start_date" type="date" value="{{ old('start_date', optional($setting->start_date)->format('Y-m-d')) }}"></div><span class="admin-date-arrow">→</span><div class="admin-form-field"><label for="end-date">Berakhir</label><input id="end-date" name="end_date" type="date" value="{{ old('end_date', optional($setting->end_date)->format('Y-m-d')) }}"></div></div>
      <div class="admin-form-field"><label for="registration-fee">Biaya Pendaftaran (Rp)</label><input id="registration-fee" name="registration_fee" type="number" min="0" value="{{ old('registration_fee', $setting->registration_fee) }}" required></div>
      <div class="admin-form-field"><label for="ppdb-notes">Catatan / Informasi Tambahan</label><textarea id="ppdb-notes" name="notes" rows="3">{{ old('notes', $setting->notes) }}</textarea></div>

      <div class="admin-ppdb-actions"><a class="admin-secondary-button" href="{{ route('admin.dashboard') }}">Batal</a><button class="admin-primary-button" type="submit">Simpan Pengaturan</button></div>
    </form>
  </div>
@endsection

@push('scripts')
<script>document.querySelector('[data-admin-menu]')?.addEventListener('click',()=>document.querySelector('.admin-sidebar')?.classList.toggle('is-open'));</script>
@endpush
