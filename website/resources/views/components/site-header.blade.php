@php($nav = \App\Support\Navigation::main())
<header class="site-header" data-spec-id="site-brand-and-navigation-01" data-nav>
  <a class="brand" href="{{ url('/') }}" aria-label="Beranda SABar">
    <img class="brand-logo" src="{{ asset('assets/logo-sabar-mark.png') }}" alt="" width="40" height="40">
    <span class="brand-stack">
      <span class="brand-text">SABAR</span>
      <span class="brand-sub">Wellbeing school</span>
    </span>
  </a>

  <nav id="primary-nav" class="site-nav" aria-label="Navigasi utama" data-nav-root>
    <ul class="nav-list">
      @foreach ($nav as $item)
        @if (! $item['group'])
          <li class="nav-item">
            <a class="nav-link {{ $item['is_active'] ? 'is-active' : '' }}"
               href="{{ $item['href'] }}"
               @if ($item['is_active']) aria-current="page" @endif>{{ $item['label'] }}</a>
          </li>
        @else
          <li class="nav-item nav-item--group {{ $item['is_active'] ? 'is-active' : '' }} {{ ! empty($item['force_open']) ? 'is-open' : '' }}" data-nav-group>
            <button type="button"
                    class="nav-link nav-trigger"
                    aria-expanded="{{ ! empty($item['force_open']) ? 'true' : 'false' }}"
                    aria-controls="{{ $item['panel_id'] }}"
                    data-nav-trigger>
              <span>{{ $item['label'] }}</span>
              <span class="nav-chevron" aria-hidden="true"></span>
            </button>

            <div id="{{ $item['panel_id'] }}"
                 class="nav-panel nav-panel--{{ $item['pattern'] }}"
                 data-nav-panel
                 @if ($item['pattern'] === 'mega-tabbed') data-nav-tabs @endif
                 @if (! empty($item['force_open'])) style="display:block" @else hidden @endif>
              <div class="nav-panel-inner">
                <button type="button" class="nav-panel-close" aria-label="Tutup menu {{ $item['label'] }}" data-nav-close>×</button>
                @if (isset($item['hub']))
                  <div class="nav-panel-head">
                    <a class="nav-hub {{ $item['hub']['is_active'] ? 'is-active' : '' }}"
                       href="{{ $item['hub']['href'] }}">
                      {{ $item['hub']['label'] }}
                      <span aria-hidden="true">›</span>
                    </a>
                    <a class="nav-panel-direct" href="{{ $item['href'] }}">{{ $item['label'] }}</a>
                  </div>
                @endif

                @if ($item['pattern'] === 'mega-tabbed')
                  <div class="nav-tabbar" role="tablist" aria-label="Kategori {{ $item['label'] }}">
                    @foreach ($item['tabs'] as $tabIndex => $tab)
                      <button type="button"
                              role="tab"
                              id="{{ $tab['id'] }}-tab"
                              class="nav-tab {{ $tabIndex === 0 ? 'is-selected' : '' }} {{ $tab['is_active'] ? 'has-active' : '' }}"
                              aria-selected="{{ $tabIndex === 0 ? 'true' : 'false' }}"
                              aria-controls="{{ $tab['id'] }}"
                              tabindex="{{ $tabIndex === 0 ? '0' : '-1' }}"
                              data-nav-tab>{{ $tab['title'] }}</button>
                    @endforeach
                  </div>
                  <div class="nav-tabpanels">
                    @foreach ($item['tabs'] as $tabIndex => $tab)
                      <div id="{{ $tab['id'] }}"
                           class="nav-tabpanel"
                           role="tabpanel"
                           aria-labelledby="{{ $tab['id'] }}-tab"
                           @if ($tabIndex !== 0) hidden @endif
                           data-nav-tabpanel>
                        <ul class="nav-links">
                          @foreach ($tab['links'] as $link)
                            <li>
                              <a class="nav-sublink {{ $link['is_active'] ? 'is-active' : '' }}"
                                 href="{{ $link['href'] }}"
                                 @if ($link['is_active']) aria-current="page" @endif>
                                {{ $link['label'] }}
                                @if (! empty($link['note']))<small>{{ $link['note'] }}</small>@endif
                              </a>
                            </li>
                          @endforeach
                        </ul>
                      </div>
                    @endforeach
                  </div>
                @elseif (isset($item['columns']))
                  <div class="nav-columns" style="--nav-cols: {{ count($item['columns']) }}">
                    @foreach ($item['columns'] as $column)
                      <div class="nav-column">
                        <p class="nav-column-title">{{ $column['title'] }}</p>
                        <ul class="nav-links">
                          @foreach ($column['links'] as $link)
                            <li>
                              <a class="nav-sublink {{ $link['is_active'] ? 'is-active' : '' }}"
                                 href="{{ $link['href'] }}"
                                 @if ($link['is_active']) aria-current="page" @endif>{{ $link['label'] }}</a>
                            </li>
                          @endforeach
                        </ul>
                        @if (isset($column['note']))
                          <a class="nav-feature {{ $column['note']['is_active'] ? 'is-active' : '' }}"
                             href="{{ $column['note']['href'] }}">
                            <span class="nav-feature-label">Profil Lulusan</span>
                            <span class="nav-feature-title">{{ $column['note']['label'] }}</span>
                          </a>
                        @endif
                      </div>
                    @endforeach
                  </div>
                @elseif (isset($item['link_columns']))
                  <div class="nav-columns nav-columns--compact" style="--nav-cols: {{ count($item['link_columns']) }}">
                    @foreach ($item['link_columns'] as $columnLinks)
                      <div class="nav-column">
                        <ul class="nav-links">
                          @foreach ($columnLinks as $link)
                            <li>
                              <a class="nav-sublink {{ $link['is_active'] ? 'is-active' : '' }}"
                                 href="{{ $link['href'] }}"
                                 @if ($link['is_active']) aria-current="page" @endif>
                                {{ $link['label'] }}
                                @if (! empty($link['note']))<small>{{ $link['note'] }}</small>@endif
                              </a>
                            </li>
                          @endforeach
                        </ul>
                      </div>
                    @endforeach
                  </div>
                @endif
              </div>
            </div>
          </li>
        @endif
      @endforeach
    </ul>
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
    @if (session()->has('ppdb_account_id'))
      <a class="header-cta" href="{{ route('ppdb.account') }}">Akun saya</a>
      <form method="post" action="{{ route('ppdb.logout') }}" style="display:inline">
        @csrf
        <button type="submit" class="header-cta">Keluar</button>
      </form>
    @elseif (request()->routeIs('ppdb.*'))
      <a class="header-cta" href="{{ route('ppdb.login') }}">Masuk</a>
      <a class="header-cta-primary" href="{{ route('ppdb.account.register') }}">Daftar Sekarang</a>
    @else
      <a class="header-cta" href="{{ route('ppdb.login') }}">Masuk</a>
      <a class="header-cta-primary" href="{{ route('ppdb.create') }}">Daftar Sekarang</a>
    @endif
    <button type="button" class="nav-toggle" aria-expanded="false" aria-controls="mobile-nav" aria-label="Buka menu navigasi" data-drawer-open>
      <span class="nav-toggle-bars" aria-hidden="true"><span></span><span></span><span></span></span>
      <span class="nav-toggle-label">Menu</span>
    </button>
  </div>
</header>
