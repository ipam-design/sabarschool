@extends('layouts.admin')

@section('title', 'Kurikulum')
@section('admin-title', 'Kurikulum')

@section('content')
  <div class="admin-curriculum-page">
    <div class="admin-curriculum-toolbar">
      <h2>Edit Halaman Kurikulum</h2>
      <a class="admin-secondary-button" href="{{ route('curriculum') }}" target="_blank" rel="noopener">Lihat Halaman Utama</a>
    </div>

    @if (session('status'))
      <div class="admin-alert admin-alert--success" role="status"><span>✓</span><p>{{ session('status') }}</p></div>
    @endif
    @if ($errors->any())
      <div class="admin-alert admin-alert--error" role="alert"><span>!</span><p>{{ $errors->first() }}</p></div>
    @endif

    <form class="admin-curriculum-card" action="{{ route('admin.curriculum.update') }}" method="POST">
      @csrf
      @method('PUT')
      <div class="admin-form-field">
        <label for="curriculum-title">Judul Halaman</label>
        <input id="curriculum-title" name="title" type="text" value="{{ old('title', $curriculum->title) }}" required>
      </div>

      <div class="admin-form-field admin-editor-field">
        <label for="curriculum-content">Konten Kurikulum (HTML Editor)</label>
        <div class="admin-editor-toolbar" role="toolbar" aria-label="Toolbar editor konten">
          <button type="button" data-editor-command="bold"><strong>B</strong></button><button type="button" data-editor-command="italic"><em>I</em></button><button type="button" data-editor-command="underline"><u>U</u></button><button type="button" data-editor-command="strikeThrough"><s>S</s></button>
          <span></span><button type="button" data-editor-command="formatBlock" data-editor-value="H1">H1</button><button type="button" data-editor-command="formatBlock" data-editor-value="H2">H2</button><button type="button" data-editor-command="formatBlock" data-editor-value="H3">H3</button>
          <span></span><button type="button" data-editor-command="insertUnorderedList">☷</button><button type="button" data-editor-command="insertOrderedList">☷</button>
          <span></span><button type="button" data-editor-command="justifyLeft">≡</button><button type="button" data-editor-command="justifyCenter">≡</button><button type="button" data-editor-command="justifyRight">≡</button>
          <span></span><button type="button" data-editor-command="createLink">↗</button><button type="button" data-editor-command="insertImage">▧</button><button type="button" data-editor-command="insertTable">▦</button>
          <button type="button" class="admin-code-button" data-editor-code>&lt;/&gt; HTML / Code</button>
        </div>
        <div id="curriculum-editor" class="admin-editor" contenteditable="true" role="textbox" aria-multiline="true">{!! old('content', $curriculum->content) !!}</div>
        <textarea id="curriculum-content" name="content" hidden required>{{ old('content', $curriculum->content) }}</textarea>
      </div>

      <label class="admin-publish-toggle"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $curriculum->is_published))> Publikasikan perubahan ke halaman utama</label>
      <div class="admin-curriculum-meta">Terakhir disimpan: {{ $curriculum->updated_at?->format('d M Y H:i') ?: 'Belum pernah disimpan' }} WIB</div>
      <div class="admin-curriculum-actions"><a class="admin-secondary-button" href="{{ route('admin.dashboard') }}">Batal</a><button class="admin-primary-button" type="submit">Simpan &amp; Publikasikan</button></div>
    </form>
  </div>
@endsection

@push('scripts')
<script>
(function () {
  const editor = document.querySelector('#curriculum-editor');
  const source = document.querySelector('#curriculum-content');
  if (!editor || !source) return;
  const sync = () => { source.value = editor.innerHTML; };
  editor.addEventListener('input', sync);
  document.querySelectorAll('[data-editor-command]').forEach((button) => button.addEventListener('click', () => {
    editor.focus();
    const command = button.dataset.editorCommand;
    document.execCommand(command, false, button.dataset.editorValue || null);
    sync();
  }));
  document.querySelector('[data-editor-code]')?.addEventListener('click', () => {
    const html = window.prompt('Edit HTML konten:', editor.innerHTML);
    if (html !== null) { editor.innerHTML = html; sync(); }
  });
  document.querySelector('[data-admin-menu]')?.addEventListener('click', () => document.querySelector('.admin-sidebar')?.classList.toggle('is-open'));
})();
</script>
@endpush
