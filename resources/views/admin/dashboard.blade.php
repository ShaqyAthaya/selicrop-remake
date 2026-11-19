@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="dashboard-intro">
        <div><h1>Selamat datang, {{ auth('admin')->user()->name }}.</h1><p>Semua kanal konten SELICORP, tersusun dalam satu ruang kerja.</p></div>
        <a class="button" href="{{ route('home') }}" target="_blank" rel="noopener">Lihat situs ↗</a>
    </div>
    <div class="page-heading"><div><h1>Ruang kerja konten</h1><p>Pilih bagian yang ingin Anda kelola.</p></div></div>
    <section class="module-list" aria-label="Modul pengelolaan">
        <a class="module-row" href="{{ route('admin.blog-posts.index') }}"><span class="module-name">Artikel blog</span><span class="module-description">Tulis, pratinjau, terbitkan, atau pulihkan artikel.</span><span class="button button-secondary button-small">Kelola</span></a>
        <a class="module-row" href="{{ route('admin.products.index') }}"><span class="module-name">Produk</span><span class="module-description">Kelola katalog, harga, tampilan, dan arsip.</span><span class="button button-secondary button-small">Kelola</span></a>
        <a class="module-row" href="{{ route('admin.services.index') }}"><span class="module-name">Layanan</span><span class="module-description">Perbarui layanan yang tampil di situs.</span><span class="button button-secondary button-small">Kelola</span></a>
        <a class="module-row" href="{{ route('admin.portfolio.index') }}"><span class="module-name">Portofolio dan referensi</span><span class="module-description">Atur karya dan referensi publik.</span><span class="button button-secondary button-small">Kelola</span></a>
        <a class="module-row" href="{{ route('admin.site-content.edit') }}"><span class="module-name">Informasi, beranda, SEO</span><span class="module-description">Sunting informasi perusahaan, beranda, kontak, dan metadata SEO.</span><span class="button button-secondary button-small">Kelola</span></a>
    </section>
@endsection
