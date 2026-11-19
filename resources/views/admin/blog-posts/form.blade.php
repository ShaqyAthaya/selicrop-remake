<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>{{ $post->exists ? 'Edit' : 'Tambah' }} Artikel</title></head>
<body><main>
    <p><a href="{{ route('admin.blog-posts.index') }}">Kembali ke artikel</a></p>
    <h1>{{ $post->exists ? 'Edit' : 'Tambah' }} Artikel</h1>
    <form method="POST" enctype="multipart/form-data" action="{{ $post->exists ? route('admin.blog-posts.update', $post) : route('admin.blog-posts.store') }}">
        @csrf @if ($post->exists) @method('PUT') @endif
        <label>Judul <input name="title" value="{{ old('title', $post->title) }}" required maxlength="255"></label>
        @error('title')<p>{{ $message }}</p>@enderror
        <label>Slug <input name="slug" value="{{ old('slug', $post->slug) }}" required maxlength="255"></label>
        @error('slug')<p>{{ $message }}</p>@enderror
        <label>Ringkasan <textarea name="excerpt" required maxlength="1000">{{ old('excerpt', $post->excerpt) }}</textarea></label>
        @error('excerpt')<p>{{ $message }}</p>@enderror
        <label>Isi artikel <textarea name="body" required maxlength="100000" rows="16">{{ old('body', $post->body) }}</textarea></label>
        <p>Isi ditampilkan sebagai teks aman. Pemformatan visual lanjutan akan menyusul.</p>
        @error('body')<p>{{ $message }}</p>@enderror
        <label>Kategori <input name="category" value="{{ old('category', $post->category) }}" maxlength="100"></label>
        <label>Gambar artikel <input type="file" name="image" accept="image/jpeg,image/png,image/webp"></label>
        @if ($post->image_path)<p>Gambar saat ini: {{ basename($post->image_path) }}</p>@endif
        @error('image')<p>{{ $message }}</p>@enderror
        @error('action')<p>{{ $message }}</p>@enderror
        <button name="action" value="draft">Simpan sebagai draft</button>
        <button name="action" value="publish">Terbitkan</button>
        @error('preview')<p>{{ $message }}</p>@enderror
        @if ($post->exists)<button type="submit" formaction="{{ route('admin.blog-posts.preview', $post) }}" formmethod="POST" name="action" value="preview">Pratinjau</button>@endif
    </form>
</main></body></html>
