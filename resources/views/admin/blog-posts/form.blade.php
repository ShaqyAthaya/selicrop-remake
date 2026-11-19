@extends('admin.layouts.app')
@section('title', ($post->exists ? 'Edit' : 'Tulis').' artikel')
@section('content')
    <nav class="breadcrumb"><a href="{{ route('admin.dashboard') }}">Dashboard</a><span>/</span><a href="{{ route('admin.blog-posts.index') }}">Artikel blog</a><span>/</span>{{ $post->exists ? 'Edit' : 'Artikel baru' }}</nav>
    <div class="page-heading"><div><h1>{{ $post->exists ? 'Edit artikel' : 'Tulis artikel' }}</h1><p>Lengkapi konten, simpan sebagai draf, atau terbitkan.</p></div></div>
    <form class="panel form-panel" method="POST" enctype="multipart/form-data" action="{{ $post->exists ? route('admin.blog-posts.update', $post) : route('admin.blog-posts.store') }}">
        @csrf @if ($post->exists) @method('PUT') @endif
        <div class="form-grid">
            <div class="field field-wide"><label for="title">Judul artikel</label><input id="title" name="title" value="{{ old('title', $post->title) }}" required maxlength="255">@error('title')<p class="field-error">{{ $message }}</p>@enderror</div>
            <div class="field field-wide"><label for="slug">Slug URL</label><input id="slug" name="slug" value="{{ old('slug', $post->slug) }}" required maxlength="255"><p class="field-hint">Dipakai sebagai alamat artikel publik.</p>@error('slug')<p class="field-error">{{ $message }}</p>@enderror</div>
            <div class="field field-wide"><label for="excerpt">Ringkasan</label><textarea id="excerpt" name="excerpt" required maxlength="1000">{{ old('excerpt', $post->excerpt) }}</textarea>@error('excerpt')<p class="field-error">{{ $message }}</p>@enderror</div>
            <div class="field field-wide"><label for="body">Isi artikel</label><textarea class="tall" id="body" name="body" required maxlength="100000">{{ old('body', $post->body) }}</textarea><p class="field-hint">Isi ditampilkan sebagai teks aman. Pemformatan visual lanjutan akan menyusul.</p>@error('body')<p class="field-error">{{ $message }}</p>@enderror</div>
            <div class="field"><label for="category">Kategori</label><input id="category" name="category" value="{{ old('category', $post->category) }}" maxlength="100"></div>
            <div class="field"><label for="image">Gambar artikel · maks. 5 MB</label><input id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp">@if ($post->image_path)<p class="field-hint">Gambar tersimpan: {{ basename($post->image_path) }}</p>@endif @error('image')<p class="field-error">{{ $message }}</p>@enderror</div>
        </div>
        <div class="form-actions"><button class="button button-secondary" name="action" value="draft">Simpan sebagai draf</button><button class="button" name="action" value="publish">Terbitkan artikel</button>@if ($post->exists)<button class="button button-secondary" type="submit" formaction="{{ route('admin.blog-posts.preview', $post) }}" formmethod="POST" name="action" value="preview">Pratinjau</button>@endif <a class="button button-secondary" href="{{ route('admin.blog-posts.index') }}">Batal</a></div>
    </form>
@endsection
