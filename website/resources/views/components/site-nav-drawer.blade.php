@php($nav = \App\Support\Navigation::main())
{{-- Mobile: off-canvas drawer with exclusive accordions --}}
<div class="nav-scrim" data-drawer-scrim @if (empty($previewDrawer)) hidden @endif></div>
<aside id="mobile-nav" class="nav-drawer {{ ! empty($previewDrawer) ? 'is-open' : '' }}" aria-label="Menu utama" aria-hidden="true" data-drawer>
  <div class="nav-drawer-head">
    <span class="nav-drawer-title">Menu</span>
    <button type="button" class="nav-drawer-close" aria-label="Tutup menu" data-drawer-close>×</button>
  </div>
  <div class="nav-drawer-body">
    <ul class="drawer-list">
      @foreach ($nav as $item)
        @if (! $item['group'])
          <li>
            <a class="drawer-link {{ $item['is_active'] ? 'is-active' : '' }}" href="{{ $item['href'] }}"
               @if ($item['is_active']) aria-current="page" @endif>{{ $item['label'] }}</a>
          </li>
        @else
          <li class="drawer-group" data-drawer-group>
            @php($drawerOpen = ! empty($previewDrawer) && strcasecmp($previewDrawer, $item['label']) === 0)
            <button type="button" class="drawer-trigger {{ $item['is_active'] ? 'is-active' : '' }}"
                    aria-expanded="{{ $drawerOpen ? 'true' : 'false' }}"
                    aria-controls="{{ $item['panel_id'] }}-drawer"
                    data-drawer-trigger>
              <span>{{ $item['label'] }}</span>
              <span class="nav-chevron" aria-hidden="true"></span>
            </button>
            <div id="{{ $item['panel_id'] }}-drawer" class="drawer-panel" @if (! $drawerOpen) hidden @endif>
              @if (isset($item['hub']))
                <a class="drawer-hub" href="{{ $item['hub']['href'] }}">{{ $item['hub']['label'] }} <span aria-hidden="true">›</span></a>
              @endif

              @foreach (collect($item['columns'] ?? []) as $column)
                <details class="drawer-subgroup">
                  <summary>{{ $column['title'] }}</summary>
                  <ul>
                    @foreach ($column['links'] as $link)
                      <li><a href="{{ $link['href'] }}" @if ($link['is_active']) aria-current="page" @endif>{{ $link['label'] }}</a></li>
                    @endforeach
                    @if (isset($column['note']))
                      <li><a href="{{ $column['note']['href'] }}">{{ $column['note']['label'] }}</a></li>
                    @endif
                  </ul>
                </details>
              @endforeach

              @foreach (collect($item['tabs'] ?? []) as $tab)
                <details class="drawer-subgroup">
                  <summary>{{ $tab['title'] }}</summary>
                  <ul>
                    @foreach ($tab['links'] as $link)
                      <li><a href="{{ $link['href'] }}" @if ($link['is_active']) aria-current="page" @endif>{{ $link['label'] }}</a></li>
                    @endforeach
                  </ul>
                </details>
              @endforeach

              @if (isset($item['links']))
                <ul class="drawer-links">
                  @foreach ($item['links'] as $link)
                    <li>
                      <a href="{{ $link['href'] }}" @if ($link['is_active']) aria-current="page" @endif>
                        {{ $link['label'] }}
                        @if (! empty($link['note']))<small>{{ $link['note'] }}</small>@endif
                      </a>
                    </li>
                  @endforeach
                </ul>
              @endif

              <a class="drawer-section-link" href="{{ $item['href'] }}">Buka {{ $item['label'] }} <span aria-hidden="true">›</span></a>
            </div>
          </li>
        @endif
      @endforeach
    </ul>
  </div>
</aside>
