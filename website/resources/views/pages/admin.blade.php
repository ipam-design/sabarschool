@extends('layouts.admin')

@section('title', 'Dashboard')
@section('admin-title', 'Dashboard Admin')

@section('content')
  <div class="admin-back"><a href="{{ route('home') }}">← Kembali ke halaman utama</a></div>
  <section class="admin-placeholder" aria-label="Area konten admin">
    <div>
      <h2>Area Konten Dinamis</h2>
      <p>Konten halaman berubah secara dinamis berdasarkan menu yang dipilih di sidebar.</p>
      <p>Dynamic content loads here based on selected sidebar menu item.</p>
    </div>
  </section>
@endsection

@push('scripts')
<script>document.querySelector('[data-admin-menu]')?.addEventListener('click',()=>document.querySelector('.admin-sidebar')?.classList.toggle('is-open'));</script>
@endpush
