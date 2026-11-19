<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Admin | SELICORP</title>
    <style>
        * { box-sizing: border-box; }
        body { min-height: 100vh; margin: 0; color: #161a30; background: #f7f8ff; font: 16px/1.5 Manrope, "Segoe UI", sans-serif; }
        header { display: flex; align-items: center; justify-content: space-between; gap: 1rem; padding: 1rem clamp(1rem, 4vw, 3rem); color: #f7f8ff; background: #0b1026; }
        header strong { font-size: 1.1rem; }
        button { min-height: 42px; padding: .55rem 1rem; border: 1px solid #69708c; border-radius: 999px; color: inherit; background: transparent; font: inherit; cursor: pointer; }
        button:focus-visible { outline: 3px solid #27d8f5; outline-offset: 3px; }
        main { width: min(100% - 2rem, 1100px); margin: 3rem auto; }
        h1 { margin: 0 0 .5rem; }
        .intro { margin: 0 0 2rem; color: #555b72; }
        .modules { display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 240px), 1fr)); gap: 1rem; }
        article { padding: 1.25rem; border: 1px solid #dfe2ee; border-radius: 16px; background: #fff; }
        article h2 { margin: 0 0 .35rem; font-size: 1.1rem; }
        article p { margin: 0; color: #62677d; }
        .status { display: inline-block; margin-top: .9rem; padding: .25rem .6rem; border-radius: 999px; color: #3d367c; background: #efedff; font-size: .8rem; font-weight: 700; }
    </style>
</head>
<body>
<header>
    <strong>SELICORP · Admin</strong>
    <form method="POST" action="{{ route('admin.logout') }}">
        @csrf
        <button type="submit">Keluar</button>
    </form>
</header>
<main>
    <h1>Dashboard</h1>
    <p class="intro">Selamat datang, {{ auth('admin')->user()->name }}.</p>
    <section class="modules" aria-label="Modul pengelolaan">
        @foreach (['Artikel blog', 'Produk', 'Layanan', 'Portofolio dan referensi', 'Informasi perusahaan dan kontak', 'Beranda dan SEO'] as $module)
            <article>
                <h2>{{ $module }}</h2>
                @if ($module === 'Artikel blog')
                    <p>Artikel, draft, publikasi, arsip.</p>
                    <p><a href="{{ route('admin.blog-posts.index') }}">Buka artikel blog</a></p>
                    <span class="status">Aktif</span>
                @elseif ($module === 'Produk')
                    <p>Kelola katalog dan harga.</p>
                    <p><a href="{{ route('admin.products.index') }}">Buka produk</a></p>
                    <span class="status">Aktif</span>
                @else
                    <p>Modul ini belum tersedia.</p>
                    <span class="status">Tahap berikutnya</span>
                @endif
            </article>
        @endforeach
    </section>
</main>
</body>
</html>
