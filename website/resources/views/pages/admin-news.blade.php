@extends('layouts.admin')

@section('title', 'Berita')
@section('admin-title', 'Berita')

@section('content')
  <div class="admin-news-page">
    <div class="admin-news-toolbar">
      <form class="admin-news-search" action="{{ route('admin.news') }}" method="GET" role="search">
        <label class="sr-only" for="news-search">Cari berita</label>
        <span aria-hidden="true">⌕</span>
        <input id="news-search" name="search" type="search" value="{{ $search }}" placeholder="Cari berita...">
      </form>
      <a class="admin-add-button" href="#"><span aria-hidden="true">＋</span> Tambah Berita</a>
    </div>

    <section class="admin-news-table-card" aria-labelledby="news-table-title">
      <h2 id="news-table-title" class="sr-only">Daftar berita</h2>
      <div class="admin-news-table-wrap">
        <table class="admin-news-table">
          <thead>
            <tr>
              <th scope="col">No.</th>
              <th scope="col">Judul Berita</th>
              <th scope="col">Kategori</th>
              <th scope="col">Tanggal Rilis</th>
              <th scope="col">Status</th>
              <th scope="col">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($articles as $article)
              <tr>
                <td data-label="No.">{{ $articles->firstItem() + $loop->index }}</td>
                <td data-label="Judul Berita" class="news-title">{{ $article->title }}</td>
                <td data-label="Kategori">{{ $article->category ?: 'Artikel' }}</td>
                <td data-label="Tanggal Rilis">{{ $article->published_at?->translatedFormat('d M Y') ?: $article->created_at->translatedFormat('d M Y') }}</td>
                <td data-label="Status"><span class="news-status {{ $article->published_at?->isPast() ? 'is-published' : 'is-draft' }}">{{ $article->published_at?->isPast() ? 'Dipublikasikan' : 'Draft' }}</span></td>
                <td data-label="Aksi" class="news-actions"><a href="#">Edit</a><a href="#">Hapus</a></td>
              </tr>
            @empty
              <tr><td class="news-empty" colspan="6">Belum ada berita yang sesuai.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
      <div class="admin-news-pagination">
        <span>Menampilkan {{ $articles->firstItem() ?: 0 }}-{{ $articles->lastItem() ?: 0 }} dari {{ $articles->total() }} berita</span>
        {{ $articles->onEachSide(1)->links('components.admin-pagination') }}
      </div>
    </section>
  </div>
@endsection

@push('scripts')
<script>document.querySelector('[data-admin-menu]')?.addEventListener('click',()=>document.querySelector('.admin-sidebar')?.classList.toggle('is-open'));</script>
@endpush
