@extends('layouts.app')

@section('hero')
  <div class="hero-grid hero-pmb-grid">
    <div class="hero-heading hero-pmb-copy" id="top">
      <div class="hero-official-brand">
        <img src="{{ asset('assets/logo-sabar-official.png') }}" alt="Logo Resmi Sekolah Alam Baturraden" width="128" height="64">
      </div>
      <h1>Sekolah Alam<br>Baturraden</h1>
      <p class="hero-subhead">TK, SD dan Sekolah Kemandirian</p>
      <p class="hero-copy">SABAR School adalah sekolah berwawasan islami yang menginspirasi sistem pendidikan berkualitas melalui pengalaman langsung bersama alam.</p>
      <div class="hero-cta-group">
        <a class="pill" href="{{ route('ppdb.create') }}" data-spec-id="get-started-action-02">Daftar PMB 2026/2027 <span>›</span></a>
        <a class="pill-secondary" href="#programs">Lihat Program</a>
      </div>
      <p class="hero-live-status">
        <span class="hero-live-dot" aria-hidden="true"></span>
        Pendaftaran 2026/2027 sedang dibuka
      </p>
    </div>

    <aside class="pmb-card" aria-label="Ringkasan PMB 2026/2027" data-spec-id="hero-student-program-statistics-03">
      <div class="pmb-card-head">
        <div>
          <h2>PMB 2026/2027</h2>
          <p>Sekolah Islam · TK, SD &amp; Kemandirian · Bahasa Indonesia &amp; English</p>
        </div>
        <span class="pmb-badge-open">Dibuka</span>
      </div>

      <p class="pmb-date-row">
        <span aria-hidden="true">📅</span>
        <span>1 Nov 2026 – 28 Feb 2027</span>
      </p>

      <div class="pmb-unit-list">
        <a class="pmb-unit-row" href="{{ route('ppdb.index', ['jenjang' => 'tk']) }}">
          <span class="pmb-unit-logo">
            <img src="{{ asset('assets/logo-tk-alam.png') }}" alt="Logo TK Alam Baturraden" width="52" height="32">
          </span>
          <span class="pmb-unit-info">
            <strong>Play Group &amp; TK Alam</strong>
            <small>Usia 3,5 – 6 thn · Mercury &amp; Venus Class</small>
          </span>
          <span class="pmb-unit-arrow" aria-hidden="true">›</span>
        </a>
        <a class="pmb-unit-row" href="{{ route('ppdb.index', ['jenjang' => 'sd']) }}">
          <span class="pmb-unit-logo">
            <img src="{{ asset('assets/logo-sd-alam.png') }}" alt="Logo SD Alam Baturraden" width="52" height="32">
          </span>
          <span class="pmb-unit-info">
            <strong>Sekolah Dasar</strong>
            <small>Kelas 1 sampai 6 · 4 Pilar Kurikulum</small>
          </span>
          <span class="pmb-unit-arrow" aria-hidden="true">›</span>
        </a>
        <a class="pmb-unit-row" href="{{ route('ppdb.index', ['jenjang' => 'sm']) }}">
          <span class="pmb-unit-logo">
            <img src="{{ asset('assets/logo-pkbm-alam.png') }}" alt="Logo PKBM Alam Purwokerto" width="56" height="26">
          </span>
          <span class="pmb-unit-info">
            <strong>Sekolah Menengah &amp; Kemandirian</strong>
            <small>Setara SMP/SMA · PKBM Alam Purwokerto</small>
          </span>
          <span class="pmb-unit-arrow" aria-hidden="true">›</span>
        </a>
      </div>

      <a class="pmb-card-footer-link" href="{{ route('ppdb.index') }}">
        Lihat alur dan persyaratan <span>→</span>
      </a>
    </aside>
  </div>
@endsection

@section('content')
  <section class="program-section" id="programs" data-spec-id="section-02">
    <div class="program-panel" data-spec-id="programs-overview-panel-05">
      <div class="program-intro">
        <h2>Pilar Belajar</h2>
        <p>Pendekatan belajar menyeluruh yang menghargai keunikan setiap anak.</p>
      </div>
      <a class="program-tile" href="/cara-belajar/belajar-dengan-tangan">
        <span class="program-icon-img" aria-hidden="true">
          <img src="{{ asset('assets/icons/icon-eksperimen.jpg') }}" alt="" width="64" height="64">
        </span>
        <strong>Belajar dengan Tangan</strong>
        <small>Baca panduan ›</small>
      </a>
      <a class="program-tile emphasized" href="/kurikulum/empat-pilar" data-spec-id="career-planning-emphasized-tile-06">
        <span class="program-icon-img" aria-hidden="true">
          <img src="{{ asset('assets/icons/icon-kurikulum.jpg') }}" alt="" width="64" height="64">
        </span>
        <strong>Empat Pilar Kurikulum</strong>
        <small>Pelajari selengkapnya ›</small>
      </a>
      <a class="program-tile" href="/inklusi">
        <span class="program-icon-img" aria-hidden="true">
          <img src="{{ asset('assets/icons/icon-inklusi.jpg') }}" alt="" width="64" height="64">
        </span>
        <strong>Pendidikan Inklusi</strong>
        <small>Baca panduan ›</small>
      </a>
    </div>
  </section>

  <section class="resources-heading" id="resources" data-spec-id="section-03">
    <div>
      <h2>Galeri Kegiatan Belajar</h2>
      <p>Menumbuhkan rasa ingin tahu lewat proyek alam, literasi, dan karya nyata</p>
    </div>
    <div class="gallery-controls" data-spec-id="resource-directional-controls-07">
      <button type="button" data-direction="-1" aria-label="Geser kegiatan sebelumnya">‹</button>
      <button type="button" data-direction="1" aria-label="Geser kegiatan berikutnya">›</button>
    </div>
  </section>
  <section class="resources-gallery" data-spec-id="section-04" aria-label="Galeri kegiatan belajar SABar">
    <div class="book-gallery" data-spec-id="four-resource-book-covers-08">
      <figure><img src="{{ asset('assets/news/article-07.jpg') }}" alt="Festival Literasi SABar" width="240" height="300" loading="lazy"></figure>
      <figure><img src="{{ asset('assets/news/article-01.jpg') }}" alt="Proyek Sains Siswa SABar" width="240" height="300" loading="lazy"></figure>
      <figure class="featured"><img src="{{ asset('assets/news/article-04.jpg') }}" alt="Kegiatan Market Day SABar" width="240" height="300" loading="lazy"></figure>
      <figure><img src="{{ asset('assets/news/article-03.jpg') }}" alt="Edukasi Pengelolaan Sampah SABar" width="240" height="300" loading="lazy"></figure>
    </div>
  </section>

  <section class="classroom" data-spec-id="section-05">
    <div class="classroom-copy">
      <h2>Belajar tidak selalu<br>di balik meja</h2>
      <ul data-spec-id="classroom-benefits-list-09">
        <li>Fokus dan terlibat aktif melalui proyek nyata</li>
        <li>Berinteraksi dan berkolaborasi bersama teman sebaya</li>
        <li>Memahami konsep kompleks lewat praktik langsung</li>
      </ul>
    </div>
    <img class="skateboard classroom-photo" data-spec-id="skateboard-child-illustration-composition-10" src="{{ asset('assets/news/article-02.jpg') }}" alt="Kegiatan belajar kolaboratif bersama fasilitator SABar" width="420" height="280" loading="lazy">
  </section>

  <section class="quiz" data-spec-id="section-06">
    <div class="quiz-panel" data-spec-id="online-quiz-promotion-banner-11">
      <img src="{{ asset('assets/news/featured.jpg') }}" alt="Kegiatan siswa dan komunitas Sekolah Alam Baturraden" width="480" height="320" loading="lazy">
      <div class="quiz-copy">
        <h2>Jelajahi 81+ Artikel &amp; Panduan Orang Tua</h2>
        <p>Temukan penjelasan lengkap seputar cara belajar, kurikulum, unit jenjang, program inklusi, hingga informasi biaya dan PPDB SABar.</p>
        <a class="pill quiz-cta" href="{{ route('articles.index') }}">Buka Semua Artikel <span>›</span></a>
      </div>
      <span class="badge chat" aria-hidden="true">
        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
      </span>
      <span class="badge heart" aria-hidden="true">
        <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
      </span>
      <span class="badge trophy" aria-hidden="true">
        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
      </span>
    </div>
  </section>

  <section class="spotlight" id="students" data-spec-id="section-07">
    <div class="spotlight-heading">
      <h2>Topik Populer<br>SABar</h2>
      <span class="rule"></span>
      <a class="pill" href="{{ route('articles.index') }}" data-spec-id="see-all-action-12">Lihat Semua <span>›</span></a>
    </div>
    <div class="profiles" id="profiles" data-spec-id="student-profile-trio-13">
      <article class="profile">
        <img class="topic-icon-img" src="{{ asset('assets/icons/icon-eksperimen.jpg') }}" alt="" width="72" height="72" loading="lazy">
        <div>
          <h3><a href="{{ route('articles.index', ['type' => 'cara-belajar']) }}">Cara Belajar</a></h3>
          <p>Topik <b>13 artikel</b></p>
          <p>Fokus <b>Praktik &amp; Fitrah</b></p>
        </div>
      </article>
      <article class="profile">
        <img class="topic-icon-img" src="{{ asset('assets/icons/icon-kurikulum.jpg') }}" alt="" width="72" height="72" loading="lazy">
        <div>
          <h3><a href="{{ route('articles.index', ['type' => 'Kurikulum']) }}">Kurikulum</a></h3>
          <p>Topik <b>10 artikel</b></p>
          <p>Fokus <b>4 Pilar &amp; Al-Qur'an</b></p>
        </div>
      </article>
      <article class="profile">
        <img class="topic-icon-img" src="{{ asset('assets/icons/icon-inklusi.jpg') }}" alt="" width="72" height="72" loading="lazy">
        <div>
          <h3><a href="{{ route('articles.index', ['type' => 'Wali murid & PPDB']) }}">Wali Murid &amp; PPDB</a></h3>
          <p>Topik <b>9 artikel</b></p>
          <p>Fokus <b>Biaya &amp; Kunjungan</b></p>
        </div>
      </article>
    </div>
  </section>

  <section class="promotions" id="story" data-spec-id="section-08">
    <div class="card-pair" data-spec-id="integration-and-company-story-card-pair-14">
      <article class="promo-card">
        <div class="promo-card-body">
          <p class="section-eyebrow">Pendaftaran</p>
          <h2>Informasi Pendaftaran &amp; Persyaratan Siswa Baru</h2>
          <a href="{{ route('requirements') }}">Lihat Persyaratan ›</a>
        </div>
        <div class="promo-card-tags">
          <span>TK Alam</span><span>SD Alam</span><span>SM Alam</span><span>Inklusi</span>
        </div>
      </article>
      <article class="promo-card">
        <div class="promo-card-body">
          <p class="section-eyebrow">Profil Sekolah</p>
          <h2>Mengenal Lebih Dekat Sekolah Alam Baturraden</h2>
          <a href="/mengenal/apa-itu-sekolah-alam">Baca Profil Lengkap ›</a>
        </div>
        <div class="promo-card-tags">
          <span>Akhlak</span><span>Logika</span><span>Leadership</span><span>Bisnis</span>
        </div>
      </article>
    </div>
  </section>

  <section class="signup" id="signup" data-spec-id="section-09">
    <div class="signup-copy">
      <h2>Ingin Mengenal SABar<br>Lebih Dekat?</h2>
      <p>Dapatkan informasi seputar jadwal kunjungan &amp; kegiatan sekolah</p>
      <form data-spec-id="free-e-book-email-signup-control-15">
        <label class="sr-only" for="email">Alamat E-mail Anda</label>
        <input id="email" type="email" name="email" placeholder="Alamat E-mail Anda" required>
        <button type="submit" aria-label="Kirim permintaan informasi">›</button>
      </form>
      <p id="signup-status" role="status"></p>
    </div>
    <img class="signup-photo" src="{{ asset('assets/news/article-06.jpg') }}" alt="Kegiatan Sekolah Orang Tua SABar" width="380" height="240" loading="lazy">
  </section>
@endsection
