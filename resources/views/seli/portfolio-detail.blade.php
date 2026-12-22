<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $project->name }} | SELICORP</title>
    <meta name="description" content="{{ $project->summary }}">
    <link rel="stylesheet" href="/seli/vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="/seli/vendor/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="/seli/css/cosmic-system.css">
    <style>
        .ref-hero p:not(.section-badge) { max-width: 64ch; margin-inline: auto; }
        .service-detail-copy { max-width: 72ch; color: var(--cosmic-ink); font-size: 1.05rem; line-height: 1.8; white-space: pre-wrap; }
        .service-detail-section .btn-seli-outline { border-color: var(--cosmic-line); color: var(--midnight) !important; }
        .service-detail-section .btn-seli-outline:hover { border-color: var(--violet); background: rgba(118, 87, 255, .08); }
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
                        <li class="nav-item"><a class="nav-link" href="{{ route('products') }}">Produk</a></li>
                        <li class="nav-item"><a class="nav-link active" href="{{ route('projects') }}">Referensi</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('blogs') }}">Blog</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('contact') }}">Kontak</a></li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>
    <main>
        <section class="ref-hero">
            <div class="container text-center">
                <p class="section-badge mb-3"><i class="fas fa-th-large" aria-hidden="true"></i> Referensi</p>
                <h1>{{ $project->name }}</h1>
                <p>{{ $project->summary }}</p>
            </div>
        </section>
        <section class="service-detail-section">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-9">
                        @if ($project->image_path)
                            <img class="img-fluid rounded-4 mb-4" src="{{ asset('storage/'.$project->image_path) }}" alt="{{ $project->name }}">
                        @endif
                        @if ($project->description)
                            <div class="service-detail-copy">{{ $project->description }}</div>
                        @endif
                        <div class="d-flex flex-wrap gap-3 mt-4">
                            <a href="{{ route('projects') }}" class="btn-seli-outline">Kembali ke referensi</a>
                            @if ($project->url)<a href="{{ $project->url }}" target="_blank" rel="noopener" class="btn-seli-primary">Kunjungi proyek</a>@endif
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <footer id="mainFooter"><div class="footer-body"><div class="container py-4"><a href="{{ route('home') }}" class="footer-links">SELICORP</a></div></div></footer>
    <script src="/seli/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
