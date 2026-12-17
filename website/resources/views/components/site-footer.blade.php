<footer id="footer" data-spec-id="section-10">
  <div class="footer-grid" data-spec-id="footer-links-and-contact-groups-16">
    <div class="footer-brand">
      <a class="footer-brand-pill" href="{{ route('home') }}" aria-label="Beranda Sekolah Alam Baturraden">
        <img class="footer-brand-logo" src="{{ asset('assets/logo-sabar-official.png') }}" alt="Sekolah Alam Baturraden" width="148" height="74">
      </a>
      <p>Sekolah Alam Baturraden — tumbuh bersama alam, berakhlak, dan mandiri.</p>
      <address>
        <a href="mailto:supports@sabar.sch.ac.id">✉ supports@sabar.sch.ac.id</a>
        <a href="tel:2705550117">☏ (270) 555-0117</a>
      </address>
    </div>
    <nav aria-label="Program">
      <h3>Program</h3>
      <a href="{{ route('curriculum') }}">Kurikulum</a>
      <a href="{{ route('requirements') }}">Persyaratan</a>
      <a href="{{ route('articles.index', ['type' => 'cara-belajar']) }}">Cara Belajar</a>
      <a href="{{ route('articles.index', ['type' => 'Program']) }}">Program Unggulan</a>
    </nav>
    <nav aria-label="Informasi">
      <h3>Informasi</h3>
      <a href="{{ route('articles.index', ['type' => 'mengenal']) }}">Mengenal SABar</a>
      <a href="{{ route('articles.index', ['type' => 'Unit & Jenjang']) }}">Unit &amp; Jenjang</a>
      <a href="{{ route('articles.index', ['type' => 'Wali murid & PPDB']) }}">Wali Murid &amp; PPDB</a>
      <a href="{{ route('spmb.kunjungan') }}">Jadwalkan Kunjungan</a>
    </nav>
    <nav aria-label="Publikasi">
      <h3>Publikasi</h3>
      <a href="{{ route('articles.index') }}">Semua Artikel</a>
      <a href="{{ route('news.index') }}">Blog / Kabar SABar</a>
      <a href="{{ route('articles.index', ['type' => 'Kurikulum']) }}">Panduan Kurikulum</a>
    </nav>
    <nav aria-label="Bantuan">
      <h3>Butuh Bantuan?</h3>
      <a href="/spmb/faq">FAQ</a>
      <a href="{{ route('contact') }}">Hubungi Kami</a>
      <a href="/spmb/biaya">Informasi Biaya</a>
    </nav>
  </div>
  <div class="footer-bottom">
    <span>Sekolah Alam Baturraden</span>
    <span>All rights reserved &copy; {{ date('Y') }}</span>
    <span aria-label="Social media">▣ &nbsp; ♥ &nbsp; f &nbsp; ▣ &nbsp; ☁</span>
  </div>
</footer>
