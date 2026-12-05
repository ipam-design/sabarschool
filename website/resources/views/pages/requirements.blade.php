@extends('layouts.app')

@section('title', 'Syarat Pendaftaran — Edukids')
@section('page-class', 'requirements-page')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/requirements.css') }}">
@endpush

@section('content')
  <section class="requirements-heading" aria-labelledby="requirements-title">
    <h1 id="requirements-title">PERSYARATAN<br>PENDAFTARAN</h1>
    <span class="requirements-heading-rule" aria-hidden="true"></span>
  </section>

  <section class="requirements-content" aria-label="Persyaratan pendaftaran calon siswa">
    <p class="requirements-intro">Berikut adalah persyaratan pendaftaran<br class="requirements-desktop-break"> calon siswa SABAR School:</p>
    <div class="requirements-columns">
      <ul class="requirements-list">
        <li>Berusia minimal 6 tahun pada bulan Juli tahun ajaran baru.</li>
        <li>Mengisi formulir pendaftaran secara online atau offline.</li>
        <li>Menyerahkan fotokopi Akta Kelahiran (3 lembar).</li>
        <li>Menyerahkan fotokopi Kartu Keluarga (KK) (3 lembar).</li>
        <li>Menyerahkan pasfoto terbaru ukuran 3x4 (4 lembar).</li>
      </ul>
      <div class="requirements-right">
        <ul class="requirements-list">
          <li>Menyerahkan pasfoto terbaru ukuran 3x4 (4 lembar).</li>
          <li>Menyerahkan fotokopi KTP orang tua / wali.</li>
          <li>Melunasi biaya pendaftaran dan administrasi yang telah ditentukan.</li>
          <li>Mengikuti rangkaian observasi / wawancara yang dijadwalkan.</li>
        </ul>
        <img class="requirements-image" src="{{ asset('assets/requirements/admission-cartoon-temporary.png') }}" width="930" height="462" alt="Ilustrasi sementara: calon siswa dan pendamping mengisi dokumen pendaftaran sekolah">
      </div>
    </div>
  </section>
@endsection
