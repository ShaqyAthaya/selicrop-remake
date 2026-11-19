<!DOCTYPE html>
<html lang="id">

<!-- Mirrored from http://selicorp.com/blogs/pentingnya-website-responsif-di-tahun-ini by HTTrack Website Copier/3.x [XR&CO], Mon, 16 Nov 2026 08:12:16 GMT -->
<!-- Added by HTTrack --><meta http-equiv="content-type" content="text/html;charset=utf-8" /><!-- /Added by HTTrack -->
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pentingnya Website Responsif di Tahun Ini - PT Semanggi Lentera Indonesia</title>
    <meta name="description" content="PT Semanggi Lentera Indonesia - Solusi digital terpercaya untuk transformasi bisnis Anda. Software Development dan Web Programming.">
    <link rel="icon" href="/seli/favicon.ico" type="image/x-icon">
    <link rel="canonical" href="pentingnya-website-responsif-di-tahun-ini.html">

    <!-- Open Graph / Social Sharing -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="Pentingnya Website Responsif di Tahun Ini - PT Semanggi Lentera Indonesia">
    <meta property="og:description" content="PT Semanggi Lentera Indonesia - Solusi digital terpercaya untuk transformasi bisnis Anda.">
    <meta property="og:url" content="pentingnya-website-responsif-di-tahun-ini.html">
    <meta property="og:image" content="/seli/images/logo.png">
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
                <img src="/seli/images/logo.png" alt="SELI Logo" height="50" class="logo-img">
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
                        <a class="nav-link " href="/projects">Referensi</a>
                    </li>

                    
                    <li class="nav-item">
                        <a class="nav-link active" href="/blogs">Blog</a>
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
        
<!-- Breadcrumb -->
<section class="breadcrumb-section py-3 bg-light">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item"><a href="/">Beranda</a></li>
                <li class="breadcrumb-item"><a href="/blogs">Blog</a></li>
                                <li class="breadcrumb-item">
                    <a href="category/teknologi">
                        Teknologi
                    </a>
                </li>
                                <li class="breadcrumb-item active" aria-current="page">Pentingnya Website Responsif di Tahun Ini</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Post Detail Section -->
<section class="post-detail-section py-5">
    <div class="container">
        <!-- Alert Container (Global) -->
        <div id="alert-container-global" class="mb-4"></div>
        
        <div class="row justify-content-center">
            <!-- Post Content -->
            <div class="col-lg-8">
                <article class="post-wrapper">
                    <!-- Title -->
                    <h1 class="post-title mb-3">{{ isset($post) ? $post->title : 'Pentingnya Website Responsif di Tahun Ini' }}</h1>

                    <!-- Meta Info -->
                    <div class="post-meta d-flex flex-wrap align-items-center gap-3 pb-3 mb-4 border-bottom">
                                                <div class="author-info d-flex align-items-center">
                            <div class="author-avatar me-2">
                                <i class="fas fa-user-circle" style="color: #7657ff;"></i>
                            </div>
                            <strong>Super Admin</strong>
                        </div>
                                                
                                                <div class="post-date">
                            <i class="fas fa-calendar-alt me-1" style="color: #7657ff;"></i>
                            <span>{{ isset($post) ? $post->published_at?->format('d M Y') : '30 Apr 2026' }}</span>
                        </div>
                                                
                        <div class="read-time">
                            <i class="fas fa-clock me-1" style="color: #7657ff;"></i>
                            <span>1 min read</span>
                        </div>
                    </div>

                    <!-- Featured Image -->
                                        <div class="featured-image mb-4">
                        <img src="/seli/storage/posts/jcNDq59s4BMNBhNrMRAAUPuOFWgkViS7EmVPD5UE.html" 
                             alt="Pentingnya Website Responsif di Tahun Ini" 
                             class="img-fluid rounded"
                             >
                    </div>
                    
                    <!-- âœ… POST CONTENT DIPERBAIKI DI SINI -->
                    <div class="post-content mb-5">
                        @if (isset($post))
                            <div style="white-space: pre-wrap">{{ $post->body }}</div>
                        @else
                        <p>Sebagian besar akses internet saat ini dilakukan melalui perangkat mobile. Oleh karena itu, memiliki website yang responsif bukan lagi pilihan, melainkan keharusan.</p>
<p>Website responsif secara otomatis menyesuaikan tampilan sesuai ukuran layar perangkat pengunjung, baik desktop, tablet, maupun smartphone. Ini memastikan pengalaman pengguna yang optimal di semua perangkat.</p>
<h3>Mengapa Website Responsif Penting?</h3>
<ul>
<li><strong>Pengalaman Pengguna Lebih Baik</strong> &mdash; Pengunjung tidak perlu zoom in/out untuk membaca konten.</li>
<li><strong>SEO Lebih Baik</strong> &mdash; Google memprioritaskan website mobile-friendly di hasil pencarian.</li>
<li><strong>Konversi Lebih Tinggi</strong> &mdash; Website yang mudah digunakan meningkatkan kemungkinan pengunjung menjadi pelanggan.</li>
<li><strong>Biaya Maintenance Lebih Rendah</strong> &mdash; Satu website untuk semua perangkat, tidak perlu versi desktop dan mobile terpisah.</li>
</ul>
<p>Jika website bisnis Anda belum responsif, sekarang adalah waktu yang tepat untuk melakukan upgrade. Hubungi kami untuk konsultasi gratis!</p>
                        @endif
                    </div>

                    <!-- Tags -->
                    
                    <!-- Share Section -->
                    <div class="post-share mb-5 p-4 bg-light rounded">
                        <h6 class="fw-bold mb-3">
                            <i class="fas fa-share-alt me-2" style="color: #7657ff;"></i>Bagikan Artikel:
                        </h6>
                        <div class="d-flex gap-2 flex-wrap">
                            <a href="https://www.facebook.com/sharer/sharer.php?u=http%3A%2F%2Fselicorp.com%2Fblogs%2Fpentingnya-website-responsif-di-tahun-ini" 
                               target="_blank" 
                               class="btn btn-primary btn-sm">
                                <i class="fab fa-facebook-f me-2"></i>Facebook
                            </a>
                            
                            <a href="https://wa.me/?text=Pentingnya+Website+Responsif+di+Tahun+Ini+-+http%3A%2F%2Fselicorp.com%2Fblogs%2Fpentingnya-website-responsif-di-tahun-ini" 
                               target="_blank" 
                               class="btn btn-success btn-sm">
                                <i class="fab fa-whatsapp me-2"></i>WhatsApp
                            </a>
                            <button onclick="copyToClipboard('pentingnya-website-responsif-di-tahun-ini.html')" 
                                    class="btn btn-secondary btn-sm">
                                <i class="fas fa-link me-2"></i>Salin Tautan
                            </button>
                        </div>
                    </div>

                    <!-- Author Box -->
                                        <div class="author-box p-4 bg-light rounded mb-5">
                        <div class="d-flex align-items-start">
                            <div class="author-avatar me-3">
                                <i class="fas fa-user-circle fa-4x" style="color: #7657ff;"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h5 class="fw-bold mb-2">Super Admin</h5>
                                <p class="text-muted mb-0">
                                    Penulis artikel di PT Semanggi Lentera Indonesia
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Navigation -->
                    <div class="post-navigation d-flex justify-content-between gap-3 mb-5">
                        <a href="/blogs" class="btn btn-outline-custom">
                            <i class="fas fa-arrow-left me-2"></i>Kembali ke Blog
                        </a>
                    </div>

                    <!-- Comments Section -->
                    <div class="comments-section">
                        <h4 class="fw-bold mb-4">
                            <i class="fas fa-comments me-2" style="color: #7657ff;"></i>
                            Komentar (0)
                        </h4>

                        <!-- Comment Form -->
                        <div class="comment-form-wrapper mb-5 p-4 bg-light rounded">
                            <h5 class="fw-bold mb-3">Tinggalkan Komentar</h5>
                            
                            <!-- Alert Messages -->
                            <div id="alert-container" class="mb-3"></div>
                            
                            
                            
                            
                            <form action="http://selicorp.com/blogs/pentingnya-website-responsif-di-tahun-ini/comments" method="POST" id="commentForm">
                                <input type="hidden" name="_token" value="Bvpm42hG2a2XfUWuJtJMeNIXTPNwfdHGtzkQDOnD" autocomplete="off">                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="name" class="form-label">Nama <span class="text-danger">*</span></label>
                                        <input type="text" 
                                               class="form-control " 
                                               id="name" 
                                               name="name" 
                                               value="{{ $search ?? "" }}"
                                               placeholder="Masukkan nama Anda"
                                               required>
                                                                            </div>
                                    <div class="col-md-6">
                                        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                        <input type="email" 
                                               class="form-control " 
                                               id="email" 
                                               name="email" 
                                               value="{{ $search ?? "" }}"
                                               placeholder="email@example.com"
                                               required>
                                                                                <small class="text-muted">Email tidak akan ditampilkan</small>
                                    </div>
                                    <div class="col-12">
                                        <label for="comment" class="form-label">Komentar <span class="text-danger">*</span></label>
                                        <textarea class="form-control " 
                                                  id="comment" 
                                                  name="comment" 
                                                  rows="5" 
                                                  placeholder="Tulis komentar Anda..."
                                                  required></textarea>
                                                                                <div class="d-flex justify-content-between mt-2">
                                            <small class="text-muted">Maksimal 1000 kata</small>
                                            <small class="text-muted" id="wordCount">0 kata</small>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-custom px-4">
                                            <i class="fas fa-paper-plane me-2"></i>Kirim Komentar
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <!-- Comments List -->
                                                <div class="text-center py-5">
                            <i class="fas fa-comments fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Belum ada komentar. Jadilah yang pertama berkomentar!</p>
                        </div>
                                            </div>
                </article>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <aside class="blog-sidebar">
                    <!-- Recent Posts -->
                    
                    <!-- Categories Widget -->
                                        <div class="sidebar-widget mb-4">
                        <h5 class="widget-title fw-bold mb-4">
                            <i class="fas fa-folder me-2" style="color: #7657ff;"></i>Kategori
                        </h5>
                        <div class="categories-list">
                                                        <a href="category/teknologi" class="category-item d-flex justify-content-between align-items-center mb-2">
                                <span>Teknologi</span>
                                <span class="badge badge-custom">1</span>
                            </a>
                                                    </div>
                    </div>
                    
                    <!-- CTA Widget -->
                    <div class="sidebar-widget cta-widget p-4 text-center">
                        <i class="fas fa-phone-alt fa-3x mb-3" style="color: #7657ff;"></i>
                        <h5 class="fw-bold mb-3">Butuh Bantuan?</h5>
                        <p class="mb-4">Hubungi kami untuk konsultasi IT dan sistem informasi</p>
                        <a href="/contact" target="_blank" class="btn btn-custom w-100">
                            <i class="fab fa-whatsapp me-2"></i>Hubungi Kami
                        </a>
                    </div>
                </aside>
            </div>
        </div>
    </div>
</section>

<!-- Related Posts Section -->

<style>
/* Breadcrumb */
.breadcrumb-section {
    box-shadow: 0 2px 5px rgba(23,29,60,0.05);
}

.breadcrumb-item a {
    color: #7657ff;
    text-decoration: none;
}

.breadcrumb-item a:hover {
    color: #171d3c;
    text-decoration: underline;
}

/* Custom Button Styles */
.btn-custom {
    background-color: #7657ff;
    border-color: #7657ff;
    color: #FFFFFF;
    transition: all 0.3s ease;
}

.btn-custom:hover {
    background-color: #171d3c;
    border-color: #171d3c;
    color: #FFFFFF;
}

.btn-custom:focus {
    background-color: #7657ff;
    border-color: #7657ff;
    color: #FFFFFF;
    box-shadow: 0 0 0 0.2rem rgba(118,87,255,0.25);
}

.btn-outline-custom {
    border: 2px solid #7657ff;
    color: #7657ff;
    background-color: transparent;
    transition: all 0.3s ease;
}

.btn-outline-custom:hover {
    background-color: #7657ff;
    border-color: #7657ff;
    color: #FFFFFF;
}

.badge-custom {
    background-color: #7657ff;
    color: #FFFFFF;
}

/* Post Wrapper */
.post-wrapper {
    background: white;
    padding: 35px;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(23,29,60,0.08);
}

.post-header {
    margin-bottom: 0;
}

.post-categories {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.category-badge {
    background: #FFFFFF;
    color: #7657ff;
    padding: 5px 14px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    border: 2px solid #7657ff;
    display: inline-block;
}

.category-badge-small {
    background: #FFFFFF;
    color: #7657ff;
    padding: 5px 14px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    border: 2px solid #7657ff;
    display: inline-block;
}

.post-title {
    font-size: 1.95rem;
    font-weight: 700;
    color: #171d3c;
    line-height: 1.3;
}

.post-meta {
    color: #171d3c;
    font-size: 0.85rem;
}

.author-info {
    color: #171d3c;
}

.author-avatar i {
    font-size: 1.3rem;
}

.author-info strong {
    color: #171d3c;
    font-size: 0.9rem;
}

/* Featured Image */
.featured-image {
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(23,29,60,0.1);
    position: relative;
    width: 100%;
    padding-top: 56.25%; /* 16:9 Aspect Ratio */
    background: #FFFFFF;
}

.featured-image img {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* Post Content */
.post-content {
    font-size: 1.1rem;
    line-height: 1.8;
    color: #171d3c;
}

.post-content p {
    margin-bottom: 1.5rem;
}

.post-content h2,
.post-content h3,
.post-content h4 {
    margin-top: 2rem;
    margin-bottom: 1rem;
    color: #171d3c;
    font-weight: 700;
}

/* Tags */
.tag-badge {
    display: inline-block;
    background: #FFFFFF;
    color: #171d3c;
    padding: 6px 15px;
    border-radius: 15px;
    font-size: 0.9rem;
    font-weight: 500;
}

/* Author Box */
.author-box {
    border-left: 4px solid #7657ff;
}

/* Comments Section */
.comments-section {
    margin-top: 40px;
    padding-top: 40px;
    border-top: 2px solid #FFFFFF;
}

.comment-form-wrapper {
    border: 2px solid #7657ff;
}

.comment-form-wrapper .form-control:focus {
    border-color: #7657ff;
    box-shadow: 0 0 0 0.2rem rgba(118,87,255,0.25);
}

.comment-item {
    transition: all 0.3s ease;
}

.comment-item:hover {
    box-shadow: 0 3px 10px rgba(23,29,60,0.1);
    transform: translateX(5px);
}

.comment-avatar img {
    object-fit: cover;
}

/* Sidebar */
.blog-sidebar {
    /* Removed sticky positioning - sidebar stays in normal flow */
}

.sidebar-widget {
    background: white;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 3px 10px rgba(23,29,60,0.08);
}

.widget-title {
    color: #171d3c;
    padding-bottom: 15px;
    border-bottom: 2px solid #7657ff;
    font-size: 1.1rem;
}

.recent-post-item img {
    width: 100%;
    height: 60px;
    object-fit: cover;
    border-radius: 8px;
}

.recent-post-title a {
    color: #171d3c;
    text-decoration: none;
    font-size: 0.95rem;
    line-height: 1.4;
}

.recent-post-title a:hover {
    color: #7657ff;
}

.category-item {
    padding: 12px 15px;
    background: #FFFFFF;
    border-radius: 8px;
    text-decoration: none;
    color: #171d3c;
    transition: all 0.3s ease;
}

.category-item:hover {
    background: #FFFFFF;
    color: #7657ff;
    transform: translateX(5px);
}

.cta-widget {
    background: linear-gradient(135deg, #FFFFFF 0%, #FFFFFF 100%);
    border: 2px solid #7657ff;
}

/* Related Posts */
.blog-card {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 3px 10px rgba(23,29,60,0.1);
    transition: all 0.3s ease;
}

.blog-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 10px 30px rgba(23,29,60,0.15);
}

.blog-image {
    position: relative;
    padding-top: 56.25%; /* 16:9 Aspect Ratio */
    background: #FFFFFF;
    overflow: hidden;
}

.blog-image img {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.blog-card:hover .blog-image img {
    transform: scale(1.1);
}

.blog-date {
    position: absolute;
    top: 15px;
    right: 15px;
    background: rgba(118,87,255,0.95);
    color: white;
    padding: 8px 15px;
    border-radius: 8px;
    font-weight: 700;
    font-size: 0.85rem;
}

.blog-title a {
    color: #171d3c;
    text-decoration: none;
    font-weight: 600;
    line-height: 1.4;
}

.blog-title a:hover {
    color: #7657ff;
}

.blog-excerpt {
    font-size: 0.95rem;
    color: #171d3c;
    line-height: 1.6;
}

.btn-read-article {
    color: #7657ff;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    transition: all 0.3s ease;
}

.btn-read-article:hover {
    color: #7657ff;
    transform: translateX(5px);
}

/* Responsive */
@media (max-width: 992px) {
    .blog-sidebar {
        margin-top: 40px;
    }
}

@media (max-width: 768px) {
    .post-wrapper {
        padding: 20px;
    }

    .post-title {
        font-size: 1.5rem;
    }

    .post-content {
        font-size: 1rem;
    }

    .featured-image {
        padding-top: 60%; /* Slightly taller on mobile for better visibility */
    }

    .post-meta {
        flex-direction: column;
        align-items: flex-start !important;
        gap: 8px !important;
    }

    .author-info,
    .post-date,
    .read-time {
        width: 100%;
    }
}

/* Print Styles */
@media print {
    .breadcrumb-section,
    .post-share,
    .post-navigation,
    .blog-sidebar,
    .related-posts-section,
    header,
    footer {
        display: none !important;
    }
    
    .post-wrapper {
        box-shadow: none;
    }
}
</style>

<script>
// Copy link to clipboard with Bootstrap alert
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        showAlert('success', 'Link berhasil disalin!', 'Link artikel telah disalin ke clipboard.');
    }).catch(err => {
        console.error('Failed to copy:', err);
        showAlert('danger', 'Gagal menyalin link', 'Silakan salin link secara manual.');
    });
}

// Show Bootstrap alert
function showAlert(type, title, message) {
    // Try global container first, then local container
    let alertContainer = document.getElementById('alert-container-global');
    if (!alertContainer) {
        alertContainer = document.getElementById('alert-container');
    }
    
    // Create container if it doesn't exist
    if (!alertContainer) {
        alertContainer = document.createElement('div');
        alertContainer.id = 'alert-container-global';
        alertContainer.className = 'mb-4';
        const container = document.querySelector('.container');
        if (container) {
            container.insertBefore(alertContainer, container.firstChild);
        } else {
            document.body.insertBefore(alertContainer, document.body.firstChild);
        }
    }
    
    const alertId = 'alert-' + Date.now();
    const iconClass = type === 'success' ? 'check-circle' : (type === 'danger' ? 'exclamation-circle' : 'info-circle');
    
    const alertHTML = `
        <div id="${alertId}" class="alert alert-${type} alert-dismissible fade show shadow-sm" role="alert" style="z-index: 9999;">
            <i class="fas fa-${iconClass} me-2"></i>
            <strong>${title}</strong> ${message ? '<br><small>' + message + '</small>' : ''}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    `;
    
    alertContainer.innerHTML = alertHTML;
    
    // Auto dismiss after 5 seconds
    setTimeout(() => {
        const alertElement = document.getElementById(alertId);
        if (alertElement) {
            if (typeof bootstrap !== 'undefined' && bootstrap.Alert) {
                try {
                    const bsAlert = bootstrap.Alert.getOrCreateInstance(alertElement);
                    bsAlert.close();
                } catch(e) {
                    alertElement.remove();
                }
            } else {
                alertElement.remove();
            }
        }
    }, 5000);
    
    // Scroll to alert smoothly
    setTimeout(() => {
        alertContainer.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }, 100);
}

// Word counter for comment textarea
document.addEventListener('DOMContentLoaded', function() {
    const commentTextarea = document.getElementById('comment');
    const wordCountDisplay = document.getElementById('wordCount');
    
    if (commentTextarea && wordCountDisplay) {
        commentTextarea.addEventListener('input', function() {
            const text = this.value.trim();
            const wordCount = text === '' ? 0 : text.split(/\s+/).length;
            wordCountDisplay.textContent = wordCount + ' kata';
            
            // Change color if exceeding limit
            if (wordCount > 1000) {
                wordCountDisplay.classList.add('text-danger');
                wordCountDisplay.classList.remove('text-muted');
            } else {
                wordCountDisplay.classList.add('text-muted');
                wordCountDisplay.classList.remove('text-danger');
            }
        });
    }
});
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

<!-- Mirrored from http://selicorp.com/blogs/pentingnya-website-responsif-di-tahun-ini by HTTrack Website Copier/3.x [XR&CO], Mon, 16 Nov 2026 08:12:16 GMT -->
</html>



