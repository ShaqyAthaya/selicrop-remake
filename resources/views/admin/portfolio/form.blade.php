@extends('admin.layouts.app')
@section('title', ($project->exists ? 'Edit' : 'Tambah').' referensi')
@section('content')
    <nav class="breadcrumb"><a href="{{ route('admin.dashboard') }}">Dashboard</a><span>/</span><a href="{{ route('admin.portfolio.index') }}">Portofolio</a><span>/</span>{{ $project->exists ? 'Edit' : 'Referensi baru' }}</nav>
    <div class="page-heading"><div><h1>{{ $project->exists ? 'Edit referensi' : 'Tambah referensi' }}</h1><p>Kelola deskripsi karya dan tampilannya di halaman referensi.</p></div></div>
    <form class="panel form-panel" method="POST" enctype="multipart/form-data" action="{{ $project->exists ? route('admin.portfolio.update', $project) : route('admin.portfolio.store') }}">@csrf @if ($project->exists) @method('PUT') @endif
        <div class="form-grid">
            <div class="field"><label for="name">Nama proyek</label><input id="name" name="name" value="{{ old('name', $project->name) }}" required>@error('name')<p class="field-error">{{ $message }}</p>@enderror</div>
            <div class="field"><label for="slug">Slug URL</label><input id="slug" name="slug" value="{{ old('slug', $project->slug) }}" required>@error('slug')<p class="field-error">{{ $message }}</p>@enderror</div>
            <div class="field field-wide"><label for="summary">Ringkasan</label><textarea id="summary" name="summary" required>{{ old('summary', $project->summary) }}</textarea>@error('summary')<p class="field-error">{{ $message }}</p>@enderror</div>
            <div class="field field-wide"><label for="description">Deskripsi lengkap</label><textarea class="tall" id="description" name="description">{{ old('description', $project->description) }}</textarea></div>
            <div class="field"><label for="category">Kategori</label><input id="category" name="category" value="{{ old('category', $project->category) }}"></div>
            <div class="field"><label for="url">Tautan proyek</label><input id="url" type="url" name="url" value="{{ old('url', $project->url) }}">@error('url')<p class="field-error">{{ $message }}</p>@enderror</div>
            <div class="field field-wide"><label for="image">Gambar · maks. 5 MB</label><input id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp">@error('image')<p class="field-error">{{ $message }}</p>@enderror</div>
        </div>
        <div class="form-actions"><button class="button button-secondary" name="action" value="draft">Simpan sebagai draf</button><button class="button" name="action" value="publish">Tampilkan di situs</button><a class="button button-secondary" href="{{ route('admin.portfolio.index') }}">Batal</a></div>
    </form>
@endsection
