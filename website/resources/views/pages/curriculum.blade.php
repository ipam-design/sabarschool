@extends('layouts.app')

@section('title', 'Kurikulum Kami — Edukids')
@section('page-class', 'curriculum-page')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/curriculum.css') }}">
@endpush

@section('content')
  <div class="curriculum-content">
    <section class="curriculum-intro" aria-labelledby="curriculum-title">
      <div class="curriculum-intro-image">
        <img src="{{ asset('assets/curriculum/curriculum-intro-temporary.jpg') }}" alt="Temporary illustration of children in a classroom; school image to be supplied" width="960" height="640">
      </div>
      <div class="curriculum-intro-copy">
        <p class="curriculum-eyebrow">KURIKULUM KAMI</p>
        <h1 id="curriculum-title">OUR CURRICULUM</h1>
        <p>A Holistic and Rigorous Education<br class="curriculum-desktop-break"> for the 21st Century</p>
      </div>
    </section>

    <section class="curriculum-divisions" aria-labelledby="divisions-title">
      <h2 id="divisions-title" class="curriculum-section-title">EDUCATIONAL DIVISIONS</h2>
      <p class="curriculum-section-subtitle">Three pathways to explore · descriptions to be confirmed</p>
      <div class="curriculum-cards">
        <article class="curriculum-card">
          <img src="{{ asset('assets/curriculum/curriculum-kindergarten-temporary.jpg') }}" alt="Temporary kindergarten activity photograph" width="960" height="640" loading="lazy">
          <h3>TK (TAMAN KANAK-KANAK)</h3>
          <p>Early childhood · description to be supplied</p>
          <span class="curriculum-action" aria-disabled="true" title="Destination to be supplied">Learn More <span aria-hidden="true">›</span></span>
        </article>
        <article class="curriculum-card">
          <img src="{{ asset('assets/curriculum/curriculum-elementary-temporary.jpg') }}" alt="Temporary elementary classroom photograph" width="960" height="640" loading="lazy">
          <h3>SEKOLAH DASAR</h3>
          <p>Elementary learning · description to be supplied</p>
          <span class="curriculum-action" aria-disabled="true" title="Destination to be supplied">Learn More <span aria-hidden="true">›</span></span>
        </article>
        <article class="curriculum-card">
          <img src="{{ asset('assets/curriculum/curriculum-kemandirian-temporary.jpg') }}" alt="Temporary photograph of children collaborating on a project" width="960" height="640" loading="lazy">
          <h3>SM (SEKOLAH KEMANDIRIAN)</h3>
          <p>Skills and collaboration · description to be supplied</p>
          <span class="curriculum-action" aria-disabled="true" title="Destination to be supplied">Learn More <span aria-hidden="true">›</span></span>
        </article>
      </div>
    </section>

    <section class="curriculum-values" aria-labelledby="values-title">
      <h2 id="values-title" class="curriculum-section-title">OUR CORE VALUE: S.A.B.A.R</h2>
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
      <h2 id="explanation-title">The meaning behind S.A.B.A.R</h2>
      <p>Soulful, Achieve, Beyond, Akhlaq, and Responsibility are the five values shown above. Together, they form S.A.B.A.R and provide a shared language for our curriculum.</p>
    </section>
  </div>
@endsection
