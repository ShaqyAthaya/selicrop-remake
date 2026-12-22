<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $service->name }} | SELICORP</title>
    <meta name="description" content="{{ $service->description }}">
    <link rel="stylesheet" href="/seli/vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="/seli/vendor/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="/seli/css/cosmic-system.css">
    <style>
        .service-detail-copy { max-width: 72ch; color: var(--cosmic-ink); font-size: 1.05rem; line-height: 1.8; white-space: pre-wrap; }
        .detail-back-link { color: var(--midnight); border-color: var(--cosmic-line); }
        .detail-back-link:hover { color: var(--midnight); border-color: var(--violet); background: rgba(118, 87, 255, .08); }
    </style>
</head>
<body>
    <header id="mainHeader">
        <nav class="navbar navbar-expand-lg" id="mainNav">
            <div class="container">
                <a class="navbar-brand" href="{{ route('home') }}">
                    <img src="/seli/images/logo.png" alt="Logo SELICORP" class="logo-img">
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Buka atau tutup menu">
                    <span class="toggler-bar"></span><span class="toggler-bar"></span><span class="toggler-bar"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto align-items-center gap-1">
                        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Beranda</a></li>
                        <li class="nav-item"><a class="nav-link active" href="{{ route('services') }}">Layanan</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('products') }}">Produk</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('projects') }}">Referensi</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('blogs') }}">Blog</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('contact') }}">Kontak</a></li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>
    <main>
        <section class="svc-hero">
            <div class="container text-center">
                <p class="section-badge mb-3"><i class="fas fa-concierge-bell" aria-hidden="true"></i> Layanan</p>
                <h1>{{ $service->name }}</h1>
                <p class="lead">{{ $service->description }}</p>
                <a href="{{ route('contact') }}" class="btn-seli-primary mt-4">Hubungi Kami</a>
            </div>
        </section>
        <section class="service-detail-section">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-9">
                        @if ($service->image_path)
                            <img class="img-fluid rounded-4 mb-4" src="{{ asset('storage/'.$service->image_path) }}" alt="{{ $service->name }}">
                        @endif
                        @if ($service->details)
                            <div class="service-detail-copy">{{ $service->details }}</div>
                        @endif
                        <a href="{{ route('services') }}" class="btn-seli-outline detail-back-link mt-4">Kembali ke layanan</a>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <footer id="mainFooter"><div class="footer-body"><div class="container py-4"><a href="{{ route('home') }}" class="footer-links">SELICORP</a></div></div></footer>
    <script src="/seli/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
