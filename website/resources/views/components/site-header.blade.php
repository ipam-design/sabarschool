<header class="site-header" data-spec-id="site-brand-and-navigation-01">
  <a class="brand" href="{{ route('home') }}" aria-label="Beranda SABar">
    <img class="brand-logo" src="{{ asset('assets/sabar-logo.jpg') }}" alt="" width="34" height="34">
    <span class="brand-text">SABar<span>.</span></span>
  </a>
  <nav id="primary-nav" class="site-nav" aria-label="Navigasi utama">
    <a href="{{ route('home') }}" @class(['is-active' => request()->routeIs('home')])>Beranda</a>
    <a href="{{ route('curriculum') }}" @class(['is-active' => request()->routeIs('curriculum')])>Kurikulum</a>
    <a href="{{ route('requirements') }}" @class(['is-active' => request()->routeIs('requirements')])>Persyaratan</a>
    <a href="{{ route('articles.index') }}" @class(['is-active' => request()->routeIs('articles.*')])>Artikel</a>
    <a href="{{ route('news.index') }}" @class(['is-active' => request()->routeIs('news.*')])>Kabar</a>
    <a href="{{ route('contact') }}" @class(['is-active' => request()->routeIs('contact')])>Kontak</a>
  </nav>
  <div class="header-actions">
    <button type="button" class="theme-toggle" id="theme-toggle" aria-label="Ganti tema terang atau gelap" aria-pressed="false">
      <span class="theme-icon-sun" aria-hidden="true">
        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/></svg>
      </span>
      <span class="theme-icon-moon" aria-hidden="true">
        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
      </span>
    </button>
    <a class="header-cta" href="{{ route('spmb.kunjungan') }}">Kunjungan</a>
    <button type="button" class="nav-toggle" aria-expanded="false" aria-controls="primary-nav" aria-label="Buka menu navigasi">
      <span class="nav-toggle-bars" aria-hidden="true"><span></span><span></span><span></span></span>
      <span class="nav-toggle-label">Menu</span>
    </button>
  </div>
</header>
