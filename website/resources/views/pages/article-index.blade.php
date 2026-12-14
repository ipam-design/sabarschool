@extends('layouts.app')

@section('title', ($activeType !== '' ? $activeType . ' — ' : '') . 'Artikel — Sekolah Alam Baturraden')
@section('page-class', 'article-page')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/article.css') }}">
@endpush

@section('content')
  <div class="wp-shell">
    <header class="wp-archive-header">
      <div>
        <h1>{{ $activeType !== '' ? $activeType : 'Artikel & Panduan SABar' }}</h1>
        <p>
          Menampilkan {{ $articles->total() }} artikel
          @if ($searchQuery !== '')
            untuk kata kunci “{{ $searchQuery }}”
          @endif
        </p>
      </div>
      <form class="wp-search-form" action="{{ route('articles.index') }}" method="get">
        @if ($activeType !== '')
          <input type="hidden" name="type" value="{{ $activeType }}">
        @endif
        <input type="search" name="q" value="{{ $searchQuery }}" placeholder="Cari artikel..." aria-label="Cari artikel">
        <button type="submit">Cari</button>
      </form>
    </header>

    <nav class="wp-filter-pills" aria-label="Filter kategori artikel">
      <a class="wp-filter-pill {{ $activeType === '' ? 'is-active' : '' }}" href="{{ route('articles.index') }}">
        Semua ({{ $totalCount }})
      </a>
      @foreach ($categories as $category => $count)
        <a
          class="wp-filter-pill {{ strcasecmp($activeType, $category) === 0 ? 'is-active' : '' }}"
          href="{{ route('articles.index', ['type' => $category]) }}"
        >
          {{ $category }} ({{ $count }})
        </a>
      @endforeach
    </nav>

    <div class="wp-archive-grid">
      @forelse ($articles as $article)
        <article class="wp-card">
          @if (! empty($article['image']))
            <a class="wp-card-thumb" href="{{ $article['url'] }}">
              <img src="{{ $article['image'] }}" alt="{{ $article['image_alt'] }}" loading="lazy">
            </a>
          @endif
          <div class="wp-card-meta">
            <a class="wp-badge" href="{{ route('articles.index', ['type' => $article['type']]) }}">{{ $article['type'] }}</a>
            <span>{{ $article['reading_minutes'] }} mnt baca</span>
          </div>
          <h2><a href="{{ $article['url'] }}">{{ $article['headline'] }}</a></h2>
          <p class="wp-card-excerpt">{{ $article['excerpt'] }}</p>
          <a class="wp-card-more" href="{{ $article['url'] }}">Baca Selengkapnya ›</a>
        </article>
      @empty
        <div class="wp-empty-state">
          <p>Tidak ada artikel yang cocok dengan filter atau kata kunci saat ini.</p>
          <a class="pill" href="{{ route('articles.index') }}">Tampilkan Semua Artikel <span>›</span></a>
        </div>
      @endforelse
    </div>

    @if ($articles->hasPages())
      <nav class="wp-pagination" aria-label="Halaman artikel">
        @if ($articles->previousPageUrl())
          <a href="{{ $articles->previousPageUrl() }}">‹ Sebelumnya</a>
        @else
          <span class="is-disabled" aria-disabled="true">‹ Sebelumnya</span>
        @endif

        <span>Halaman {{ $articles->currentPage() }} dari {{ $articles->lastPage() }}</span>

        @if ($articles->nextPageUrl())
          <a href="{{ $articles->nextPageUrl() }}">Berikutnya ›</a>
        @else
          <span class="is-disabled" aria-disabled="true">Berikutnya ›</span>
        @endif
      </nav>
    @endif
  </div>
@endsection
