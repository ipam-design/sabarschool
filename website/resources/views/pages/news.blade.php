@extends('layouts.app')

@section('title', 'Kabar SABAR — Edukids')
@section('page-class', 'news-page')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/news.css') }}">
@endpush

@section('content')
  <div class="news-content">
    <header class="news-heading"><h1>Blog / News</h1><p>Kabar SABAR · Stories, ideas, and updates</p></header>

    @if ($featured)
      <article class="news-featured">
        <a href="{{ route('news.show', $featured) }}" class="news-featured-image"><img src="{{ asset($featured->image_path) }}" alt="{{ $featured->image_alt }}"></a>
        <div class="news-featured-copy">
          <p class="news-meta">{{ $featured->category ?? 'News' }} · {{ $featured->published_at->format('Y-m-d') }}</p>
          <h2>{{ $featured->title }}</h2>
          <p>{{ $featured->excerpt }}</p>
          <a class="pill" href="{{ route('news.show', $featured) }}">Read More <span>›</span></a>
        </div>
      </article>
    @endif

    <div class="news-columns">
      <div class="news-main">
        <h2 class="news-section-title">Latest stories</h2>
        <div class="news-grid">
          @forelse ($articles as $article)
            <article class="news-card">
              <a href="{{ route('news.show', $article) }}" class="news-card-image"><img src="{{ asset($article->image_path) }}" alt="{{ $article->image_alt }}" loading="lazy"></a>
              <p class="news-date">{{ $article->published_at->format('Y-m-d') }}</p>
              <h3><a href="{{ route('news.show', $article) }}">{{ $article->title }}</a></h3>
              <p class="news-excerpt">{{ $article->excerpt }}</p>
              <a class="news-more" href="{{ route('news.show', $article) }}">Read More ›</a>
            </article>
          @empty
            <p>No news articles are available yet.</p>
          @endforelse
        </div>
      </div>
      <aside class="news-sidebar" aria-label="News sidebar">
        <h2 class="news-section-title">Explore</h2>
        @if ($upper = $banners->get('upper'))
          <a class="news-banner news-banner-upper" href="{{ $upper->link_url ?? '#' }}" aria-label="{{ $upper->image_alt }}"><img src="{{ asset($upper->image_path) }}" alt="{{ $upper->image_alt }}" loading="lazy"></a>
        @endif
        <section class="recent-posts"><h2>Recent Posts</h2><ol>
          @foreach ($recentPosts as $post)
            <li><a href="{{ route('news.show', $post) }}">{{ $post->title }}</a></li>
          @endforeach
        </ol></section>
        @if ($lower = $banners->get('lower'))
          <a class="news-banner news-banner-lower" href="{{ $lower->link_url ?? '#' }}" aria-label="{{ $lower->image_alt }}"><img src="{{ asset($lower->image_path) }}" alt="{{ $lower->image_alt }}" loading="lazy"></a>
        @endif
      </aside>
    </div>

    <div class="news-placeholder" role="status" aria-label="Article listing summary">
      @if ($articles->total() > 0)
        Showing {{ $articles->firstItem() }}–{{ $articles->lastItem() }} of {{ $articles->total() }} stories
      @else
        Showing 0 of 0 stories
      @endif
    </div>
    <nav class="news-pagination" aria-label="Article pages">
      @if ($articles->previousPageUrl()) <a href="{{ $articles->previousPageUrl() }}">‹ Previous</a> @else <span aria-disabled="true">‹ Previous</span> @endif
      @if ($articles->nextPageUrl()) <a href="{{ $articles->nextPageUrl() }}">Next ›</a> @else <span aria-disabled="true">Next ›</span> @endif
    </nav>
  </div>
@endsection
