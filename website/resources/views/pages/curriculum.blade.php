@extends('layouts.app')

@section('title', 'Kurikulum Kami — Sekolah Alam Baturraden (SABar)')
@section('page-class', 'curriculum-page')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/curriculum.css') }}">
@endpush

@section('content')
  <div class="curriculum-content">
    @if ($curriculum ?? null)
      <section class="curriculum-managed-content" aria-label="Konten kurikulum terkelola">
        {!! $curriculum->content !!}
      </section>
    @else
    <section class="curriculum-intro" aria-labelledby="curriculum-title">
      <div class="curriculum-intro-image">
        <img src="{{ asset('assets/curriculum/curriculum-intro-temporary.jpg') }}" alt="Suasana belajar bersama alam di Sekolah Alam Baturraden" width="960" height="640">
      </div>
      <div class="curriculum-intro-copy">
        <p class="curriculum-eyebrow">KURIKULUM KAMI</p>
        <h1 id="curriculum-title">Belajar Bersama Alam</h1>
        <p>Pendidikan holistik yang memadukan akhlak, logika ilmiah, kepemimpinan, dan jiwa wirausaha sesuai tahap tumbuh kembang anak.</p>
      </div>
    </section>

    <section class="curriculum-divisions" aria-labelledby="divisions-title">
      <h2 id="divisions-title" class="curriculum-section-title">JENJANG PENDIDIKAN</h2>
      <p class="curriculum-section-subtitle">Tiga jenjang utama yang saling terhubung dalam satu pendekatan belajar</p>
      <div class="curriculum-cards">
        <article class="curriculum-card">
          <img src="{{ asset('assets/curriculum/curriculum-kindergarten-temporary.jpg') }}" alt="Kegiatan belajar anak usia dini di TK Alam Baturraden" width="960" height="640" loading="lazy">
          <h3>TK ALAM BATURRADEN</h3>
          <p>Play Group &amp; TK berbasis pengalaman nyata, taman sensori, serta pengenalan adab dan fitrah anak.</p>
          <a class="curriculum-action" href="/unit/tk">Pelajari Unit TK <span aria-hidden="true">›</span></a>
        </article>
        <article class="curriculum-card">
          <img src="{{ asset('assets/curriculum/curriculum-elementary-temporary.jpg') }}" alt="Kegiatan belajar siswa di SD Alam Baturraden" width="960" height="640" loading="lazy">
          <h3>SD ALAM BATURRADEN</h3>
          <p>Sekolah dasar formal (NPSN 69888674) dengan proyek tematik, literasi Al-Qur'an, dan empat pilar kurikulum.</p>
          <a class="curriculum-action" href="/unit/sd">Pelajari Unit SD <span aria-hidden="true">›</span></a>
        </article>
        <article class="curriculum-card">
          <img src="{{ asset('assets/curriculum/curriculum-kemandirian-temporary.jpg') }}" alt="Kegiatan proyek dan kemandirian siswa Sekolah Menengah SABar" width="960" height="640" loading="lazy">
          <h3>SM &amp; KEMANDIRIAN</h3>
          <p>Pendidikan setara SMP/SMA di bawah PKBM Alam Purwokerto yang menekankan proyek nyata dan kemandirian.</p>
          <a class="curriculum-action" href="/unit/sm">Pelajari Unit SM <span aria-hidden="true">›</span></a>
        </article>
      </div>
    </section>

    <section class="curriculum-values" aria-labelledby="values-title">
      <h2 id="values-title" class="curriculum-section-title">NILAI UTAMA: S.A.B.A.R</h2>
      <div class="curriculum-values-panel">
        <h3>NILAI UTAMA: SABAR</h3>
        <ol class="curriculum-values-list">
          <li><span class="curriculum-value-circle"><span class="curriculum-value-icon coral" aria-hidden="true">♡</span><span class="curriculum-value-name"><b>S —</b> Soulful</span></span></li>
          <li><span class="curriculum-value-circle"><span class="curriculum-value-icon yellow" aria-hidden="true">★</span><span class="curriculum-value-name"><b>A —</b> Achieve</span></span></li>
          <li><span class="curriculum-value-circle"><span class="curriculum-value-icon coral" aria-hidden="true">↗</span><span class="curriculum-value-name"><b>B —</b> Beyond</span></span></li>
          <li><span class="curriculum-value-circle"><span class="curriculum-value-icon yellow" aria-hidden="true">✦</span><span class="curriculum-value-name"><b>A —</b> Akhlaq</span></span></li>
          <li><span class="curriculum-value-circle"><span class="curriculum-value-icon coral" aria-hidden="true">✓</span><span class="curriculum-value-name"><b>R —</b> Responsibility</span></span></li>
        </ol>
      </div>
    </section>

    <section class="curriculum-explanation" aria-labelledby="explanation-title">
      <h2 id="explanation-title">Makna di Balik S.A.B.A.R</h2>
      <p><strong>Soulful, Achieve, Beyond, Akhlaq,</strong> dan <strong>Responsibility</strong> adalah lima nilai yang menjiwai seluruh kegiatan belajar di Sekolah Alam Baturraden. Setiap proyek, interaksi di saung, dan evaluasi perkembangan anak bertumpu pada kelima nilai tersebut.</p>
      <p><a class="curriculum-inline-link" href="/kurikulum/empat-pilar">Baca penjelasan lengkap Empat Pilar Kurikulum SABar ›</a></p>
    </section>
  </div>
  @endif
@endsection
