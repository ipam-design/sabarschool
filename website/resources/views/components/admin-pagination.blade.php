@if ($paginator->hasPages())
  <nav class="admin-pagination" aria-label="Pagination berita">
    @if ($paginator->onFirstPage())
      <span aria-hidden="true">←</span>
    @else
      <a href="{{ $paginator->previousPageUrl() }}" aria-label="Halaman sebelumnya">←</a>
    @endif
    @foreach ($elements as $element)
      @if (is_string($element))
        <span class="pagination-ellipsis">{{ $element }}</span>
      @endif
      @if (is_array($element))
        @foreach ($element as $page => $url)
          @if ($page == $paginator->currentPage())
            <span class="is-current" aria-current="page">{{ $page }}</span>
          @else
            <a href="{{ $url }}">{{ $page }}</a>
          @endif
        @endforeach
      @endif
    @endforeach
    @if ($paginator->hasMorePages())
      <a href="{{ $paginator->nextPageUrl() }}" aria-label="Halaman berikutnya">→</a>
    @else
      <span aria-hidden="true">→</span>
    @endif
  </nav>
@endif
