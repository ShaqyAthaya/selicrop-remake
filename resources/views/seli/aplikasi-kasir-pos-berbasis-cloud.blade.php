<!DOCTYPE html>
<html lang="id">

<!-- Mirrored from http://selicorp.com/products/aplikasi-kasir-pos-berbasis-cloud by HTTrack Website Copier/3.x [XR&CO], Mon, 16 Nov 2026 08:12:16 GMT -->
<!-- Added by HTTrack --><meta http-equiv="content-type" content="text/html;charset=utf-8" /><!-- /Added by HTTrack -->
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Kasir (POS) Berbasis Cloud - PT Semanggi Lentera Indonesia</title>
    <meta name="description" content="PT Semanggi Lentera Indonesia - Solusi digital terpercaya untuk transformasi bisnis Anda. Software Development dan Web Programming.">
    <link rel="icon" href="/seli/favicon.ico" type="image/x-icon">
    <link rel="canonical" href="/products/aplikasi-kasir-pos-berbasis-cloud">

    <!-- Open Graph / Social Sharing -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="Aplikasi Kasir (POS) Berbasis Cloud - PT Semanggi Lentera Indonesia">
    <meta property="og:description" content="PT Semanggi Lentera Indonesia - Solusi digital terpercaya untuk transformasi bisnis Anda.">
    <meta property="og:url" content="aplikasi-kasir-pos-berbasis-cloud.html">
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
            --clr-primary:     #07966a;
            --clr-primary-dk:  #11422b;
            --clr-primary-lt:  #badfd3;
            --clr-accent:      #00e5a0;
            --clr-text:        #1e2d27;
            --clr-text-muted:  #6b7c74;
            --clr-bg:          #ffffff;
            --clr-bg-soft:     #f4f9f7;
            --clr-border:      rgba(7,150,106,.12);

            --bs-primary:            #07966a;
            --bs-primary-rgb:        7, 150, 106;
            --bs-body-font-family:   'Inter', sans-serif;
            --bs-body-color:         #1e2d27;
            --bs-body-bg:            #ffffff;

            --shadow-sm:  0 2px 12px rgba(7,150,106,.08);
            --shadow-md:  0 6px 30px rgba(7,150,106,.13);
            --shadow-lg:  0 16px 60px rgba(7,150,106,.18);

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
            background: rgba(7,150,106,.1);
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
            box-shadow: 0 4px 16px rgba(7,150,106,.25);
        }
        .btn-seli-primary:hover {
            background: var(--clr-primary-dk);
            border-color: var(--clr-primary-dk);
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(7,150,106,.35);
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
            border-color: rgba(7,150,106,.25);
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
            box-shadow: 0 6px 24px rgba(7,150,106,.4);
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
            border: 2px solid rgba(7,150,106,.3);
            animation: pulse-ring 2s ease-out infinite;
        }
        .whatsapp-float:hover {
            transform: scale(1.05) translateY(-2px);
            color: #fff;
            box-shadow: 0 10px 32px rgba(7,150,106,.55);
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
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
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
                                    <li><a class="dropdown-item-seli" href="/services/detail/company-profile">Company Profile & UMKM</a></li>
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
                        <a class="nav-link " href="/blogs">Blog</a>
                    </li>

                    
                    <li class="nav-item">
                        <a class="nav-link " href="/contact">Kontak</a>
                    </li>

                    
                    
                    
                    <li class="nav-item ms-2">
                        <a class="btn-nav-cta" href="https://wa.me/1234567890" target="_blank">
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
    border-bottom: 1px solid rgba(7,150,106,.1);
    box-shadow: 0 2px 20px rgba(7,150,106,.08);
    transition: all .35s ease;
}

#mainHeader.scrolled #mainNav {
    padding: .4rem 0;
    box-shadow: 0 4px 30px rgba(7,150,106,.14);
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
    background: rgba(7,150,106,.07);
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
    box-shadow: 0 4px 16px rgba(7,150,106,.3);
}
.btn-nav-cta:hover {
    background: var(--clr-primary-dk);
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(7,150,106,.4);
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
    box-shadow: 0 12px 40px rgba(17,66,43,.15);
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
    box-shadow: 0 12px 40px rgba(17,66,43,.15);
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
    background: rgba(7,150,106,.08);
    color: var(--clr-primary);
    padding-left: 1.5rem;
}
.dropdown-item-seli.active-item {
    background: rgba(7,150,106,.12);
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
        background: rgba(7,150,106,.05);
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
                <li class="breadcrumb-item"><a href="/">Home</a></li>
                <li class="breadcrumb-item"><a href="/products">Produk</a></li>
                                <li class="breadcrumb-item"><a href="/products/cat-mobile-app">Mobile App</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Aplikasi Kasir (POS) Berbasis Cloud</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Product Detail Section -->
<section class="product-detail-section py-5">
    <div class="container">
        <!-- Alert Container (Global) -->
        <div id="alert-container-global" class="mb-4"></div>
        
        <div class="row g-4">
            <!-- Product Images -->
            <div class="col-lg-6">
                <div class="product-images-wrapper">
                    <!-- Main Image -->
                    <div class="main-product-image mb-3">
                        <div class="image-container">
                                                            <img id="mainImage" src="/seli/images/no-image.jpg" alt="Aplikasi Kasir (POS) Berbasis Cloud" class="img-fluid rounded">
                                                    </div>
                    </div>

                    <!-- Thumbnail Images -->
                                    </div>
            </div>

            <!-- Product Information -->
            <div class="col-lg-6">
                <div class="product-info-wrapper">
                    <!-- Product Title -->
                    <h1 class="product-title mb-3">Aplikasi Kasir (POS) Berbasis Cloud</h1>
                    <!-- Categories -->
                                        <div class="product-categories mb-4">
                        <h6 class="fw-bold mb-2">Kategori:</h6>
                        <div class="d-flex flex-wrap gap-2">
                                                        <a href="/products/cat-mobile-app" class="category-link">
                                Mobile App
                            </a>
                                                    </div>
                    </div>
                    
                    <!-- Product Description -->
                                        <div class="product-description mb-4">
                        <h6 class="fw-bold mb-3">Deskripsi Produk</h6>
                        <div class="description-content">
                            Sistem kasir modern yang dapat diakses darimana saja, cocok untuk retail, restoran, dan berbagai jenis usaha lainnya.
                        </div>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="product-actions">
                        <div class="d-grid gap-3">
                            <a href="https://wa.me/1234567890?text=Halo,%20saya%20tertarik%20dengan%20produk%20Aplikasi%20Kasir%20(POS)%20Berbasis%20Cloud" 
                               target="_blank" 
                               class="btn btn-success btn-lg">
                                <i class="fab fa-whatsapp me-2"></i>Hubungi Kami via WhatsApp
                            </a>
                            
                            <div class="row g-2">
                                <div class="col-6">
                                    <a href="/products" class="btn btn-outline-custom w-100">
                                        <i class="fas fa-arrow-left me-2"></i>Kembali ke Produk
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Share Section -->
                    <div class="product-share mt-4 pt-4 border-top">
                        <h6 class="fw-bold mb-3">Bagikan Produk:</h6>
                        <div class="d-flex gap-2">
                            <a href="https://www.facebook.com/sharer/sharer.php?u=http%3A%2F%2Fselicorp.com%2Fproducts%2Faplikasi-kasir-pos-berbasis-cloud" 
                               target="_blank" 
                               class="btn btn-outline-primary btn-sm">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="https://twitter.com/intent/tweet?url=http%3A%2F%2Fselicorp.com%2Fproducts%2Faplikasi-kasir-pos-berbasis-cloud&amp;text=Aplikasi+Kasir+%28POS%29+Berbasis+Cloud" 
                               target="_blank" 
                               class="btn btn-outline-info btn-sm">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="https://wa.me/?text=Aplikasi+Kasir+%28POS%29+Berbasis+Cloud+-+http%3A%2F%2Fselicorp.com%2Fproducts%2Faplikasi-kasir-pos-berbasis-cloud" 
                               target="_blank" 
                               class="btn btn-outline-success btn-sm">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                            <button onclick="copyToClipboard('aplikasi-kasir-pos-berbasis-cloud.html')" 
                                    class="btn btn-outline-secondary btn-sm">
                                <i class="fas fa-link"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Related Products Section -->

<style>
/* Breadcrumb */
.breadcrumb-section {
    box-shadow: 0 2px 5px rgba(17, 66, 43, 0.05);
}

.breadcrumb-item a {
    color: #07966a;
    text-decoration: none;
}

.breadcrumb-item a:hover {
    color: #11422b;
    text-decoration: underline;
}

.breadcrumb-item.active {
    color: #07966a;
}

/* Custom Button Styles */
.btn-outline-custom {
    border: 2px solid #07966a;
    color: #07966a;
    background-color: transparent;
    transition: all 0.3s ease;
}

.btn-outline-custom:hover {
    background-color: #07966a;
    border-color: #07966a;
    color: #FFFFFF;
}

/* Product Images */
.product-images-wrapper {
    position: relative;
}

.main-product-image {
    position: relative;
}

.image-container {
    position: relative;
    background: #FFFFFF;
    border-radius: 15px;
    overflow: hidden;
}

.image-container img {
    width: 100%;
    height: auto;
    max-height: 500px;
    object-fit: cover;
    border-radius: 15px;
}

/* Badges */
.product-badges {
    position: absolute;
    top: 20px;
    left: 20px;
    right: 20px;
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    z-index: 10;
}

.badge-category {
    background: #07966a;
    color: white;
    padding: 8px 20px;
    border-radius: 25px;
    font-size: 0.9rem;
    font-weight: 600;
}

.badge-discount {
    background: #07966a;
    color: white;
    padding: 8px 15px;
    border-radius: 25px;
    font-size: 0.9rem;
    font-weight: 700;
}

.badge-featured {
    background: #07966a;
    color: #FFFFFF;
    padding: 8px 15px;
    border-radius: 25px;
    font-size: 0.85rem;
    font-weight: 700;
}

/* Thumbnails */
.product-thumbnails {
    margin-top: 15px;
    transition: all 0.3s ease;
}

.product-thumbnails.sticky {
    position: fixed;
    top: 20px;
    z-index: 100;
    transition: all 0.3s ease;
}

.product-thumbnails.absolute-bottom {
    position: absolute;
    bottom: 0;
}

.thumbnail-item {
    cursor: pointer;
    border: 3px solid transparent;
    border-radius: 10px;
    overflow: hidden;
    transition: all 0.3s ease;
}

.thumbnail-item:hover,
.thumbnail-item.active {
    border-color: #07966a;
    transform: scale(1.05);
}

.thumbnail-item img {
    width: 100%;
    height: 100px;
    object-fit: cover;
}

/* Product Info */
.product-info-wrapper {
    padding: 20px;
    background: white;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(17, 66, 43, 0.08);
}

.product-title {
    color: #11422b;
    font-size: 2rem;
    font-weight: 700;
    line-height: 1.3;
}

.product-meta {
    padding: 15px 0;
    border-bottom: 1px solid #FFFFFF;
}

/* Price Section */
.product-price-section {
    border: 2px solid #07966a;
}

.original-price {
    font-size: 1.25rem;
    color: #07966a;
    text-decoration: line-through;
}

.sale-price {
    font-size: 2rem;
    font-weight: 700;
    color: #07966a;
}

.current-price {
    font-size: 2rem;
    font-weight: 700;
    color: #07966a;
}

.discount-badge {
    background: #07966a;
    color: white;
    padding: 5px 15px;
    border-radius: 20px;
    font-size: 0.9rem;
    font-weight: 700;
}

/* Categories & Tags */
.category-link {
    display: inline-block;
    background: #FFFFFF;
    color: #07966a;
    padding: 8px 20px;
    border-radius: 20px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
    border: 2px solid #07966a;
}

.category-link:hover {
    background: #07966a;
    color: #FFFFFF;
    border-color: #07966a;
}

.tag-badge {
    display: inline-block;
    background: #FFFFFF;
    color: #11422b;
    padding: 6px 15px;
    border-radius: 15px;
    font-size: 0.85rem;
    font-weight: 500;
}

/* Description */
.description-content {
    line-height: 1.8;
    color: #11422b;
    font-size: 1rem;
}

/* Product Specifications */
.product-specifications {
    background: #FFFFFF;
    padding: 20px;
    border-radius: 12px;
    border: 2px solid #07966a;
}

.specs-list {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.spec-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 15px;
    background: white;
    border-radius: 8px;
    transition: all 0.3s ease;
}

.spec-item:hover {
    transform: translateX(5px);
    box-shadow: 0 2px 8px rgba(7, 150, 106, 0.1);
}

.spec-label {
    color: #11422b;
    font-weight: 600;
    font-size: 0.95rem;
    display: flex;
    align-items: center;
}

.spec-label i {
    color: #07966a;
    width: 20px;
}

.spec-value {
    color: #11422b;
    font-weight: 500;
    text-align: right;
    font-size: 0.95rem;
}

/* Product Tabs */
.product-tabs {
    border-bottom: 3px solid #07966a;
}

.product-tabs .nav-link {
    color: #11422b;
    font-weight: 600;
    padding: 15px 25px;
    border: none;
    border-bottom: 3px solid transparent;
    margin-bottom: -3px;
    transition: all 0.3s ease;
}

.product-tabs .nav-link:hover {
    color: #07966a;
    border-bottom-color: #07966a;
}

.product-tabs .nav-link.active {
    color: #07966a;
    background: transparent;
    border-bottom-color: #07966a;
}

.tab-content {
    background: #FFFFFF;
}

/* Features Content */
.features-content {
    background: #FFFFFF;
    border-radius: 12px;
}

.feature-item {
    display: flex;
    align-items: flex-start;
    padding: 12px;
    background: white;
    border-radius: 8px;
    transition: all 0.3s ease;
}

.feature-item:hover {
    transform: translateX(5px);
    box-shadow: 0 2px 8px rgba(17, 66, 43, 0.08);
}

.feature-item i {
    font-size: 1.2rem;
    flex-shrink: 0;
}

.feature-item span {
    color: #11422b;
    line-height: 1.6;
}

/* Info Boxes */
.info-box {
    padding: 20px;
    background: #FFFFFF;
    border-radius: 12px;
    border-left: 4px solid #07966a;
}

.info-box h6 {
    color: #11422b;
}

/* Payment Methods */
.payment-method {
    text-align: center;
    padding: 25px;
    background: #FFFFFF;
    border-radius: 12px;
    transition: all 0.3s ease;
    height: 100%;
}

.payment-method:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 15px rgba(17, 66, 43, 0.1);
    background: white;
}

/* Related Products */
.product-card-home {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 3px 10px rgba(17, 66, 43, 0.1);
    transition: all 0.3s ease;
}

.product-card-home:hover {
    transform: translateY(-10px);
    box-shadow: 0 10px 30px rgba(17, 66, 43, 0.15);
}

.product-image-home {
    position: relative;
    padding-top: 75%;
    background: #FFFFFF;
    overflow: hidden;
}

.product-image-home img {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.product-card-home:hover .product-image-home img {
    transform: scale(1.1);
}

.product-badge-home {
    position: absolute;
    top: 15px;
    left: 15px;
    background: #07966a;
    color: white;
    padding: 5px 15px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
    z-index: 1;
}

.discount-badge-home {
    position: absolute;
    top: 15px;
    right: 15px;
    background: #07966a;
    color: white;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 700;
    z-index: 1;
}

.product-info-home {
    padding: 20px;
}

.product-title-home {
    font-size: 1.1rem;
    font-weight: 600;
    color: #11422b;
    margin-bottom: 12px;
}

.product-desc-home {
    font-size: 0.9rem;
    color: #11422b;
    line-height: 1.6;
    margin-bottom: 15px;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.product-price-home {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

.current-price-home,
.sale-price-home {
    font-size: 1.15rem;
    font-weight: 700;
    color: #07966a;
}

.original-price-home {
    font-size: 0.9rem;
    color: #07966a;
    text-decoration: line-through;
}

.btn-detail-home {
    width: 100%;
    background: #07966a;
    color: #07966a;
    border: none;
    padding: 10px;
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-block;
    text-align: center;
}

.btn-detail-home:hover {
    background: #07966a;
    color: #FFFFFF;
    transform: scale(1.05);
}

/* Print Styles */
@media print {
    .breadcrumb-section,
    .product-actions,
    .product-share,
    .related-products-section,
    header,
    footer {
        display: none !important;
    }
    
    .product-info-wrapper {
        box-shadow: none;
    }
}

/* Responsive */
@media (max-width: 992px) {
    .product-thumbnails.sticky {
        position: relative !important;
        top: auto !important;
    }
    
    .product-title {
        font-size: 1.5rem;
    }
    
    .sale-price,
    .current-price {
        font-size: 1.5rem;
    }
}

@media (max-width: 768px) {
    .image-container img {
        max-height: 300px;
    }
    
    .thumbnail-item img {
        height: 70px;
    }
    
    .product-info-wrapper {
        padding: 15px;
    }
}
</style>

<script>
// Change main image on thumbnail click
function changeImage(src, element) {
    document.getElementById('mainImage').src = src;
    
    // Update active thumbnail
    document.querySelectorAll('.thumbnail-item').forEach(item => {
        item.classList.remove('active');
    });
    element.classList.add('active');
}

// Copy link to clipboard with Bootstrap alert
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        showAlert('success', 'Link berhasil disalin!', 'Link produk telah disalin ke clipboard.');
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
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    `;
    
    alertContainer.innerHTML = alertHTML;
    
    // Auto dismiss after 5 seconds
    if (typeof bootstrap !== 'undefined' && bootstrap.Alert) {
        setTimeout(() => {
            const alertElement = document.getElementById(alertId);
            if (alertElement) {
                try {
                    const bsAlert = bootstrap.Alert.getOrCreateInstance(alertElement);
                    bsAlert.close();
                } catch (e) {
                    console.error('Error closing Bootstrap alert:', e);
                    alertElement.remove(); // Fallback to direct removal
                }
            }
        }, 5000);
    } else {
        console.warn('Bootstrap not fully loaded, alert auto-dismiss might not work.');
    }
}

// Sticky Thumbnail on Scroll
window.addEventListener('load', function() {
    const thumbnails = document.querySelector('.product-thumbnails');
    if (!thumbnails) return;
    
    const wrapper = document.querySelector('.product-images-wrapper');
    const mainImage = document.querySelector('.main-product-image');
    
    let wrapperRect, mainImageRect, thumbnailsHeight;
    let wrapperTop, wrapperBottom, mainImageBottom;
    
    function updatePositions() {
        wrapperRect = wrapper.getBoundingClientRect();
        mainImageRect = mainImage.getBoundingClientRect();
        thumbnailsHeight = thumbnails.offsetHeight;
        
        wrapperTop = wrapper.offsetTop;
        wrapperBottom = wrapperTop + wrapper.offsetHeight;
        mainImageBottom = mainImage.offsetTop + mainImage.offsetHeight;
    }
    
    updatePositions();
    
    window.addEventListener('scroll', function() {
        const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
        
        // Trigger point: ketika gambar utama sudah melewati viewport
        const triggerPoint = mainImageBottom - window.innerHeight + 100;
        
        // Stop point: jangan sampai thumbnails keluar dari wrapper
        const stopPoint = wrapperBottom - thumbnailsHeight - 20;
        
        if (scrollTop > triggerPoint && scrollTop < stopPoint) {
            // Make sticky
            thumbnails.classList.add('sticky');
            thumbnails.classList.remove('absolute-bottom');
            thumbnails.style.width = wrapper.offsetWidth + 'px';
        } else if (scrollTop >= stopPoint) {
            // Stop at bottom
            thumbnails.classList.remove('sticky');
            thumbnails.classList.add('absolute-bottom');
            thumbnails.style.width = '';
        } else {
            // Normal position
            thumbnails.classList.remove('sticky');
            thumbnails.classList.remove('absolute-bottom');
            thumbnails.style.width = '';
        }
    });
    
    // Update on resize
    window.addEventListener('resize', function() {
        updatePositions();
        if (thumbnails.classList.contains('sticky')) {
            thumbnails.style.width = wrapper.offsetWidth + 'px';
        }
    });
});
</script>

    </main>

    <!-- resources/views/layouts/footer.blade.php -->
<footer id="mainFooter">
    <!-- Top Wave -->
    <div class="footer-wave">
        <svg viewBox="0 0 1440 80" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
            <path d="M0,40 C360,80 1080,0 1440,40 L1440,80 L0,80 Z" fill="#11422b"/>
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
                            <a href="tel:+1234567890">1234567890</a>
                        </li>
                        <li>
                            <span class="contact-icon"><i class="fab fa-whatsapp"></i></span>
                            <a href="https://wa.me/1234567890" target="_blank">Chat via WhatsApp</a>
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
<a href="https://wa.me/1234567890" class="whatsapp-float" target="_blank" aria-label="Konsultasi Sekarang">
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
    background-color: #11422b;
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
    background: var(--clr-primary-lt, #badfd3);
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
    content: 'â€º';
    opacity: 0;
    transform: translateX(-5px);
    transition: all .25s ease;
    color: #badfd3;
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
    background: var(--clr-primary, #07966a);
    border-color: var(--clr-primary, #07966a);
    color: #fff;
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(7,150,106,.4);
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
    background: rgba(7,150,106,.3);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    color: #badfd3;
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

    </body>

<!-- Mirrored from http://selicorp.com/products/aplikasi-kasir-pos-berbasis-cloud by HTTrack Website Copier/3.x [XR&CO], Mon, 16 Nov 2026 08:12:17 GMT -->
</html>







