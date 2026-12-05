@extends('layouts.app')

@section('title', $article->title.' — Kabar SABAR')
@section('page-class', 'news-page')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/news.css') }}">
@endpush

@section('content')
  <article class="news-content news-detail">
    <a class="news-more" href="{{ route('news.index') }}">‹ Back to Blog / News</a>
    <p class="news-meta">{{ $article->category ?? 'News' }} · {{ $article->published_at->format('Y-m-d') }}</p>
    <h1>{{ $article->title }}</h1>
    <img src="{{ asset($article->image_path) }}" alt="{{ $article->image_alt }}">
    <p class="news-detail-excerpt">{{ $article->excerpt }}</p>
    @if ($article->body)
      <div class="news-detail-body">{!! nl2br(e($article->body)) !!}</div>
    @else
      <p class="news-detail-note">Full article content is not available yet.</p>
    @endif
  </article>
@endsection
