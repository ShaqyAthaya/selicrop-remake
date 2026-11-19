<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>{{ $product->name }} | SELICORP</title><meta name="description" content="{{ $product->description }}"></head>
<body><main style="max-width:900px;margin:3rem auto;padding:1rem;font:1rem/1.6 system-ui,sans-serif">
    <p><a href="{{ route('products') }}">Kembali ke produk</a></p>
    <h1>{{ $product->name }}</h1>
    @if ($product->image_path)<img src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}" style="max-width:100%">@endif
    <p>{{ $product->description }}</p>
    @if ($product->price !== null)<p><strong>Rp {{ number_format((float) $product->price, 0, ',', '.') }}</strong></p>@endif
</main></body></html>
