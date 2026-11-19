@extends('admin.layouts.app')
@section('title', ($service->exists ? 'Edit' : 'Tambah').' layanan')
@section('content')
    <nav class="breadcrumb"><a href="{{ route('admin.dashboard') }}">Dashboard</a><span>/</span><a href="{{ route('admin.services.index') }}">Layanan</a><span>/</span>{{ $service->exists ? 'Edit' : 'Layanan baru' }}</nav>
    <div class="page-heading"><div><h1>{{ $service->exists ? 'Edit layanan' : 'Tambah layanan' }}</h1><p>Perbarui detail layanan yang tersedia bagi calon klien.</p></div></div>
    <form class="panel form-panel" method="POST" enctype="multipart/form-data" action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}">@csrf @if ($service->exists) @method('PUT') @endif
        <div class="form-grid">
            <div class="field"><label for="name">Nama layanan</label><input id="name" name="name" value="{{ old('name', $service->name) }}" required>@error('name')<p class="field-error">{{ $message }}</p>@enderror</div>
            <div class="field"><label for="slug">Slug URL</label><input id="slug" name="slug" value="{{ old('slug', $service->slug) }}" required>@error('slug')<p class="field-error">{{ $message }}</p>@enderror</div>
            <div class="field field-wide"><label for="description">Deskripsi singkat</label><textarea id="description" name="description" required>{{ old('description', $service->description) }}</textarea>@error('description')<p class="field-error">{{ $message }}</p>@enderror</div>
            <div class="field field-wide"><label for="details">Detail layanan</label><textarea class="tall" id="details" name="details">{{ old('details', $service->details) }}</textarea></div>
            <div class="field"><label for="icon">Ikon</label><input id="icon" name="icon" value="{{ old('icon', $service->icon) }}"><p class="field-hint">Opsional. Ikuti nama ikon yang dipakai aset situs.</p></div>
            <div class="field"><label for="image">Gambar · maks. 5 MB</label><input id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp">@error('image')<p class="field-error">{{ $message }}</p>@enderror</div>
        </div>
        <div class="form-actions"><button class="button button-secondary" name="action" value="draft">Simpan sebagai draf</button><button class="button" name="action" value="publish">Tampilkan di situs</button><a class="button button-secondary" href="{{ route('admin.services.index') }}">Batal</a></div>
    </form>
@endsection
