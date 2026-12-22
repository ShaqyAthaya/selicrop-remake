<!DOCTYPE html>
<html lang="id">

<!-- Mirrored from http://selicorp.com/projects by HTTrack Website Copier/3.x [XR&CO], Mon, 16 Nov 2026 08:06:55 GMT -->
<!-- Added by HTTrack --><meta http-equiv="content-type" content="text/html;charset=utf-8" /><!-- /Added by HTTrack -->
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $siteSettings['seo_projects_title'] ?? 'Referensi Website - PT Semanggi Lentera Indonesia' }}</title>
    <meta name="description" content="{{ $siteSettings['seo_projects_description'] ?? 'Referensi tema jasa pembuatan website profesional dari software house Indonesia, PT Semanggi Lentera Indonesia.' }}">
    <link rel="icon" href="/seli/favicon.ico" type="image/x-icon">
    <link rel="canonical" href="/projects">

    <!-- Open Graph / Social Sharing -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="Referensi Website - PT Semanggi Lentera Indonesia">
    <meta property="og:description" content="Referensi tema jasa pembuatan website profesional dari software house Indonesia, PT Semanggi Lentera Indonesia.">
    <meta property="og:url" content="projects.html">
    <meta property="og:image" content="images/logo.png">
    <meta name="twitter:card" content="summary_large_image">

    <!-- Bootstrap 5 CSS -->
    <link href="/seli/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="/seli/vendor/fontawesome/css/all.min.css">

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&amp;display=swap" rel="stylesheet">

    <style>
        /* =============================================
           DESIGN SYSTEM â€” SELI Global Variables
        ============================================= */
        :root {
            --clr-primary:     #7657ff;
            --clr-primary-dk:  #171d3c;
            --clr-primary-lt:  #c6b5ff;
            --clr-accent:      #00bfe5;
            --clr-text:        #161a30;
            --clr-text-muted:  #62677d;
            --clr-bg:          #ffffff;
            --clr-bg-soft:     #f7f8ff;
            --clr-border:      rgba(118,87,255,.12);

            --bs-primary:            #7657ff;
            --bs-primary-rgb:        118, 87, 255;
            --bs-body-font-family:   'Inter', sans-serif;
            --bs-body-color:         #161a30;
            --bs-body-bg:            #ffffff;

            --shadow-sm:  0 2px 12px rgba(118,87,255,.08);
            --shadow-md:  0 6px 30px rgba(118,87,255,.13);
            --shadow-lg:  0 16px 60px rgba(118,87,255,.18);

            --radius-sm:  8px;
            --radius-md:  16px;
            --radius-lg:  24px;
            --radius-xl:  40px;

            --transition: .3s cubic-bezier(.4,0,.2,1);
        }

        /* =============================================
           RESET & BASE
        ============================================= */
        *, *::before, *::after { box-sizing: border-box; }
        html, body { overflow-x: hidden; max-width: 100vw; }

        body {
            font-family: 'Inter', sans-serif;
            color: var(--clr-text);
            background-color: var(--clr-bg);
            -webkit-font-smoothing: antialiased;
        }

        /* =============================================
           SCROLL REVEAL ANIMATION BASE
        ============================================= */
        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity .6s ease, transform .6s ease;
        }
        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }
        .reveal-left {
            opacity: 0;
            transform: translateX(-30px);
            transition: opacity .6s ease, transform .6s ease;
        }
        .reveal-left.visible { opacity: 1; transform: translateX(0); }
        .reveal-right {
            opacity: 0;
            transform: translateX(30px);
            transition: opacity .6s ease, transform .6s ease;
        }
        .reveal-right.visible { opacity: 1; transform: translateX(0); }

        /* =============================================
           UTILITY CLASSES
        ============================================= */
        .text-primary-seli  { color: var(--clr-primary) !important; }
        .text-dark-seli     { color: var(--clr-primary-dk) !important; }
        .bg-primary-seli    { background-color: var(--clr-primary) !important; }
        .bg-soft-seli       { background-color: var(--clr-bg-soft) !important; }

        .section-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 16px;
            border-radius: 99px;
            background: rgba(118,87,255,.1);
            color: var(--clr-primary);
            font-size: .8rem;
            font-weight: 600;
            letter-spacing: .5px;
            text-transform: uppercase;
            margin-bottom: 1rem;
        }

        .section-title {
            font-size: clamp(1.75rem, 4vw, 2.5rem);
            font-weight: 800;
            line-height: 1.2;
            color: var(--clr-primary-dk);
        }
        .section-title span { color: var(--clr-primary); }

        .section-sub {
            font-size: 1.05rem;
            color: var(--clr-text-muted);
            max-width: 560px;
            margin: 0 auto;
        }

        /* =============================================
           BUTTONS
        ============================================= */
        .btn-seli-primary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--clr-primary);
            color: #fff;
            border: 2px solid var(--clr-primary);
            padding: 12px 28px;
            border-radius: 99px;
            font-weight: 600;
            font-size: .95rem;
            text-decoration: none;
            transition: all var(--transition);
            box-shadow: 0 4px 16px rgba(118,87,255,.25);
        }
        .btn-seli-primary:hover {
            background: var(--clr-primary-dk);
            border-color: var(--clr-primary-dk);
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(118,87,255,.35);
        }

        .btn-seli-outline {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: transparent;
            color: var(--clr-primary-dk);
            border: 2px solid var(--clr-primary-dk);
            padding: 12px 28px;
            border-radius: 99px;
            font-weight: 600;
            font-size: .95rem;
            text-decoration: none;
            transition: all var(--transition);
        }
        .btn-seli-outline:hover {
            background: var(--clr-primary-dk);
            color: #fff;
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .btn-seli-white {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #fff;
            color: var(--clr-primary-dk);
            border: 2px solid #fff;
            padding: 12px 28px;
            border-radius: 99px;
            font-weight: 700;
            font-size: .95rem;
            text-decoration: none;
            transition: all var(--transition);
        }
        .btn-seli-white:hover {
            background: transparent;
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(0,0,0,.15);
        }

        /* =============================================
           CARDS (global re-usable)
        ============================================= */
        .card-seli {
            background: #fff;
            border-radius: var(--radius-md);
            border: 1px solid var(--clr-border);
            transition: transform var(--transition), box-shadow var(--transition), border-color var(--transition);
            overflow: hidden;
        }
        .card-seli:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-md);
            border-color: rgba(118,87,255,.25);
        }

        /* =============================================
           PAGINATION
        ============================================= */
        .pagination { display: inline-flex; gap: 0.3rem; }
        .pagination .page-link {
            border-radius: 99px;
            border: 1px solid var(--clr-border);
            background-color: #fff;
            color: var(--clr-primary);
            padding: 0.45rem 0.9rem;
            font-weight: 600;
            box-shadow: var(--shadow-sm);
            transition: all var(--transition);
        }
        .pagination .page-link:hover {
            background-color: var(--clr-primary);
            color: #fff;
            transform: translateY(-1px);
            border-color: var(--clr-primary);
        }
        .pagination .page-item.active .page-link {
            background-color: var(--clr-primary);
            color: #fff;
            border-color: var(--clr-primary);
        }
        .pagination .page-item.disabled .page-link {
            background-color: #fff;
            color: var(--clr-primary-lt);
            box-shadow: none;
        }

        /* =============================================
           CTA SECTION (global)
        ============================================= */
        .cta-section {
            background: linear-gradient(135deg, var(--clr-primary) 0%, var(--clr-primary-dk) 100%);
            color: #fff;
            padding: 90px 0;
            position: relative;
            overflow: hidden;
        }
        .cta-section::before {
            content: '';
            position: absolute;
            inset: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.04'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
        .cta-section .glowing-orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            pointer-events: none;
        }
        .cta-section h2 { color: #fff; }
        .cta-section p  { color: rgba(255,255,255,.85); }

        /* =============================================
           WHATSAPP FLOAT
        ============================================= */
        .whatsapp-float {
            position: fixed;
            bottom: 32px;
            right: 32px;
            background: var(--clr-primary);
            color: #fff;
            border-radius: 99px;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 0 22px 0 16px;
            height: 54px;
            font-size: 24px;
            box-shadow: 0 6px 24px rgba(118,87,255,.4);
            z-index: 9999;
            transition: all var(--transition);
            text-decoration: none;
            white-space: nowrap;
        }
        .whatsapp-float::before {
            content: '';
            position: absolute;
            inset: -4px;
            border-radius: 99px;
            border: 2px solid rgba(118,87,255,.3);
            animation: pulse-ring 2s ease-out infinite;
        }
        .whatsapp-float:hover {
            transform: scale(1.05) translateY(-2px);
            color: #fff;
            box-shadow: 0 10px 32px rgba(118,87,255,.55);
        }
        .wa-float-label {
            font-size: 14px;
            font-weight: 600;
            letter-spacing: .2px;
        }
        @keyframes pulse-ring {
            0%   { transform: scale(.9); opacity: 1; }
            100% { transform: scale(1.5); opacity: 0; }
        }

        @media (max-width: 768px) {
            .whatsapp-float { height: 50px; font-size: 22px; bottom: 20px; right: 20px; padding: 0 16px 0 14px; }
            .wa-float-label { font-size: 12px; }
        }

        /* page-header generic */
        .page-header-generic {
            background: linear-gradient(135deg, var(--clr-primary) 0%, var(--clr-primary-dk) 100%);
            padding: 100px 0 80px;
            position: relative;
            overflow: hidden;
        }
        .page-header-generic::after {
            content: '';
            position: absolute;
            bottom: -1px;
            left: 0;
            right: 0;
            height: 50px;
            background: var(--clr-bg);
            clip-path: ellipse(55% 100% at 50% 100%);
        }
        .page-header-blog { padding: 100px 0 80px; }
    </style>
</head>
<body>
    <!-- resources/views/layouts/header.blade.php -->
<header id="mainHeader">
    <nav class="navbar navbar-expand-lg" id="mainNav">
        <div class="container">
            <!-- Logo -->
            <a class="navbar-brand" href="/">
                <img src="/seli/images/logo.png" alt="Logo SELI" height="50" class="logo-img">
            </a>

            <!-- Mobile Toggle -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Buka atau tutup menu">
                <span class="toggler-bar"></span>
                <span class="toggler-bar"></span>
                <span class="toggler-bar"></span>
            </button>

            <!-- Navigation Menu -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center gap-1">

                    
                    <li class="nav-item">
                        <a class="nav-link " href="/">Beranda</a>
                    </li>

                    
                    <li class="nav-item">
                        <a class="nav-link " href="/about">Tentang Kami</a>
                    </li>

                    
                    <li class="nav-item dropdown-hover">
                        <a class="nav-link nav-dropdown-toggle " href="/services">
                            Layanan <i class="fas fa-chevron-down nav-chevron"></i>
                        </a>
                        <ul class="dropdown-menu-seli">
                            
                            <li class="dropdown-submenu-hover">
                                <a class="dropdown-item-seli d-flex justify-content-between align-items-center" href="/services#section-webprog">
                                    <span><i class="fas fa-globe me-2 text-muted"></i> Web Programming</span> 
                                    <i class="fas fa-caret-right" style="font-size: .8rem; opacity: .7;"></i>
                                </a>
                                <ul class="dropdown-submenu-seli">
                                    <li><a class="dropdown-item-seli" href="/services/detail/company-profile">Profil Perusahaan & UMKM</a></li>
                                    <li><a class="dropdown-item-seli" href="/services/detail/landing-page">Landing Page</a></li>
                                    <li><a class="dropdown-item-seli" href="/services/detail/custom-development">Custom Development</a></li>
                                    <li><a class="dropdown-item-seli" href="/services/detail/redesain-website">Redesain Website</a></li>
                                    <li><a class="dropdown-item-seli" href="/services/detail/perbaikan-website">Perbaikan Website</a></li>
                                </ul>
                            </li>
                            
                            
                            <li class="dropdown-submenu-hover">
                                <a class="dropdown-item-seli d-flex justify-content-between align-items-center" href="/services/detail/software-development">
                                    <span><i class="fas fa-laptop-code me-2 text-muted"></i> Software Dev</span> 
                                    <i class="fas fa-caret-right" style="font-size: .8rem; opacity: .7;"></i>
                                </a>
                                <ul class="dropdown-submenu-seli">
                                    <li><a class="dropdown-item-seli" href="/services/detail/software-development">Aplikasi Mobile</a></li>
                                    <li><a class="dropdown-item-seli" href="/services/detail/software-development">Sistem Enterprise (ERP)</a></li>
                                    <li><a class="dropdown-item-seli" href="/services/detail/software-development">E-Commerce & Marketplace</a></li>
                                    <li><a class="dropdown-item-seli" href="/services/detail/software-development">Edutech & LMS</a></li>
                                    <li><a class="dropdown-item-seli" href="/services/detail/software-development">Integrasi API</a></li>
                                </ul>
                            </li>
                            
                        </ul>
                    </li>

                    
                    <li class="nav-item">
                        <a class="nav-link active" href="/projects">Referensi</a>
                    </li>

                    
                    <li class="nav-item">
                        <a class="nav-link " href="/blogs">Blog</a>
                    </li>

                    
                    <li class="nav-item">
                        <a class="nav-link " href="/contact">Kontak</a>
                    </li>

                    
                    
                    
                    <li class="nav-item ms-2">
                        <a class="btn-nav-cta" href="/contact" target="_blank">
                            <i class="fab fa-whatsapp"></i>
                            <span>Hubungi Kami</span>
                        </a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>
</header>

<style>
/* =============================================
   HEADER / NAVBAR
============================================= */
#mainHeader {
    position: fixed;
    top: 0; left: 0; right: 0;
    z-index: 1050;
    transition: all .35s cubic-bezier(.4,0,.2,1);
}

#mainNav {
    padding: .2rem 0;
    background: rgba(255,255,255,.95);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border-bottom: 1px solid rgba(118,87,255,.1);
    box-shadow: 0 2px 20px rgba(118,87,255,.08);
    transition: all .35s ease;
}

#mainHeader.scrolled #mainNav {
    padding: .4rem 0;
    box-shadow: 0 4px 30px rgba(118,87,255,.14);
}

body {
    padding-top: 88px;
}

/* Logo */
.logo-img {
    height: 60px;
    object-fit: contain;
    transition: height .3s ease;
}
#mainHeader.scrolled .logo-img { height: 60px; }

/* Nav Links */
.navbar-nav .nav-link {
    color: var(--clr-primary-dk) !important;
    font-weight: 500;
    font-size: .92rem;
    padding: .45rem .9rem !important;
    border-radius: 8px;
    transition: all .25s ease;
    position: relative;
}
.navbar-nav .nav-link::after {
    content: '';
    position: absolute;
    bottom: 4px; left: 50%; right: 50%;
    height: 2px;
    background: var(--clr-primary);
    border-radius: 99px;
    transition: all .3s ease;
}
.navbar-nav .nav-link:hover,
.navbar-nav .nav-link.active {
    color: var(--clr-primary) !important;
    background: rgba(118,87,255,.07);
}
.navbar-nav .nav-link:hover::after,
.navbar-nav .nav-link.active::after {
    left: 12px; right: 12px;
}

/* Nav CTA Button */
.btn-nav-cta {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: var(--clr-primary);
    color: #fff !important;
    border: none;
    padding: 9px 20px;
    border-radius: 99px;
    font-weight: 600;
    font-size: .88rem;
    text-decoration: none;
    transition: all .3s ease;
    box-shadow: 0 4px 16px rgba(118,87,255,.3);
}
.btn-nav-cta:hover {
    background: var(--clr-primary-dk);
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(118,87,255,.4);
    color: #fff !important;
}
.btn-nav-cta .fab.fa-whatsapp { font-size: 1.1rem; }

/* User Avatar Nav */
.nav-avatar {
    display: flex !important;
    align-items: center;
    cursor: pointer;
}

/* Dropdown */
.dropdown-hover { position: relative; }
.dropdown-menu-seli {
    position: absolute;
    top: calc(100% + 2px);
    left: 0;
    z-index: 1100;
    display: none;
    min-width: 230px;
    padding: .5rem 0;
    background: #fff;
    border-radius: 16px;
    border: 1px solid var(--clr-border);
    box-shadow: 0 12px 40px rgba(23,29,60,.15);
    list-style: none;
    animation: dropIn .2s ease;
}
/* Bridge gap for hover */
.dropdown-menu-seli::before {
    content: "";
    position: absolute;
    top: -15px;
    left: 0;
    width: 100%;
    height: 15px;
}
@keyframes dropIn {
    from { opacity:0; transform: translateY(-8px); }
    to   { opacity:1; transform: translateY(0); }
}
.dropdown-hover:hover .dropdown-menu-seli { display: block; }
.dropdown-submenu-hover { position: relative; }
.dropdown-submenu-seli {
    position: absolute;
    top: 0;
    left: 100%;
    z-index: 1100;
    display: none;
    min-width: 230px;
    padding: .5rem 0;
    background: #fff;
    border-radius: 16px;
    border: 1px solid var(--clr-border);
    box-shadow: 0 12px 40px rgba(23,29,60,.15);
    list-style: none;
    margin-top: -10px;
    margin-left: -5px;
}
/* Bridge gap for submenu hover */
.dropdown-submenu-seli::before {
    content: "";
    position: absolute;
    top: 0;
    left: -15px;
    width: 15px;
    height: 100%;
}
.dropdown-submenu-hover:hover .dropdown-submenu-seli { display: block; }
.dropdown-item-seli {
    display: flex;
    align-items: center;
    gap: 10px;
    width: 100%;
    padding: .65rem 1.25rem;
    color: var(--clr-primary-dk);
    font-weight: 500;
    font-size: .9rem;
    text-decoration: none;
    transition: all .2s ease;
    background: transparent;
    border: 0;
}
.dropdown-item-seli:hover {
    background: rgba(118,87,255,.08);
    color: var(--clr-primary);
    padding-left: 1.5rem;
}
.dropdown-item-seli.active-item {
    background: rgba(118,87,255,.12);
    color: var(--clr-primary);
    font-weight: 600;
}

/* Nav Chevron */
.nav-chevron {
    font-size: .65rem;
    opacity: .7;
    transition: transform .3s ease;
    vertical-align: middle;
}
.dropdown-hover:hover .nav-chevron {
    transform: rotate(180deg);
    opacity: 1;
}
.nav-dropdown-toggle { cursor: pointer; }

/* Mobile Toggler */
.navbar-toggler {
    border: none;
    background: none;
    padding: .5rem;
    display: flex;
    flex-direction: column;
    gap: 5px;
    cursor: pointer;
}
.navbar-toggler:focus { box-shadow: none; }
.toggler-bar {
    display: block;
    width: 24px;
    height: 2px;
    background: var(--clr-primary);
    border-radius: 99px;
    transition: all .3s ease;
}

/* Mobile */
@media (max-width: 991px) {
    body { padding-top: 78px; }
    .logo-img { height: 48px; }
    .navbar-collapse {
        background: #fff;
        border-radius: 16px;
        margin-top: .75rem;
        padding: 1rem;
        box-shadow: var(--shadow-md);
        border: 1px solid var(--clr-border);
    }
    .navbar-nav .nav-link { padding: .6rem 1rem !important; }
    .dropdown-hover { position: relative; }
    .dropdown-menu-seli {
        position: static;
        box-shadow: none;
        border: none;
        background: rgba(118,87,255,.05);
        border-radius: 12px;
        margin-top: .4rem;
        display: none;
        animation: none;
    }
    .dropdown-hover:hover .dropdown-menu-seli { display: block; }
    .btn-nav-cta { width: 100%; justify-content: center; margin-top: .5rem; }
    .navbar-nav { gap: 0 !important; }
}

@media (min-width: 992px) and (max-width: 1199px) {
    .navbar-nav .nav-link { font-size: .85rem; padding: .4rem .7rem !important; }
    .btn-nav-cta { font-size: .82rem; padding: 8px 16px; }
    .logo-img { height: 54px; }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const header = document.getElementById('mainHeader');
    window.addEventListener('scroll', function() {
        if (window.scrollY > 50) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
    });
});
</script>
    <main>
        
<section class="ref-hero">
    <div class="container text-center">
        <div class="section-badge mb-3"><i class="fas fa-th-large"></i> Referensi</div>
        <h1 class="section-title text-white mb-3">Pilih <span style="color:#c6b5ff;">Desain Website</span> yang Sesuai</h1>
        <p class="text-white-50 mb-0" style="font-size:1rem;">Pilih kategori untuk melihat contoh desain. Hubungi tim kami untuk berkonsultasi.</p>
    </div>
    <div class="ref-hero-wave"><svg viewBox="0 0 1440 60" preserveAspectRatio="none"><path d="M0,60 C360,0 1080,0 1440,60 L1440,60 L0,60 Z" fill="#f7f8ff"/></svg></div>
</section>

<div class="ref-main">

    @if (($portfolioProjects ?? collect())->isNotEmpty())
        <section class="container py-4" aria-label="Referensi proyek terbit">
            <div class="row g-4">
                @foreach ($portfolioProjects as $project)
                    <div class="col-lg-4 col-md-6"><article class="ref-card">
                        @if ($project->image_path)<div class="ref-card-img"><img src="{{ asset('storage/'.$project->image_path) }}" alt="{{ $project->name }}"></div>@endif
                        <div class="ref-card-foot"><span class="ref-card-name">{{ $project->name }}</span><p>{{ $project->summary }}</p><a href="{{ route('projects.show', $project->slug) }}">Detail proyek</a>@if ($project->url)<a href="{{ $project->url }}" target="_blank" rel="noopener">Lihat proyek</a>@endif</div>
                    </article></div>
                @endforeach
            </div>
        </section>
    @endif

    
    <div class="ref-pillar-bar">
        <button class="ref-pillar-btn active" onclick="switchPillar('web',this)">
            <i class="fas fa-globe"></i> Web Programming
        </button>
        <button class="ref-pillar-btn" onclick="switchPillar('app',this)">
            <i class="fas fa-laptop-code"></i> Software Development
        </button>
    </div>

    
    
    <div id="panel-web" class="ref-panel">
        <div class="container">
            
            <div class="ref-filter-wrap">
                <div class="ref-filter-label"><i class="fas fa-filter"></i> Kategori</div>
                <div class="ref-filter-pills">
                                        <button class="ref-pill active"
                            data-target="grid-web-cp"
                            onclick="switchCat(this,'panel-web','grid-web')">
                        <i class="fas fa-building"></i>Profil Perusahaan
                    </button>
                                        <button class="ref-pill "
                            data-target="grid-web-lp"
                            onclick="switchCat(this,'panel-web','grid-web')">
                        <i class="fas fa-bullseye"></i>Landing Page
                    </button>
                                        <button class="ref-pill "
                            data-target="grid-web-ec"
                            onclick="switchCat(this,'panel-web','grid-web')">
                        <i class="fas fa-shopping-cart"></i>E-Commerce
                    </button>
                                        <button class="ref-pill "
                            data-target="grid-web-wa"
                            onclick="switchCat(this,'panel-web','grid-web')">
                        <i class="fas fa-cogs"></i>Sistem / Aplikasi Web
                    </button>
                                        <button class="ref-pill "
                            data-target="grid-web-ed"
                            onclick="switchCat(this,'panel-web','grid-web')">
                        <i class="fas fa-graduation-cap"></i>Pendidikan
                    </button>
                                        <button class="ref-pill "
                            data-target="grid-web-gov"
                            onclick="switchCat(this,'panel-web','grid-web')">
                        <i class="fas fa-landmark"></i>Pemerintahan
                    </button>
                                    </div>
            </div>

            
                        <div id="grid-web-cp" class="ref-grid active">
                <div class="ref-grid-meta">
                    <span class="ref-grid-title"><i class="fas fa-building me-2"></i>Profil Perusahaan</span>
                    <a href="/contact" target="_blank" class="ref-btn-wa-sm">
                        <i class="fab fa-whatsapp"></i> Konsultasikan Kebutuhan
                    </a>
                </div>
                <div class="row g-4">
                                        <div class="col-lg-4 col-md-6">
                        <div class="ref-card">
                            <div class="ref-card-img">
                                <img src="/seli/images/projects/kontraktor.png"
                                     alt="Perusahaan Jasa Konstruksi"
                                     >
                            </div>
                            <div class="ref-card-foot">
                                <span class="ref-card-name">Perusahaan Jasa Konstruksi</span>
                            </div>
                        </div>
                    </div>
                                        <div class="col-lg-4 col-md-6">
                        <div class="ref-card">
                            <div class="ref-card-img">
                                <img src="/seli/images/projects/manufaktur.png"
                                     alt="Perusahaan Manufaktur"
                                     >
                            </div>
                            <div class="ref-card-foot">
                                <span class="ref-card-name">Perusahaan Manufaktur</span>
                            </div>
                        </div>
                    </div>
                                        <div class="col-lg-4 col-md-6">
                        <div class="ref-card">
                            <div class="ref-card-img">
                                <img src="/seli/images/projects/digital-marketing.png"
                                     alt="Agensi Pemasaran Digital"
                                     >
                            </div>
                            <div class="ref-card-foot">
                                <span class="ref-card-name">Agensi Pemasaran Digital</span>
                            </div>
                        </div>
                    </div>
                                        <div class="col-lg-4 col-md-6">
                        <div class="ref-card">
                            <div class="ref-card-img">
                                <img src="/seli/images/projects/startup-teknologi.png"
                                     alt="Startup Teknologi"
                                     >
                            </div>
                            <div class="ref-card-foot">
                                <span class="ref-card-name">Startup Teknologi</span>
                            </div>
                        </div>
                    </div>
                                        <div class="col-lg-4 col-md-6">
                        <div class="ref-card">
                            <div class="ref-card-img">
                                <img src="/seli/images/projects/konsultan-bisnis.png"
                                     alt="Konsultan Bisnis"
                                     >
                            </div>
                            <div class="ref-card-foot">
                                <span class="ref-card-name">Konsultan Bisnis</span>
                            </div>
                        </div>
                    </div>
                                        <div class="col-lg-4 col-md-6">
                        <div class="ref-card">
                            <div class="ref-card-img">
                                <img src="/seli/images/projects/perusahaan-logistik.png"
                                     alt="Perusahaan Logistik"
                                     >
                            </div>
                            <div class="ref-card-foot">
                                <span class="ref-card-name">Perusahaan Logistik</span>
                            </div>
                        </div>
                    </div>
                                    </div>
            </div>
                        <div id="grid-web-lp" class="ref-grid ">
                <div class="ref-grid-meta">
                    <span class="ref-grid-title"><i class="fas fa-bullseye me-2"></i>Landing Page</span>
                    <a href="/contact" target="_blank" class="ref-btn-wa-sm">
                        <i class="fab fa-whatsapp"></i> Konsultasikan Kebutuhan
                    </a>
                </div>
                <div class="row g-4">
                                        <div class="col-lg-4 col-md-6">
                        <div class="ref-card">
                            <div class="ref-card-img">
                                <img src="/seli/images/projects/jasa%20-website.png"
                                     alt="Landing Page Jasa Website"
                                     >
                            </div>
                            <div class="ref-card-foot">
                                <span class="ref-card-name">Landing Page Jasa Website</span>
                            </div>
                        </div>
                    </div>
                                        <div class="col-lg-4 col-md-6">
                        <div class="ref-card">
                            <div class="ref-card-img">
                                <img src="/seli/images/projects/online-kursus.png"
                                     alt="Produk Digital / Kursus"
                                     >
                            </div>
                            <div class="ref-card-foot">
                                <span class="ref-card-name">Produk Digital / Kursus</span>
                            </div>
                        </div>
                    </div>
                                        <div class="col-lg-4 col-md-6">
                        <div class="ref-card">
                            <div class="ref-card-img">
                                <img src="/seli/images/projects/eventr.png"
                                     alt="Event &amp; Seminar"
                                     >
                            </div>
                            <div class="ref-card-foot">
                                <span class="ref-card-name">Event &amp; Seminar</span>
                            </div>
                        </div>
                    </div>
                                        <div class="col-lg-4 col-md-6">
                        <div class="ref-card">
                            <div class="ref-card-img">
                                <img src="/seli/images/projects/properti.png"
                                     alt="Properti &amp; Real Estate"
                                     >
                            </div>
                            <div class="ref-card-foot">
                                <span class="ref-card-name">Properti &amp; Real Estate</span>
                            </div>
                        </div>
                    </div>
                                        <div class="col-lg-4 col-md-6">
                        <div class="ref-card">
                            <div class="ref-card-img">
                                <img src="/seli/images/projects/asuransi.png"
                                     alt="Asuransi"
                                     >
                            </div>
                            <div class="ref-card-foot">
                                <span class="ref-card-name">Asuransi</span>
                            </div>
                        </div>
                    </div>
                                        <div class="col-lg-4 col-md-6">
                        <div class="ref-card">
                            <div class="ref-card-img">
                                <img src="/seli/images/projects/jasa-service.png"
                                     alt="Jasa Servis"
                                     >
                            </div>
                            <div class="ref-card-foot">
                                <span class="ref-card-name">Jasa Servis</span>
                            </div>
                        </div>
                    </div>
                                    </div>
            </div>
                        <div id="grid-web-ec" class="ref-grid ">
                <div class="ref-grid-meta">
                    <span class="ref-grid-title"><i class="fas fa-shopping-cart me-2"></i>E-Commerce</span>
                    <a href="/contact" target="_blank" class="ref-btn-wa-sm">
                        <i class="fab fa-whatsapp"></i> Konsultasikan Kebutuhan
                    </a>
                </div>
                <div class="row g-4">
                                        <div class="col-lg-4 col-md-6">
                        <div class="ref-card">
                            <div class="ref-card-img">
                                <img src="/seli/images/projects/toko-fashion.png"
                                     alt="Toko Busana Daring"
                                     >
                            </div>
                            <div class="ref-card-foot">
                                <span class="ref-card-name">Toko Busana Daring</span>
                            </div>
                        </div>
                    </div>
                                        <div class="col-lg-4 col-md-6">
                        <div class="ref-card">
                            <div class="ref-card-img">
                                <img src="/seli/images/projects/toko-material.png"
                                     alt="Toko Material Bangunan"
                                     >
                            </div>
                            <div class="ref-card-foot">
                                <span class="ref-card-name">Toko Material Bangunan</span>
                            </div>
                        </div>
                    </div>
                                        <div class="col-lg-4 col-md-6">
                        <div class="ref-card">
                            <div class="ref-card-img">
                                <img src="/seli/images/projects/toko-elektronik.png"
                                     alt="Toko Elektronik"
                                     >
                            </div>
                            <div class="ref-card-foot">
                                <span class="ref-card-name">Toko Elektronik</span>
                            </div>
                        </div>
                    </div>
                                        <div class="col-lg-4 col-md-6">
                        <div class="ref-card">
                            <div class="ref-card-img">
                                <img src="/seli/images/projects/frozen-food.png"
                                     alt="Makanan dan Produk Beku"
                                     >
                            </div>
                            <div class="ref-card-foot">
                                <span class="ref-card-name">Makanan dan Produk Beku</span>
                            </div>
                        </div>
                    </div>
                                        <div class="col-lg-4 col-md-6">
                        <div class="ref-card">
                            <div class="ref-card-img">
                                <img src="/seli/images/projects/aksesoris-hp.png"
                                     alt="Aksesoris HP"
                                     >
                            </div>
                            <div class="ref-card-foot">
                                <span class="ref-card-name">Aksesoris HP</span>
                            </div>
                        </div>
                    </div>
                                        <div class="col-lg-4 col-md-6">
                        <div class="ref-card">
                            <div class="ref-card-img">
                                <img src="/seli/images/projects/petshop.png"
                                     alt="Perlengkapan Hewan"
                                     >
                            </div>
                            <div class="ref-card-foot">
                                <span class="ref-card-name">Perlengkapan Hewan</span>
                            </div>
                        </div>
                    </div>
                                    </div>
            </div>
                        <div id="grid-web-wa" class="ref-grid ">
                <div class="ref-grid-meta">
                    <span class="ref-grid-title"><i class="fas fa-cogs me-2"></i>Sistem / Aplikasi Web</span>
                    <a href="/contact" target="_blank" class="ref-btn-wa-sm">
                        <i class="fab fa-whatsapp"></i> Konsultasikan Kebutuhan
                    </a>
                </div>
                <div class="row g-4">
                                        <div class="col-lg-4 col-md-6">
                        <div class="ref-card">
                            <div class="ref-card-img">
                                <img src="/seli/images/projects/aplikasi%20POS.png"
                                     alt="Sistem POS"
                                     >
                            </div>
                            <div class="ref-card-foot">
                                <span class="ref-card-name">Sistem POS</span>
                            </div>
                        </div>
                    </div>
                                        <div class="col-lg-4 col-md-6">
                        <div class="ref-card">
                            <div class="ref-card-img">
                                <img src="/seli/images/projects/Jurnal.png"
                                     alt="Sistem Absensi"
                                     >
                            </div>
                            <div class="ref-card-foot">
                                <span class="ref-card-name">Sistem Absensi</span>
                            </div>
                        </div>
                    </div>
                                        <div class="col-lg-4 col-md-6">
                        <div class="ref-card">
                            <div class="ref-card-img">
                                <img src="/seli/images/projects/Inventori-dash.png"
                                     alt="Manajemen Inventaris"
                                     >
                            </div>
                            <div class="ref-card-foot">
                                <span class="ref-card-name">Manajemen Inventaris</span>
                            </div>
                        </div>
                    </div>
                                        <div class="col-lg-4 col-md-6">
                        <div class="ref-card">
                            <div class="ref-card-img">
                                <img src="/seli/images/projects/Stock.png"
                                     alt="Sistem Booking"
                                     >
                            </div>
                            <div class="ref-card-foot">
                                <span class="ref-card-name">Sistem Booking</span>
                            </div>
                        </div>
                    </div>
                                        <div class="col-lg-4 col-md-6">
                        <div class="ref-card">
                            <div class="ref-card-img">
                                <img src="/seli/images/projects/Menu.jpeg"
                                     alt="Kasir Restoran"
                                     >
                            </div>
                            <div class="ref-card-foot">
                                <span class="ref-card-name">Kasir Restoran</span>
                            </div>
                        </div>
                    </div>
                                        <div class="col-lg-4 col-md-6">
                        <div class="ref-card">
                            <div class="ref-card-img">
                                <img src="/seli/images/projects/PO.png"
                                     alt="Manajemen Proyek"
                                     >
                            </div>
                            <div class="ref-card-foot">
                                <span class="ref-card-name">Manajemen Proyek</span>
                            </div>
                        </div>
                    </div>
                                    </div>
            </div>
                        <div id="grid-web-ed" class="ref-grid ">
                <div class="ref-grid-meta">
                    <span class="ref-grid-title"><i class="fas fa-graduation-cap me-2"></i>Pendidikan</span>
                    <a href="/contact" target="_blank" class="ref-btn-wa-sm">
                        <i class="fab fa-whatsapp"></i> Konsultasikan Kebutuhan
                    </a>
                </div>
                <div class="row g-4">
                                        <div class="col-lg-4 col-md-6">
                        <div class="ref-card">
                            <div class="ref-card-img">
                                <img src="/seli/images/projects/perpustakaan.png"
                                     alt="Website Sekolah"
                                     >
                            </div>
                            <div class="ref-card-foot">
                                <span class="ref-card-name">Website Sekolah</span>
                            </div>
                        </div>
                    </div>
                                        <div class="col-lg-4 col-md-6">
                        <div class="ref-card">
                            <div class="ref-card-img">
                                <img src="/seli/images/projects/kampus.png"
                                     alt="Website Kampus"
                                     >
                            </div>
                            <div class="ref-card-foot">
                                <span class="ref-card-name">Website Kampus</span>
                            </div>
                        </div>
                    </div>
                                        <div class="col-lg-4 col-md-6">
                        <div class="ref-card">
                            <div class="ref-card-img">
                                <img src="/seli/images/projects/kursus-online.png"
                                     alt="Platform Kursus Online"
                                     >
                            </div>
                            <div class="ref-card-foot">
                                <span class="ref-card-name">Platform Kursus Online</span>
                            </div>
                        </div>
                    </div>
                                        <div class="col-lg-4 col-md-6">
                        <div class="ref-card">
                            <div class="ref-card-img">
                                <img src="/seli/images/projects/online-kursus.png"
                                     alt="Website Bimbel"
                                     >
                            </div>
                            <div class="ref-card-foot">
                                <span class="ref-card-name">Website Bimbel</span>
                            </div>
                        </div>
                    </div>
                                        <div class="col-lg-4 col-md-6">
                        <div class="ref-card">
                            <div class="ref-card-img">
                                <img src="/seli/images/projects/e-learning.png"
                                     alt="E-Learning"
                                     >
                            </div>
                            <div class="ref-card-foot">
                                <span class="ref-card-name">E-Learning</span>
                            </div>
                        </div>
                    </div>
                                        <div class="col-lg-4 col-md-6">
                        <div class="ref-card">
                            <div class="ref-card-img">
                                <img src="/seli/images/projects/perpustakaan.png"
                                     alt="Instansi Pendidikan"
                                     >
                            </div>
                            <div class="ref-card-foot">
                                <span class="ref-card-name">Instansi Pendidikan</span>
                            </div>
                        </div>
                    </div>
                                    </div>
            </div>
                        <div id="grid-web-gov" class="ref-grid ">
                <div class="ref-grid-meta">
                    <span class="ref-grid-title"><i class="fas fa-landmark me-2"></i>Pemerintahan</span>
                    <a href="/contact" target="_blank" class="ref-btn-wa-sm">
                        <i class="fab fa-whatsapp"></i> Konsultasikan Kebutuhan
                    </a>
                </div>
                <div class="row g-4">
                                        <div class="col-lg-4 col-md-6">
                        <div class="ref-card">
                            <div class="ref-card-img">
                                <img src="/seli/images/projects/pemkot.png"
                                     alt="Dinas Pemerintahan"
                                     >
                            </div>
                            <div class="ref-card-foot">
                                <span class="ref-card-name">Dinas Pemerintahan</span>
                            </div>
                        </div>
                    </div>
                                        <div class="col-lg-4 col-md-6">
                        <div class="ref-card">
                            <div class="ref-card-img">
                                <img src="/seli/images/projects/kelurahan.png"
                                     alt="Website Kelurahan/Desa"
                                     >
                            </div>
                            <div class="ref-card-foot">
                                <span class="ref-card-name">Website Kelurahan/Desa</span>
                            </div>
                        </div>
                    </div>
                                        <div class="col-lg-4 col-md-6">
                        <div class="ref-card">
                            <div class="ref-card-img">
                                <img src="/seli/images/projects/kemenkes.png"
                                     alt="Website Kementerian"
                                     >
                            </div>
                            <div class="ref-card-foot">
                                <span class="ref-card-name">Website Kementerian</span>
                            </div>
                        </div>
                    </div>
                                        <div class="col-lg-4 col-md-6">
                        <div class="ref-card">
                            <div class="ref-card-img">
                                <img src="/seli/images/projects/baznas-organisasi.png"
                                     alt="Organisasi Publik"
                                     >
                            </div>
                            <div class="ref-card-foot">
                                <span class="ref-card-name">Organisasi Publik</span>
                            </div>
                        </div>
                    </div>
                                        <div class="col-lg-4 col-md-6">
                        <div class="ref-card">
                            <div class="ref-card-img">
                                <img src="/seli/images/projects/pelayananpublik.png"
                                     alt="Layanan Masyarakat"
                                     >
                            </div>
                            <div class="ref-card-foot">
                                <span class="ref-card-name">Layanan Masyarakat</span>
                            </div>
                        </div>
                    </div>
                                        <div class="col-lg-4 col-md-6">
                        <div class="ref-card">
                            <div class="ref-card-img">
                                <img src="/seli/images/projects/informasi.png"
                                     alt="Portal Informasi"
                                     >
                            </div>
                            <div class="ref-card-foot">
                                <span class="ref-card-name">Portal Informasi</span>
                            </div>
                        </div>
                    </div>
                                    </div>
            </div>
                    </div>
    </div>

    
    <div id="panel-app" class="ref-panel d-none">
                <div class="container">
            <div class="ref-app-grid">
                                <div class="app-card">
                    <div class="app-card-img">
                        <img src="/seli/images/projects/gadjianku.webp" alt="HR &amp; Payroll System" >
                        <div class="app-card-overlay"></div>
                        <div class="app-card-icon-wrap" style="background:#1e91a8;"><i class="fas fa-user-clock"></i></div>
                    </div>
                    <div class="app-card-body">
                        <h5 class="app-card-title">HR &amp; Payroll System</h5>
                        <p class="app-card-desc">Sistem SDM: absensi, penggajian, dan manajemen karyawan.</p>
                        <ul class="app-card-list">
                                                        <li><i class="fas fa-check-circle"></i>Sistem Absensi GPS/Selfie</li>
                                                        <li><i class="fas fa-check-circle"></i>Payroll &amp; Slip Gaji Digital</li>
                                                        <li><i class="fas fa-check-circle"></i>Sistem Cuti &amp; Izin</li>
                                                        <li><i class="fas fa-check-circle"></i>Dashboard KPI Karyawan</li>
                                                        <li><i class="fas fa-check-circle"></i>Rekrutmen Online</li>
                                                        <li><i class="fas fa-check-circle"></i>Manajemen Data SDM</li>
                                                    </ul>
                        <a href="/contact" target="_blank" class="app-card-btn" style="--c:#1e91a8">
                            <i class="fab fa-whatsapp"></i> Konsultasi
                        </a>
                    </div>
                </div>
                                <div class="app-card">
                    <div class="app-card-img">
                        <img src="/seli/images/projects/ruparupa.webp" alt="POS &amp; Kasir System" >
                        <div class="app-card-overlay"></div>
                        <div class="app-card-icon-wrap" style="background:#177e93;"><i class="fas fa-cash-register"></i></div>
                    </div>
                    <div class="app-card-body">
                        <h5 class="app-card-title">POS &amp; Kasir System</h5>
                        <p class="app-card-desc">Point of sale modern untuk toko, restoran, dan ritel.</p>
                        <ul class="app-card-list">
                                                        <li><i class="fas fa-check-circle"></i>Kasir Restoran / Kafe</li>
                                                        <li><i class="fas fa-check-circle"></i>POS Minimarket &amp; Ritel</li>
                                                        <li><i class="fas fa-check-circle"></i>Manajemen Stok Real-Time</li>
                                                        <li><i class="fas fa-check-circle"></i>Laporan Penjualan Otomatis</li>
                                                        <li><i class="fas fa-check-circle"></i>Integrasi QRIS &amp; E-Wallet</li>
                                                        <li><i class="fas fa-check-circle"></i>Cetak Struk Digital</li>
                                                    </ul>
                        <a href="/contact" target="_blank" class="app-card-btn" style="--c:#177e93">
                            <i class="fab fa-whatsapp"></i> Konsultasi
                        </a>
                    </div>
                </div>
                                <div class="app-card">
                    <div class="app-card-img">
                        <img src="/seli/images/projects/padiumkm.webp" alt="Marketplace &amp; Platform" >
                        <div class="app-card-overlay"></div>
                        <div class="app-card-icon-wrap" style="background:#136e80;"><i class="fas fa-store-alt"></i></div>
                    </div>
                    <div class="app-card-body">
                        <h5 class="app-card-title">Marketplace &amp; Platform</h5>
                        <p class="app-card-desc">Platform multi-vendor B2B/B2C yang skalabel.</p>
                        <ul class="app-card-list">
                                                        <li><i class="fas fa-check-circle"></i>Marketplace B2B / B2C</li>
                                                        <li><i class="fas fa-check-circle"></i>Platform UMKM &amp; Koperasi</li>
                                                        <li><i class="fas fa-check-circle"></i>Integrasi Ongkir</li>
                                                        <li><i class="fas fa-check-circle"></i>Dompet Digital &amp; Saldo</li>
                                                        <li><i class="fas fa-check-circle"></i>Sistem Rating &amp; Review</li>
                                                        <li><i class="fas fa-check-circle"></i>Analytics Vendor</li>
                                                    </ul>
                        <a href="/contact" target="_blank" class="app-card-btn" style="--c:#136e80">
                            <i class="fab fa-whatsapp"></i> Konsultasi
                        </a>
                    </div>
                </div>
                                <div class="app-card">
                    <div class="app-card-img">
                        <img src="/seli/images/projects/pahamify.webp" alt="Edutech &amp; LMS" >
                        <div class="app-card-overlay"></div>
                        <div class="app-card-icon-wrap" style="background:#0f5e6e;"><i class="fas fa-graduation-cap"></i></div>
                    </div>
                    <div class="app-card-body">
                        <h5 class="app-card-title">Edutech &amp; LMS</h5>
                        <p class="app-card-desc">Platform belajar online dan manajemen konten pendidikan.</p>
                        <ul class="app-card-list">
                                                        <li><i class="fas fa-check-circle"></i>Platform Kursus Online (LMS)</li>
                                                        <li><i class="fas fa-check-circle"></i>Sistem Ujian &amp; Kuis</li>
                                                        <li><i class="fas fa-check-circle"></i>Sertifikat Otomatis</li>
                                                        <li><i class="fas fa-check-circle"></i>Live Class &amp; Webinar</li>
                                                        <li><i class="fas fa-check-circle"></i>Progress Tracking Siswa</li>
                                                        <li><i class="fas fa-check-circle"></i>Manajemen Konten</li>
                                                    </ul>
                        <a href="/contact" target="_blank" class="app-card-btn" style="--c:#0f5e6e">
                            <i class="fab fa-whatsapp"></i> Konsultasi
                        </a>
                    </div>
                </div>
                                <div class="app-card">
                    <div class="app-card-img">
                        <img src="/seli/images/projects/reddorz.webp" alt="Booking &amp; Reservasi" >
                        <div class="app-card-overlay"></div>
                        <div class="app-card-icon-wrap" style="background:#0a4e5c;"><i class="fas fa-calendar-check"></i></div>
                    </div>
                    <div class="app-card-body">
                        <h5 class="app-card-title">Booking &amp; Reservasi</h5>
                        <p class="app-card-desc">Sistem pemesanan online real-time dengan notifikasi otomatis.</p>
                        <ul class="app-card-list">
                                                        <li><i class="fas fa-check-circle"></i>Booking Hotel &amp; Villa</li>
                                                        <li><i class="fas fa-check-circle"></i>Reservasi Kendaraan</li>
                                                        <li><i class="fas fa-check-circle"></i>Booking Dokter Online</li>
                                                        <li><i class="fas fa-check-circle"></i>Antrian Online Salon</li>
                                                        <li><i class="fas fa-check-circle"></i>Reservasi Paket Wisata</li>
                                                        <li><i class="fas fa-check-circle"></i>Booking Meeting Room</li>
                                                    </ul>
                        <a href="/contact" target="_blank" class="app-card-btn" style="--c:#0a4e5c">
                            <i class="fab fa-whatsapp"></i> Konsultasi
                        </a>
                    </div>
                </div>
                                <div class="app-card">
                    <div class="app-card-img">
                        <img src="/seli/images/projects/urvesmartoffice.webp" alt="Project Management" >
                        <div class="app-card-overlay"></div>
                        <div class="app-card-icon-wrap" style="background:#07414d;"><i class="fas fa-tasks"></i></div>
                    </div>
                    <div class="app-card-body">
                        <h5 class="app-card-title">Project Management</h5>
                        <p class="app-card-desc">Manajemen proyek dan kolaborasi tim yang produktif.</p>
                        <ul class="app-card-list">
                                                        <li><i class="fas fa-check-circle"></i>Task Management &amp; Kanban</li>
                                                        <li><i class="fas fa-check-circle"></i>Manajemen Dokumen</li>
                                                        <li><i class="fas fa-check-circle"></i>Internal Chat Tim</li>
                                                        <li><i class="fas fa-check-circle"></i>Timeline &amp; Gantt Chart</li>
                                                        <li><i class="fas fa-check-circle"></i>Approval &amp; Workflow</li>
                                                        <li><i class="fas fa-check-circle"></i>Dashboard Progres</li>
                                                    </ul>
                        <a href="/contact" target="_blank" class="app-card-btn" style="--c:#07414d">
                            <i class="fab fa-whatsapp"></i> Konsultasi
                        </a>
                    </div>
                </div>
                            </div>
        </div>
    </div>

</div>



<style>
/* HERO */
.ref-hero{background:linear-gradient(135deg,#7657ff 0%,#171d3c 100%);padding:110px 0 60px;position:relative;overflow:hidden;}
.ref-hero-wave{position:absolute;bottom:0;left:0;right:0;}
.ref-hero-wave svg{display:block;width:100%;height:60px;}

/* MAIN */
.ref-main{background:#f7f8ff;padding-bottom:60px;}

/* PILLAR BAR */
.ref-pillar-bar{display:flex;justify-content:center;gap:0;border-bottom:2px solid #d9ddf0;padding:0 24px;background:#fff;}
.ref-pillar-btn{padding:16px 40px;border:none;background:transparent;color:#62677d;font-weight:700;font-size:.95rem;cursor:pointer;display:inline-flex;align-items:center;gap:9px;border-bottom:3px solid transparent;margin-bottom:-2px;transition:all .25s;}
.ref-pillar-btn:hover{color:#7657ff;}
.ref-pillar-btn.active{color:#7657ff;border-bottom-color:#7657ff;}

/* PANEL */
.ref-panel{padding:32px 0 0;}

/* FILTER */
.ref-filter-wrap{display:flex;align-items:flex-start;gap:16px;margin-bottom:28px;padding:20px 0 0;}
.ref-filter-label{font-size:.78rem;font-weight:700;color:#7657ff;text-transform:uppercase;letter-spacing:.8px;padding-top:10px;white-space:nowrap;flex-shrink:0;}
.ref-filter-pills{display:flex;flex-wrap:wrap;gap:8px;}
.ref-pill{display:inline-flex;align-items:center;gap:6px;padding:7px 14px;border-radius:99px;border:1.5px solid #c6b5ff;background:#fff;color:#454960;font-size:.8rem;font-weight:600;cursor:pointer;transition:all .2s;white-space:nowrap;}
.ref-pill i{font-size:.78rem;}
.ref-pill:hover{border-color:#7657ff;color:#7657ff;background:#f0edff;}
.ref-pill.active{background:#7657ff;color:#fff;border-color:#7657ff;box-shadow:0 3px 12px rgba(118,87,255,.3);}

/* GRID META */
.ref-grid{display:none;}
.ref-grid.active{display:block;animation:fadeUp .3s ease both;}
@keyframes fadeUp{from{opacity:0;transform:translateY(10px)}to{opacity:1;transform:none}}
.ref-grid-meta{display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;padding-bottom:16px;border-bottom:1.5px solid #d9ddf0;}
.ref-grid-title{font-size:1.1rem;font-weight:800;color:#171d3c;}
.ref-btn-wa-sm{display:inline-flex;align-items:center;gap:7px;padding:9px 20px;border-radius:99px;background:#c8ff58;color:#fff;font-weight:700;font-size:.82rem;text-decoration:none;transition:all .25s;}
.ref-btn-wa-sm:hover{background:#7657ff;color:#fff;transform:translateY(-2px);}

/* REF CARDS â€” like buatwebsite-ku.com style */
.ref-card{background:#fff;border-radius:12px;overflow:hidden;border:1.5px solid #e8f0f2;transition:all .28s;cursor:default;}
.ref-card:hover{transform:translateY(-5px);box-shadow:0 14px 40px rgba(23,29,60,.12);border-color:rgba(118,87,255,.35);}
.ref-card-img{overflow:hidden;height:210px;background:#f0edff;}
.ref-card-img img{width:100%;height:100%;object-fit:contain;display:block;transition:transform .5s ease;pointer-events:none;padding:10px;}
.ref-card:hover .ref-card-img img{transform:scale(1.04);}
.ref-card-foot{padding:14px 16px;border-top:1px solid #f0edff;}
.ref-card-name{font-size:.9rem;font-weight:700;color:#7657ff;line-height:1.3;}

/* APP CARDS */
.ref-app-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:24px;padding-top:32px;}
.app-card{background:#fff;border-radius:16px;overflow:hidden;border:1.5px solid #d9ddf0;transition:all .3s;display:flex;flex-direction:column;}
.app-card:hover{transform:translateY(-6px);box-shadow:0 16px 45px rgba(23,29,60,.13);border-color:rgba(118,87,255,.35);}
.app-card-img{position:relative;height:260px;overflow:hidden;background:#f0edff;}
.app-card-img img{width:100%;height:100%;object-fit:contain;display:block;transition:transform .45s;padding:15px;}
.app-card:hover .app-card-img img{transform:scale(1.04);}
.app-card-overlay{display:none;}
.app-card-icon-wrap{position:absolute;bottom:14px;left:16px;width:40px;height:40px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1rem;color:#fff;box-shadow:0 4px 12px rgba(0,0,0,.25);}
.app-card-body{padding:18px 20px;flex:1;display:flex;flex-direction:column;}
.app-card-title{font-size:1rem;font-weight:800;color:#171d3c;margin-bottom:6px;}
.app-card-desc{font-size:.8rem;color:#62677d;line-height:1.6;margin-bottom:14px;}
.app-card-list{list-style:none;padding:0;margin:0 0 16px;display:flex;flex-direction:column;gap:5px;flex:1;}
.app-card-list li{display:flex;align-items:center;gap:8px;font-size:.78rem;color:#454960;}
.app-card-list li i{color:#7657ff;font-size:.65rem;flex-shrink:0;}
.app-card-btn{display:inline-flex;align-items:center;gap:7px;padding:10px 18px;border-radius:99px;background:var(--c,#7657ff);color:#fff;font-weight:700;font-size:.82rem;text-decoration:none;transition:all .25s;align-self:flex-start;}
.app-card-btn:hover{filter:brightness(1.12);color:#fff;transform:translateY(-2px);}

/* CTA */
.cta-section{background:linear-gradient(135deg,#7657ff,#171d3c);}

/* RESPONSIVE */
@media(max-width:991px){
    .ref-app-grid{grid-template-columns:repeat(2,1fr);}
    .ref-card-img{height:180px;}
}
@media(max-width:768px){
    .ref-hero{padding:90px 0 50px;}
    .ref-pillar-btn{padding:13px 18px;font-size:.85rem;}
    .ref-filter-wrap{flex-direction:column;gap:10px;}
    .ref-card-img{height:155px;}
    .ref-app-grid{grid-template-columns:1fr;gap:16px;}
}
</style>

<script>
function switchPillar(pillar,btn){
    document.querySelectorAll('.ref-pillar-btn').forEach(b=>b.classList.remove('active'));
    document.querySelectorAll('.ref-panel').forEach(p=>p.classList.add('d-none'));
    btn.classList.add('active');
    document.getElementById('panel-'+pillar).classList.remove('d-none');
}
function switchCat(btn,panelId,gridPrefix){
    const panel=document.getElementById(panelId);
    panel.querySelectorAll('.ref-pill').forEach(b=>b.classList.remove('active'));
    btn.classList.add('active');
    panel.querySelectorAll('.ref-grid').forEach(g=>g.classList.remove('active'));
    document.getElementById(btn.dataset.target).classList.add('active');
}
</script>
    </main>

    <!-- resources/views/layouts/footer.blade.php -->
<footer id="mainFooter">
    <!-- Top Wave -->
    <div class="footer-wave">
        <svg viewBox="0 0 1440 80" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
            <path d="M0,40 C360,80 1080,0 1440,40 L1440,80 L0,80 Z" fill="#171d3c"/>
        </svg>
    </div>

    <div class="footer-body">
        <div class="container">
            <div class="row g-5">

                <!-- Brand Column -->
                <div class="col-lg-4 col-md-6">
                    <a href="/" class="footer-logo-link">
                        <img src="/seli/images/logo.png" alt="SELI"
                             height="70" class="footer-brand-logo mb-4"
                             
                             style="filter:brightness(0) invert(1); max-height:70px; object-fit:contain;">
                    </a>
                    <p class="footer-desc">
                        PT Semanggi Lentera Indonesia adalah partner transformasi digital terpercaya yang menghadirkan solusi IT inovatif, dari pengembangan website hingga sistem enterprise kompleks.
                    </p>
                </div>

                <!-- Quick Links -->
                <div class="col-lg-2 col-md-6 col-6">
                    <h6 class="footer-heading">Navigasi</h6>
                    <ul class="footer-links">
                        <li><a href="/">Beranda</a></li>
                        <li><a href="/about">Tentang Kami</a></li>
                        <li><a href="/services">Layanan</a></li>
                        <li><a href="/products">Produk</a></li>
                        <li><a href="/projects">Referensi</a></li>
                        <li><a href="/blogs">Blog</a></li>
                        <li><a href="/contact">Kontak</a></li>
                    </ul>
                </div>

                <!-- Services -->
                <div class="col-lg-3 col-md-6 col-6">
                    <h6 class="footer-heading">Layanan</h6>
                    <ul class="footer-links">
                                                                        <li>
                            <a href="/services/software-development">Software Development</a>
                        </li>
                                                <li>
                            <a href="/services/web-programming">Web Programming</a>
                        </li>
                                            </ul>
                </div>

                <!-- Contact -->
                <div class="col-lg-3 col-md-6">
                    <h6 class="footer-heading">Kontak Kami</h6>
                    <ul class="footer-contact-list">
                        <li>
                            <span class="contact-icon"><i class="fas fa-map-marker-alt"></i></span>
                            <span>Jln. Ngadinegaran MJ III No. 144, Mantrijeron, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55143</span>
                        </li>
                        <li>
                            <span class="contact-icon"><i class="fas fa-phone"></i></span>
                            <span>Nomor telepon tersedia melalui konsultasi</span>
                        </li>
                        <li>
                            <span class="contact-icon"><i class="fab fa-whatsapp"></i></span>
                            <a href="/contact" target="_blank">Lihat informasi kontak</a>
                        </li>
                        <li>
                            <span class="contact-icon"><i class="fas fa-envelope"></i></span>
                            <a href="mailto:selicorp@selicorp.com">selicorp@selicorp.com</a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Bottom Bar -->
            <div class="footer-bottom">
                <div class="text-center">
                    <p class="mb-0">
                        &copy; 2026 <strong>PT Semanggi Lentera Indonesia</strong>. Hak Cipta Dilindungi.
                    </p>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- Floating WhatsApp Button -->
<a href="/contact" class="whatsapp-float" aria-label="Konsultasi Sekarang">
    <i class="fab fa-whatsapp"></i>
    <span class="wa-float-label">Konsultasi Sekarang</span>
</a>

<style>
/* =============================================
   FOOTER
============================================= */
#mainFooter {
    margin-top: 0;
}

.footer-wave {
    display: block;
    line-height: 0;
    margin-bottom: -2px;
}
.footer-wave svg {
    width: 100%;
    display: block;
    height: 70px;
}

.footer-body {
    background-color: #171d3c;
    padding: 60px 0 0;
}

.footer-logo {
    filter: brightness(10) grayscale(1);
    transition: filter .3s ease;
    max-height: 56px;
    object-fit: contain;
}
.footer-logo:hover { filter: none; }
.footer-logo-link { display: inline-block; }

.footer-desc {
    color: rgba(255,255,255,.7);
    font-size: .9rem;
    line-height: 1.7;
    max-width: 300px;
}

.footer-heading {
    color: #fff;
    font-weight: 700;
    font-size: .85rem;
    letter-spacing: 1.2px;
    text-transform: uppercase;
    margin-bottom: 1.25rem;
    position: relative;
    padding-bottom: .6rem;
}
.footer-heading::after {
    content: '';
    position: absolute;
    bottom: 0; left: 0;
    width: 28px;
    height: 2px;
    background: var(--clr-primary-lt, #c6b5ff);
    border-radius: 99px;
}

.footer-links {
    list-style: none;
    padding: 0; margin: 0;
}
.footer-links li {
    margin-bottom: .6rem;
}
.footer-links a {
    color: rgba(255,255,255,.65);
    text-decoration: none;
    font-size: .88rem;
    transition: all .25s ease;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.footer-links a::before {
    content: '\203A';
    opacity: 0;
    transform: translateX(-5px);
    transition: all .25s ease;
    color: #c6b5ff;
}
.footer-links a:hover {
    color: #fff;
    padding-left: 6px;
}
.footer-links a:hover::before {
    opacity: 1;
    transform: translateX(0);
}

/* Social Buttons */
.footer-socials { display: flex; gap: 10px; }
.social-btn {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    border: 1px solid rgba(255,255,255,.2);
    display: flex;
    align-items: center;
    justify-content: center;
    color: rgba(255,255,255,.7);
    text-decoration: none;
    font-size: 1rem;
    transition: all .3s ease;
    background: rgba(255,255,255,.06);
}
.social-btn:hover {
    background: var(--clr-primary, #7657ff);
    border-color: var(--clr-primary, #7657ff);
    color: #fff;
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(118,87,255,.4);
}

/* Contact List */
.footer-contact-list {
    list-style: none;
    padding: 0; margin: 0;
}
.footer-contact-list li {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    margin-bottom: 1rem;
    color: rgba(255,255,255,.7);
    font-size: .88rem;
    line-height: 1.55;
}
.contact-icon {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    background: rgba(118,87,255,.3);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    color: #c6b5ff;
    font-size: .85rem;
    margin-top: 1px;
}
.footer-contact-list a {
    color: rgba(255,255,255,.7);
    text-decoration: none;
    transition: color .25s;
}
.footer-contact-list a:hover { color: #fff; }

/* Bottom Bar */
.footer-bottom {
    border-top: 1px solid rgba(255,255,255,.1);
    margin-top: 50px;
    padding: 24px 0;
    color: rgba(255,255,255,.55);
    font-size: .85rem;
}
.footer-bottom strong { color: rgba(255,255,255,.9); }

@media (max-width: 576px) {
    .footer-body { padding-top: 40px; }
    .footer-socials { flex-wrap: wrap; }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Footer submenu toggle (legacy)
    const footerToggle = document.querySelector('.footer-toggle');
    const footerSubmenu = document.querySelector('.footer-submenu');
    if (footerToggle && footerSubmenu) {
        footerToggle.addEventListener('click', function() {
            footerSubmenu.style.display = footerSubmenu.style.display === 'block' ? 'none' : 'block';
        });
    }
});
</script>
    <!-- Bootstrap 5 JS -->
    <script src="/seli/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Scroll Reveal Script -->
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry, i) => {
                if (entry.isIntersecting) {
                    const delay = entry.target.dataset.delay || 0;
                    setTimeout(() => {
                        entry.target.classList.add('visible');
                    }, delay);
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });

        document.querySelectorAll('.reveal, .reveal-left, .reveal-right').forEach((el, i) => {
            if (!el.dataset.delay) el.dataset.delay = (i % 4) * 80;
            observer.observe(el);
        });
    });
    </script>
    <link rel="stylesheet" href="/seli/css/cosmic-system.css">
</body>

<!-- Mirrored from http://selicorp.com/projects by HTTrack Website Copier/3.x [XR&CO], Mon, 16 Nov 2026 08:12:09 GMT -->
</html>




