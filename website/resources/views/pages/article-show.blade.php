@extends('layouts.app')

@section('title', $article['headline'] . ' — Sekolah Alam Baturraden')
@section('page-class', 'article-page')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/article.css') }}">
@endpush

@section('content')
  <div class="wp-shell">
    <nav class="wp-breadcrumb" aria-label="Breadcrumb">
      <a href="{{ route('home') }}">Beranda</a>
      <span aria-hidden="true">›</span>
      <a href="{{ route('articles.index') }}">Artikel</a>
      <span aria-hidden="true">›</span>
      <a href="{{ route('articles.index', ['type' => $article['type']]) }}">{{ $article['type'] }}</a>
    </nav>

    <div class="wp-layout">
      <article class="wp-post">
        <header class="wp-post-header">
          <div class="wp-meta-row">
            <a class="wp-badge" href="{{ route('articles.index', ['type' => $article['type']]) }}">{{ $article['type'] }}</a>
            @if ($article['rewritten'])
              <span>Diperbarui {{ $article['rewritten'] }}</span>
            @endif
            <span>{{ $article['reading_minutes'] }} menit baca</span>
          </div>
          <h1>{{ $article['headline'] }}</h1>
        </header>

        @if (! empty($article['image']))
          <figure class="wp-featured-image">
            <img src="{{ $article['image'] }}" alt="{{ $article['image_alt'] }}" loading="eager">
          </figure>
        @endif

        <div class="wp-prose">
          {!! $article['html'] !!}
        </div>

        @if ($neighbors['prev'] || $neighbors['next'])
          <nav class="wp-post-nav" aria-label="Navigasi artikel">
            @if ($neighbors['prev'])
              <a class="wp-post-nav-link" href="{{ $neighbors['prev']['url'] }}">
                <small>‹ Artikel Sebelumnya</small>
                <span>{{ $neighbors['prev']['headline'] }}</span>
              </a>
            @else
              <div></div>
            @endif

            @if ($neighbors['next'])
              <a class="wp-post-nav-link is-next" href="{{ $neighbors['next']['url'] }}">
                <small>Artikel Berikutnya ›</small>
                <span>{{ $neighbors['next']['headline'] }}</span>
              </a>
            @endif
          </nav>
        @endif
      </article>

      <aside class="wp-sidebar" aria-label="Sidebar artikel">
        <section class="wp-widget">
          <h2>Cari Artikel</h2>
          <form class="wp-search-form" action="{{ route('articles.index') }}" method="get">
            <input type="search" name="q" placeholder="Cari topik..." aria-label="Cari artikel">
            <button type="submit">Cari</button>
          </form>
        </section>

        @if ($related->isNotEmpty())
          <section class="wp-widget wp-widget-dark">
            <h2>Artikel Terkait</h2>
            <ul class="wp-widget-list">
              @foreach ($related as $item)
                <li>
                  <a href="{{ $item['url'] }}">{{ $item['headline'] }}</a>
                </li>
              @endforeach
            </ul>
          </section>
        @endif

        <section class="wp-widget">
          <h2>Kategori</h2>
          <ul class="wp-widget-list">
            @foreach ($categories as $category => $count)
              <li>
                <a href="{{ route('articles.index', ['type' => $category]) }}">
                  <span>{{ $category }}</span>
                  <span class="wp-widget-count">{{ $count }}</span>
                </a>
              </li>
            @endforeach
          </ul>
        </section>

        <section class="wp-widget wp-cta-widget">
          <h2>Kunjungi Sekolah Alam Baturraden</h2>
          <p>Ingin melihat langsung suasana belajar dan berdiskusi dengan tim kami? Jadwalkan kunjungan Anda.</p>
          <a class="pill" href="{{ route('contact') }}">Jadwalkan Kunjungan <span>›</span></a>
        </section>
      </aside>
    </div>
  </div>
@endsection
