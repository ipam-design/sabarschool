@extends('layouts.admin')
@section('title', 'Detail Pendaftar')
@section('admin-title', 'Detail Pendaftar')
@section('content')
@php($labels=['draft'=>'Draft','menunggu_verifikasi'=>'Menunggu Verifikasi','diterima'=>'Diterima','ditolak'=>'Ditolak'])
<div class="admin-applicant-detail-page">
  <div class="admin-applicant-detail-head"><div><h2>{{ $studentRecord->nama_lengkap }}</h2><p>{{ $studentRecord->no_pendaftaran }} · {{ $studentRecord->jenjang }}</p></div><a class="admin-secondary-button" href="{{ route('admin.applicants') }}">← Kembali</a></div>
  @if(session('status'))<div class="admin-alert admin-alert--success"><span>✓</span><p>{{ session('status') }}</p></div>@endif
  @if($errors->any())<div class="admin-alert admin-alert--error"><span>!</span><p>{{ $errors->first() }}</p></div>@endif
  <section class="admin-detail-card"><h3>Status Pendaftaran</h3><form class="admin-applicant-status-row" method="POST" action="{{ route('admin.applicants.update',$studentRecord->id) }}">@csrf @method('PUT')<div class="admin-form-field"><label for="status-pendaftaran">Status Pendaftaran</label><select id="status-pendaftaran" name="status_pendaftaran">@foreach($labels as $value=>$label)<option value="{{ $value }}" @selected($studentRecord->status_pendaftaran===$value)>{{ $label }}</option>@endforeach</select></div><button class="admin-primary-button" type="submit">Simpan Status</button></form></section>
  <section class="admin-detail-card"><h3>Data Calon Siswa</h3><div class="admin-detail-grid">
    @foreach(['no_pendaftaran'=>'No. Pendaftaran','nama_lengkap'=>'Nama Lengkap','nik'=>'NIK','tempat_lahir'=>'Tempat Lahir','tanggal_lahir'=>'Tanggal Lahir','jenis_kelamin'=>'Jenis Kelamin','jenjang'=>'Jenjang','tahun_ajaran'=>'Tahun Ajaran','asal_sekolah'=>'Asal Sekolah','alamat'=>'Alamat'] as $field=>$label)<div class="admin-form-field {{ $field==='alamat'?'admin-form-field--wide':'' }}"><label>{{ $label }}</label>@if($field==='alamat')<textarea rows="2" readonly>{{ $studentRecord->$field ?: '—' }}</textarea>@else<input value="{{ $studentRecord->$field ?: '—' }}" readonly>@endif</div>@endforeach
  </div></section>
  @if($account)<section class="admin-detail-card"><h3>Data Akun Pendaftar</h3><div class="admin-detail-grid">@foreach(['nomor_akun'=>'Nomor Akun','nama_wali'=>'Nama Wali','no_hp'=>'No. HP','email'=>'Email','tahun_ajaran'=>'Tahun Ajaran'] as $field=>$label)<div class="admin-form-field"><label>{{ $label }}</label><input value="{{ $account->$field ?: '—' }}" readonly></div>@endforeach</div></section>@endif
  @if($registration)<section class="admin-detail-card"><h3>Data Formulir Pendaftaran</h3><div class="admin-detail-grid">@foreach(['registration_code'=>'Kode Registrasi','document_folder'=>'Folder Dokumen','visit_date'=>'Jadwal Kunjungan','status'=>'Status Formulir','notes'=>'Catatan'] as $field=>$label)<div class="admin-form-field {{ $field==='notes'?'admin-form-field--wide':'' }}"><label>{{ $label }}</label>@if($field==='notes')<textarea rows="2" readonly>{{ $registration->$field ?: '—' }}</textarea>@else<input value="{{ $registration->$field ?: '—' }}" readonly>@endif</div>@endforeach</div></section>@endif
</div>
@endsection
@push('scripts')<script>document.querySelector('[data-admin-menu]')?.addEventListener('click',()=>document.querySelector('.admin-sidebar')?.classList.toggle('is-open'));</script>@endpush
