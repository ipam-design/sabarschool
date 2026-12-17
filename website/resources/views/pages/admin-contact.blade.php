@extends('layouts.admin')

@section('title', 'Kontak Sekolah')
@section('admin-title', 'Kontak Sekolah')

@section('content')
  <div class="admin-contact-page">
    @if (session('status'))
      <div class="admin-alert admin-alert--success" role="status"><span>✓</span><p>{{ session('status') }}</p></div>
    @endif

    @if ($errors->any())
      <div class="admin-alert admin-alert--error" role="alert"><span>!</span><p>{{ $errors->first() }}</p></div>
    @endif

    <form class="admin-contact-card" action="{{ route('admin.contacts.update') }}" method="POST">
      @csrf
      @method('PUT')
      <h2>Edit Informasi Kontak Sekolah</h2>

      <div class="admin-contact-grid admin-contact-grid--two">
        <div class="admin-form-field"><label for="contact-phone">Nomor Telepon</label><input id="contact-phone" name="phone" value="{{ old('phone', $contact->phone) }}" type="text"></div>
        <div class="admin-form-field"><label for="contact-whatsapp">WhatsApp Official</label><input id="contact-whatsapp" name="whatsapp" value="{{ old('whatsapp', $contact->whatsapp) }}" type="text"></div>
        <div class="admin-form-field"><label for="contact-email">Email Resmi</label><input id="contact-email" name="email" value="{{ old('email', $contact->email) }}" type="email"></div>
        <div class="admin-form-field"><label for="contact-website">Website</label><input id="contact-website" name="website" value="{{ old('website', $contact->website) }}" type="text"></div>
      </div>

      <div class="admin-form-field"><label for="contact-address">Alamat Lengkap Sekolah</label><textarea id="contact-address" name="address" rows="2">{{ old('address', $contact->address) }}</textarea></div>

      <div class="admin-contact-grid admin-contact-grid--two">
        <div class="admin-form-field"><label for="contact-hours">Jam Operasional</label><input id="contact-hours" name="hours" value="{{ old('hours', $contact->hours) }}" type="text"></div>
        <div class="admin-form-field"><label for="contact-maps">Link Google Maps (Embed URL)</label><input id="contact-maps" name="maps_url" value="{{ old('maps_url', $contact->maps_url) }}" type="url"></div>
      </div>

      <div class="admin-contact-grid admin-contact-grid--three">
        <div class="admin-form-field"><label for="contact-instagram">◎ Instagram</label><input id="contact-instagram" name="instagram" value="{{ old('instagram', $contact->instagram) }}" type="text"></div>
        <div class="admin-form-field"><label for="contact-facebook">▣ Facebook Page</label><input id="contact-facebook" name="facebook" value="{{ old('facebook', $contact->facebook) }}" type="text"></div>
        <div class="admin-form-field"><label for="contact-youtube">▣ YouTube Channel</label><input id="contact-youtube" name="youtube" value="{{ old('youtube', $contact->youtube) }}" type="text"></div>
      </div>

      <div class="admin-map-preview">
        <label>Pratinjau Peta Lokasi</label>
        @if ($contact->maps_url)
          <iframe src="{{ $contact->maps_url }}" title="Pratinjau peta lokasi sekolah" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        @else
          <div class="admin-map-placeholder">[ Pratinjau Peta Lokasi / Map Embed Placeholder ]</div>
        @endif
      </div>

      <div class="admin-contact-actions"><a href="{{ route('admin.dashboard') }}">Batal</a><button type="submit">Simpan Perubahan</button></div>
    </form>
  </div>
@endsection

@push('scripts')
<script>document.querySelector('[data-admin-menu]')?.addEventListener('click',()=>document.querySelector('.admin-sidebar')?.classList.toggle('is-open'));</script>
@endpush
