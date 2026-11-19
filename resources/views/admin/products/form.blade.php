@extends('admin.layouts.app')
@section('title', ($product->exists ? 'Edit' : 'Tambah').' produk')
@section('content')
    <nav class="breadcrumb"><a href="{{ route('admin.dashboard') }}">Dashboard</a><span>/</span><a href="{{ route('admin.products.index') }}">Produk</a><span>/</span>{{ $product->exists ? 'Edit' : 'Produk baru' }}</nav>
    <div class="page-heading"><div><h1>{{ $product->exists ? 'Edit produk' : 'Tambah produk' }}</h1><p>Atur detail produk, harga, dan visibilitas katalog.</p></div></div>
    <form class="panel form-panel" method="POST" enctype="multipart/form-data" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}">@csrf @if ($product->exists) @method('PUT') @endif
        <div class="form-grid">
            <div class="field"><label for="name">Nama produk</label><input id="name" name="name" value="{{ old('name', $product->name) }}" required>@error('name')<p class="field-error">{{ $message }}</p>@enderror</div>
            <div class="field"><label for="slug">Slug URL</label><input id="slug" name="slug" value="{{ old('slug', $product->slug) }}" required>@error('slug')<p class="field-error">{{ $message }}</p>@enderror</div>
            <div class="field field-wide"><label for="description">Deskripsi</label><textarea id="description" name="description" required>{{ old('description', $product->description) }}</textarea>@error('description')<p class="field-error">{{ $message }}</p>@enderror</div>
            <div class="field"><label for="category">Kategori</label><input id="category" name="category" value="{{ old('category', $product->category) }}"></div>
            <div class="field"><label for="price">Harga · rupiah</label><input id="price" type="number" name="price" min="0" step="0.01" value="{{ old('price', $product->price) }}">@error('price')<p class="field-error">{{ $message }}</p>@enderror</div>
            <div class="field field-wide"><label for="detail_url">Tautan detail</label><input id="detail_url" type="url" name="detail_url" value="{{ old('detail_url', $product->detail_url) }}">@error('detail_url')<p class="field-error">{{ $message }}</p>@enderror</div>
            <div class="field field-wide"><label for="image">Gambar · maks. 5 MB</label><input id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp">@error('image')<p class="field-error">{{ $message }}</p>@enderror</div>
        </div>
        <div class="form-actions"><button class="button button-secondary" name="action" value="draft">Simpan sebagai draf</button><button class="button" name="action" value="publish">Tampilkan di situs</button><a class="button button-secondary" href="{{ route('admin.products.index') }}">Batal</a></div>
    </form>
@endsection
