@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
    <section class="dashboard-intro" aria-labelledby="dashboard-title">
        <div>
            <h1 id="dashboard-title">Selamat datang, {{ auth('admin')->user()->name }}.</h1>
            <p>Pilih jenis konten untuk mulai mengelola situs.</p>
        </div>
        <a class="button" href="{{ route('home') }}" target="_blank" rel="noopener">Lihat situs <span aria-hidden="true">↗</span></a>
    </section>

    <div class="page-heading dashboard-heading" id="dashboard-modules-heading">
        <div>
            <h2>Konten yang perlu dikelola</h2>
            <p>Masuk langsung ke daftar, formulir, dan arsip setiap bagian.</p>
        </div>
    </div>

    <section class="module-list" aria-labelledby="dashboard-modules-heading">
        <a class="module-row" href="{{ route('admin.blog-posts.index') }}">
            <span class="module-copy"><span class="module-name">Artikel blog</span><span class="module-description">Tulis, pratinjau, terbitkan, atau pulihkan artikel.</span></span>
            <span class="module-action">Kelola <span aria-hidden="true">→</span></span>
        </a>
        <a class="module-row" href="{{ route('admin.products.index') }}">
            <span class="module-copy"><span class="module-name">Produk</span><span class="module-description">Kelola katalog, harga, tampilan, dan arsip.</span></span>
            <span class="module-action">Kelola <span aria-hidden="true">→</span></span>
        </a>
        <a class="module-row" href="{{ route('admin.services.index') }}">
            <span class="module-copy"><span class="module-name">Layanan</span><span class="module-description">Perbarui layanan yang tampil di situs.</span></span>
            <span class="module-action">Kelola <span aria-hidden="true">→</span></span>
        </a>
        <a class="module-row" href="{{ route('admin.portfolio.index') }}">
            <span class="module-copy"><span class="module-name">Portofolio dan referensi</span><span class="module-description">Atur karya dan referensi publik.</span></span>
            <span class="module-action">Kelola <span aria-hidden="true">→</span></span>
        </a>
        <a class="module-row" href="{{ route('admin.site-content.edit') }}">
            <span class="module-copy"><span class="module-name">Informasi, beranda, SEO</span><span class="module-description">Sunting informasi perusahaan, beranda, kontak, dan metadata SEO.</span></span>
            <span class="module-action">Kelola <span aria-hidden="true">→</span></span>
        </a>
    </section>
@endsection
