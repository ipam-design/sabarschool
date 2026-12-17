<header class="admin-header">
  <div class="admin-header-title">
    <button class="admin-menu-toggle" type="button" aria-label="Buka menu admin" data-admin-menu>☰</button>
    <div>
      <h1>@yield('admin-title', 'Dashboard Admin')</h1>
      <p>Beranda / Menu Aktif <span>•</span> Sub-nav</p>
    </div>
  </div>
  <div class="admin-user">
    <span class="admin-avatar" aria-hidden="true">◯</span>
    <div><strong>Admin TOPKIDS</strong><small>User Profile / Admin Role</small></div>
    <form action="{{ route('admin.logout') }}" method="POST" class="admin-logout">
      @csrf
      <button type="submit">Keluar</button>
    </form>
  </div>
</header>
