<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') | SELICORP</title>
    <link rel="stylesheet" href="{{ asset('seli/css/admin-cosmic.css') }}">
</head>
<body>
<div class="admin-shell">
    <aside class="admin-sidebar" aria-label="Navigasi admin">
        <a class="brand" href="{{ route('admin.dashboard') }}"><span class="brand-mark">S</span><span>SELICORP<small>CONTENT STUDIO</small></span></a>
        <p class="nav-label">RUANG KERJA</p>
        <nav class="side-nav">
            <a @class(['active' => request()->routeIs('admin.dashboard')]) href="{{ route('admin.dashboard') }}"><span class="nav-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3 10 9-7 9 7M5 9v12h14V9M9 21v-7h6v7"/></svg></span>Ringkasan</a>
            <a @class(['active' => request()->routeIs('admin.blog-posts.*')]) href="{{ route('admin.blog-posts.index') }}"><span class="nav-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 3h11l4 4v14H5zM16 3v5h4M8 12h9M8 16h9"/></svg></span>Artikel blog</a>
            <a @class(['active' => request()->routeIs('admin.products.*')]) href="{{ route('admin.products.index') }}"><span class="nav-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m12 3 9 5-9 5-9-5 9-5ZM3 12l9 5 9-5M3 16l9 5 9-5"/></svg></span>Produk</a>
            <a @class(['active' => request()->routeIs('admin.services.*')]) href="{{ route('admin.services.index') }}"><span class="nav-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="4" width="6" height="6" rx="1"/><rect x="14" y="4" width="6" height="6" rx="1"/><rect x="4" y="14" width="6" height="6" rx="1"/><rect x="14" y="14" width="6" height="6" rx="1"/></svg></span>Layanan</a>
            <a @class(['active' => request()->routeIs('admin.portfolio.*')]) href="{{ route('admin.portfolio.index') }}"><span class="nav-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg></span>Portofolio</a>
            <a @class(['active' => request()->routeIs('admin.site-content.*')]) href="{{ route('admin.site-content.edit') }}"><span class="nav-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="3"/><path d="m19.4 15 .1.1 1.4 1.1-1.4 2.4-1.7-.7a8 8 0 0 1-1.7 1l-.3 1.8h-2.8l-.3-1.8a8 8 0 0 1-1.7-1l-1.7.7-1.4-2.4 1.4-1.1a8 8 0 0 1 0-2l-1.4-1.1 1.4-2.4 1.7.7a8 8 0 0 1 1.7-1l.3-1.8h2.8l.3 1.8a8 8 0 0 1 1.7 1l1.7-.7 1.4 2.4-1.4 1.1a8 8 0 0 1 0 2Z"/></svg></span>Konten situs & SEO</a>
        </nav>
        <div class="sidebar-bottom"><span class="online-dot"></span> Panel admin aktif
            <form method="POST" action="{{ route('admin.logout') }}">@csrf<button class="logout-button" type="submit">Keluar dari akun</button></form>
        </div>
    </aside>
    <main class="admin-main">
        <header class="topbar"><a class="mobile-brand" href="{{ route('admin.dashboard') }}">SELICORP <span>ADMIN</span></a><span class="topbar-user">{{ auth('admin')->user()->name }}</span></header>
        <div class="page-wrap">
            @if (session('status'))<div class="notice notice-success" role="status"><span class="notice-mark">✓</span>{{ session('status') }}</div>@endif
            @if ($errors->any())<div class="notice notice-error" role="alert"><strong>Periksa kembali isian berikut.</strong><ul>@foreach ($errors->all() as $message)<li>{{ $message }}</li>@endforeach</ul></div>@endif
            @yield('content')
        </div>
        <footer class="admin-footer">SELICORP <span>·</span> Pengelolaan konten</footer>
    </main>
</div>
</body>
</html>
