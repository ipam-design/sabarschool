@extends('layouts.app')

@section('title', 'Hubungi Kami — Edukids')
@section('page-class', 'contact-page')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/contact.css') }}">
@endpush

@section('content')
  <section class="contact-heading" aria-labelledby="contact-title">
    <h1 id="contact-title">HUBUNGI KAMI</h1>
    <p>CONTACT US</p>
  </section>

  <section class="contact-content" aria-label="Hubungi kami">
    <div class="contact-columns">
      <div class="contact-message">
        <div class="contact-section-heading">
          <h2>KIRIM PESAN</h2>
          <p>SEND MESSAGE</p>
        </div>
        <form class="contact-form" aria-describedby="contact-form-note">
          <label for="contact-name">Nama / Name</label>
          <input id="contact-name" name="name" type="text" autocomplete="name">

          <label for="contact-email">Email</label>
          <input id="contact-email" name="email" type="email" autocomplete="email">

          <label for="contact-subject">Subjek / Subject</label>
          <input id="contact-subject" name="subject" type="text">

          <label for="contact-message">Pesan / Message</label>
          <textarea id="contact-message" name="message"></textarea>

          <button type="button" disabled aria-describedby="contact-form-note">Kirim Pesan&nbsp; / &nbsp;Send</button>
          <p id="contact-form-note" class="contact-form-note">Pratinjau saja — pengiriman pesan belum tersedia.</p>
        </form>
      </div>

      <div class="contact-information">
        <div class="contact-section-heading">
          <h2>INFORMASI KONTAK</h2>
          <p>CONTACT INFO</p>
        </div>
        <dl class="contact-details">
          <div><dt>Alamat / Address</dt><dd>[Alamat belum dikonfirmasi]</dd></div>
          <div><dt>Telepon / WhatsApp</dt><dd>[Nomor belum dikonfirmasi]</dd></div>
          <div><dt>Email</dt><dd>[Email belum dikonfirmasi]</dd></div>
          <div><dt>Jam Operasional / Hours</dt><dd>[Jam belum dikonfirmasi]</dd></div>
        </dl>
        <img class="contact-illustration" src="{{ asset('assets/contact/contact-cartoon-temporary.png') }}" width="850" height="402" alt="Ilustrasi sementara bertema komunikasi: ponsel, percakapan, dan simbol panggilan">
      </div>
    </div>
  </section>
@endsection
