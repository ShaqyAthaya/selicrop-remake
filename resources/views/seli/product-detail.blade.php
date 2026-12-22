<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $product->name }} | SELICORP</title>
    <meta name="description" content="{{ $product->description }}">
    <link rel="stylesheet" href="/seli/vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="/seli/vendor/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="/seli/css/cosmic-system.css">
    <style>
        .product-hero { min-height: 64svh; display: grid; align-items: center; }
        .product-hero .lead { max-width: 62ch; margin-inline: auto; }
        .product-detail-section .btn-seli-outline { border-color: var(--cosmic-line); color: var(--midnight) !important; }
        .product-detail-section .btn-seli-outline:hover { border-color: var(--violet); background: rgba(118, 87, 255, .08); }
    </style>
</head>
<body>
    <header id="mainHeader">
        <nav class="navbar navbar-expand-lg" id="mainNav">
            <div class="container">
                <a class="navbar-brand" href="{{ route('home') }}"><img src="/seli/images/logo.png" alt="Logo SELICORP" class="logo-img"></a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Buka atau tutup menu">
                    <span class="toggler-bar"></span><span class="toggler-bar"></span><span class="toggler-bar"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto align-items-center gap-1">
                        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Beranda</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('services') }}">Layanan</a></li>
                        <li class="nav-item"><a class="nav-link active" href="{{ route('products') }}">Produk</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('projects') }}">Referensi</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('blogs') }}">Blog</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('contact') }}">Kontak</a></li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>
    <main>
        <section class="product-hero">
            <div class="hero-overlay"></div>
            <div class="container">
                <div class="hero-content text-center">
                    <h1>{{ $product->name }}</h1>
                    @if ($product->category)<p class="section-badge">{{ $product->category }}</p>@endif
                    <p class="lead">{{ $product->description }}</p>
                    @if ($product->price !== null)<p><strong>Rp {{ number_format((float) $product->price, 0, ',', '.') }}</strong></p>@endif
                    <a href="{{ route('contact') }}" class="btn-seli-primary mt-3">Hubungi Kami</a>
                </div>
            </div>
        </section>
        <section class="product-detail-section">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-9">
                        @if ($product->image_path)
                            <img class="img-fluid rounded-4 mb-4" src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}">
                        @endif
                        <a href="{{ route('products') }}" class="btn-seli-outline">Kembali ke produk</a>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <footer id="mainFooter"><div class="footer-body"><div class="container py-4"><a href="{{ route('home') }}" class="footer-links">SELICORP</a></div></div></footer>
    <script src="/seli/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
