@extends('layouts.admin')

@section('title', 'Data Pendaftar')
@section('admin-title', 'Data Pendaftar')

@section('content')
  <div class="admin-applicants-page">
    <form class="admin-applicants-toolbar" action="{{ route('admin.applicants') }}" method="GET">
      <label class="admin-applicant-search"><span aria-hidden="true">⌕</span><span class="sr-only">Cari calon</span><input name="search" type="search" value="{{ $filters['search'] ?? '' }}" placeholder="Cari nama atau no. pendaftaran..."></label>
      <label class="admin-filter"><span class="sr-only">Jenjang</span><select name="jenjang"><option value="">Jenjang: Semua</option>@foreach($levels as $level)<option value="{{ $level }}" @selected(($filters['jenjang'] ?? '') === $level)>{{ $level }}</option>@endforeach</select></label>
      <label class="admin-filter"><span class="sr-only">Status</span><select name="status"><option value="">Status: Semua</option>@foreach($statuses as $status)<option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ $status }}</option>@endforeach</select></label>
      <button class="admin-filter-submit" type="submit">Terapkan</button>
      <a class="admin-export-button" href="{{ route('admin.applicants.export', request()->query()) }}">Export CSV</a>
      <span class="admin-export-or">or</span>
      <a class="admin-export-button" href="{{ route('admin.applicants.export', request()->query()) }}">Unduh Data</a>
    </form>

    <section class="admin-applicants-card" aria-labelledby="applicants-title">
      <h2 id="applicants-title" class="sr-only">Data calon pendaftar</h2>
      <div class="admin-applicants-table-wrap"><table class="admin-applicants-table">
        <thead><tr><th>No. Pendaftaran</th><th>Nama Lengkap</th><th>Jenjang</th><th>Tanggal Daftar</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
          @forelse($applicants as $applicant)
            <tr><td data-label="No. Pendaftaran">{{ $applicant->no_pendaftaran }}</td><td data-label="Nama Lengkap">{{ $applicant->nama_lengkap }}</td><td data-label="Jenjang">{{ $applicant->jenjang }}</td><td data-label="Tanggal Daftar">{{ $applicant->created_at ? \Illuminate\Support\Carbon::parse($applicant->created_at)->format('d M Y') : '' }}</td><td data-label="Status"><span class="applicant-status">{{ $applicant->status_pendaftaran }}</span></td><td data-label="Aksi"><a class="applicant-detail" href="{{ route('admin.applicants.show', $applicant->id) }}">Detail</a></td></tr>
          @empty
            <tr><td class="news-empty" colspan="6">Belum ada data pendaftar.</td></tr>
          @endforelse
        </tbody>
      </table></div>
      <div class="admin-applicants-pagination"><span>Menampilkan {{ $applicants->firstItem() ?: 0 }}-{{ $applicants->lastItem() ?: 0 }} dari {{ $applicants->total() }} data pendaftar</span>{{ $applicants->onEachSide(1)->links('components.admin-pagination') }}</div>
    </section>
  </div>
@endsection

@push('scripts')
<script>document.querySelector('[data-admin-menu]')?.addEventListener('click',()=>document.querySelector('.admin-sidebar')?.classList.toggle('is-open'));</script>
@endpush
