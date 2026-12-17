@extends('layouts.app')

@section('title', 'Hubungi Kami — Sekolah Alam Baturraden (SABar)')
@section('page-class', 'contact-page')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/contact.css') }}">
@endpush

@section('content')
  <section class="contact-heading" aria-labelledby="contact-title">
    <h1 id="contact-title">HUBUNGI KAMI</h1>
    <p>SEKOLAH ALAM BATURRADEN · INFORMASI &amp; KUNJUNGAN</p>
  </section>

  <section class="contact-content" aria-label="Hubungi kami">
    <div class="contact-columns">
      <div class="contact-message">
        <div class="contact-section-heading">
          <h2>KIRIM PESAN</h2>
          <p>FORMULIR PERTANYAAN &amp; JADWAL KUNJUNGAN</p>
        </div>
        <form class="contact-form" aria-describedby="contact-form-note">
          <label for="contact-name">Nama Lengkap</label>
          <input id="contact-name" name="name" type="text" autocomplete="name" placeholder="Nama orang tua / wali">

          <label for="contact-email">Alamat Email</label>
          <input id="contact-email" name="email" type="email" autocomplete="email" placeholder="email@contoh.com">

          <label for="contact-subject">Topik / Jenjang</label>
          <input id="contact-subject" name="subject" type="text" placeholder="Contoh: Kunjungan TK / SD / PKBM">

          <label for="contact-message">Pesan</label>
          <textarea id="contact-message" name="message" placeholder="Tuliskan pertanyaan atau rencana jadwal kunjungan Anda..."></textarea>

          <button type="button" disabled aria-describedby="contact-form-note">Kirim Pesan</button>
          <p id="contact-form-note" class="contact-form-note">Pratinjau saja — pengiriman pesan belum tersedia secara langsung dari formulir ini.</p>
        </form>
      </div>

      <div class="contact-information">
        <div class="contact-section-heading">
          <h2>INFORMASI KONTAK</h2>
          <p>ALAMAT KAMPUS &amp; PANDUAN LAYANAN</p>
        </div>
        <dl class="contact-details">
          <div>
            <dt>Kampus TK &amp; SD Alam Baturraden</dt>
            <dd>{{ $contact->address }}</dd>
          </div>
          <div>
            <dt>Kontak Resmi Sekolah</dt>
            <dd>
              @if ($contact->phone)<a href="tel:{{ preg_replace('/[^0-9+]/', '', $contact->phone) }}">{{ $contact->phone }}</a>@endif
              @if ($contact->whatsapp) · <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $contact->whatsapp) }}">WhatsApp {{ $contact->whatsapp }}</a>@endif
              @if ($contact->email) · <a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a>@endif
            </dd>
          </div>
          <div>
            <dt>Jam Operasional</dt>
            <dd>{{ $contact->hours }}</dd>
          </div>
          <div>
            <dt>Website &amp; Media Sosial</dt>
            <dd>
              @if ($contact->website)<a href="{{ str_starts_with($contact->website, 'http') ? $contact->website : 'https://'.$contact->website }}">{{ $contact->website }}</a>@endif
              @if ($contact->instagram) · {{ $contact->instagram }}@endif
              @if ($contact->facebook) · {{ $contact->facebook }}@endif
              @if ($contact->youtube) · {{ $contact->youtube }}@endif
            </dd>
          </div>
        </dl>
        @if ($contact->maps_url)
          <iframe class="contact-map" src="{{ $contact->maps_url }}" title="Peta lokasi sekolah" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        @endif
        <img class="contact-illustration" src="{{ asset('assets/drive/1I-omZtnX3sXyVqMNyS3VzlsEY1K1qDeu.jpg') }}" width="2400" height="1344" alt="Suasana kegiatan belajar di Sekolah Alam Baturraden">
      </div>
    </div>
  </section>
@endsection
