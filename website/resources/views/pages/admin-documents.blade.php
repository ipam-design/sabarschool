@extends('layouts.admin')

@section('title', 'Persyaratan Dokumen')
@section('admin-title', 'Persyaratan Dokumen')

@section('content')
  <div class="admin-documents-page">
    <form class="admin-documents-toolbar" action="{{ route('admin.documents') }}" method="GET">
      <label class="admin-document-search"><span aria-hidden="true">⌕</span><span class="sr-only">Cari dokumen</span><input name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Cari nomor pendaftaran atau nama..."></label>
      <label class="admin-filter"><span class="sr-only">Status kelengkapan</span><select name="status"><option value="all">Semua Status</option><option value="complete" @selected(($filters['status'] ?? 'all') === 'complete')>Lengkap</option><option value="incomplete" @selected(($filters['status'] ?? '') === 'incomplete')>Belum Lengkap</option></select></label>
      <button class="admin-filter-submit" type="submit">Terapkan</button>
      <span class="admin-folder-path">▣ Folder Server: /uploads/[Nomor_Pendaftaran]/</span>
    </form>

    <section class="admin-documents-card" aria-labelledby="documents-title">
      <h2 id="documents-title" class="sr-only">Daftar persyaratan dokumen</h2>
      <div class="admin-documents-table-wrap"><table class="admin-documents-table"><thead><tr><th>Folder Pendaftaran</th><th>Nama Pendaftar</th><th>Dokumen Diunggah</th><th>Status Kelengkapan</th><th>Aksi</th></tr></thead><tbody>
      @forelse($folders as $folder)
        <tr><td data-label="Folder Pendaftaran"><code>{{ $folder->folder }}</code></td><td data-label="Nama Pendaftar">{{ $folder->name }}</td><td data-label="Dokumen Diunggah"><div class="document-list">@foreach($folder->documents as $document)<span>{{ $document->document_type }}</span>@endforeach <small>({{ $folder->documents->count() }}/{{ $folder->documents->count() }})</small></div></td><td data-label="Status Kelengkapan"><span class="document-status {{ $folder->complete ? 'is-complete' : 'is-incomplete' }}">{{ $folder->complete ? 'Lengkap' : 'Belum Lengkap' }}</span></td><td data-label="Aksi" class="document-actions"><a href="#">Buka Folder</a><a href="#">Lihat</a></td></tr>
      @empty
        <tr><td colspan="5" class="news-empty">Belum ada dokumen pendaftar.</td></tr>
      @endforelse
      </tbody></table></div>
      <div class="admin-documents-pagination"><span>Menampilkan {{ $folders->firstItem() ?: 0 }}-{{ $folders->lastItem() ?: 0 }} dari {{ $folders->total() }} folder pendaftaran</span>{{ $folders->onEachSide(1)->links('components.admin-pagination') }}</div>
    </section>
  </div>
@endsection

@push('scripts')
<script>document.querySelector('[data-admin-menu]')?.addEventListener('click',()=>document.querySelector('.admin-sidebar')?.classList.toggle('is-open'));</script>
@endpush
