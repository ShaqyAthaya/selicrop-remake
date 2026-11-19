<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>{{ $product->exists ? 'Edit' : 'Tambah' }} Produk</title></head>
<body><main><p><a href="{{ route('admin.products.index') }}">Kembali ke produk</a></p><h1>{{ $product->exists ? 'Edit' : 'Tambah' }} Produk</h1>
    <form method="POST" enctype="multipart/form-data" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}">@csrf @if ($product->exists) @method('PUT') @endif
        <label>Nama <input name="name" value="{{ old('name', $product->name) }}" required></label>@error('name')<p>{{ $message }}</p>@enderror
        <label>Slug <input name="slug" value="{{ old('slug', $product->slug) }}" required></label>@error('slug')<p>{{ $message }}</p>@enderror
        <label>Deskripsi <textarea name="description" required>{{ old('description', $product->description) }}</textarea></label>@error('description')<p>{{ $message }}</p>@enderror
        <label>Kategori <input name="category" value="{{ old('category', $product->category) }}"></label>
        <label>Tautan detail <input type="url" name="detail_url" value="{{ old('detail_url', $product->detail_url) }}"></label>@error('detail_url')<p>{{ $message }}</p>@enderror
        <label>Harga (Rp) <input type="number" name="price" min="0" step="0.01" value="{{ old('price', $product->price) }}"></label>@error('price')<p>{{ $message }}</p>@enderror
        <label>Gambar (maks. 5 MB) <input type="file" name="image" accept="image/jpeg,image/png,image/webp"></label>@error('image')<p>{{ $message }}</p>@enderror
        <button name="action" value="draft">Simpan sebagai draft</button><button name="action" value="publish">Tampilkan</button>
    </form>
</main></body></html>
