<aside class="admin-sidebar" id="admin-sidebar">
  <a class="admin-brand" href="{{ route('admin.dashboard') }}" aria-label="Dashboard admin SABAR">
    <img src="{{ asset('assets/logo-sabar-mark.png') }}" alt="SABAR" width="40" height="40">
    <span><strong>SABAR</strong><small>well-being ADMIN</small></span>
  </a>
  <nav aria-label="Navigasi admin">
    <a class="{{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}" href="{{ route('admin.dashboard') }}"><span>◉</span> Dashboard</a>
    <a class="{{ request()->routeIs('admin.news') ? 'is-active' : '' }}" href="{{ route('admin.news') }}"><span>▣</span> Berita</a>
    <a class="{{ request()->routeIs('admin.curriculum') ? 'is-active' : '' }}" href="{{ route('admin.curriculum') }}"><span>▤</span> Kurikulum</a>
    <a class="{{ request()->routeIs('admin.settings') ? 'is-active' : '' }}" href="{{ route('admin.settings') }}"><span>⚙</span> Pengaturan PPDB</a>
    <a class="{{ request()->routeIs('admin.applicants') ? 'is-active' : '' }}" href="{{ route('admin.applicants') }}"><span>♧</span> Data Pendaftar</a>
    <a class="{{ request()->routeIs('admin.documents') ? 'is-active' : '' }}" href="{{ route('admin.documents') }}"><span>▧</span> Persyaratan Dokumen</a>
    <a class="{{ request()->routeIs('admin.contacts') ? 'is-active' : '' }}" href="{{ route('admin.contacts') }}"><span>⌕</span> Kontak Sekolah</a>
  </nav>
</aside>
