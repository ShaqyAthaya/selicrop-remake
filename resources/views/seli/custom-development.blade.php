<!DOCTYPE html>
<html lang="id">

<!-- Mirrored from http://selicorp.com/services/detail/custom-development by HTTrack Website Copier/3.x [XR&CO], Mon, 16 Nov 2026 08:06:54 GMT -->
<!-- Added by HTTrack --><meta http-equiv="content-type" content="text/html;charset=utf-8" /><!-- /Added by HTTrack -->
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Layanan - PT Semanggi Lentera Indonesia</title>
    <meta name="description" content="PT Semanggi Lentera Indonesia - Solusi digital terpercaya untuk transformasi bisnis Anda. Software Development dan Web Programming.">
    <link rel="icon" href="/seli/favicon.ico" type="image/x-icon">
    <link rel="canonical" href="/services/detail/custom-development">

    <!-- Open Graph / Social Sharing -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="Detail Layanan - PT Semanggi Lentera Indonesia">
    <meta property="og:description" content="PT Semanggi Lentera Indonesia - Solusi digital terpercaya untuk transformasi bisnis Anda.">
    <meta property="og:url" content="custom-development.html">
    <meta property="og:image" content="..//seli/images/logo.png">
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
                        <a class="nav-link nav-dropdown-toggle active" href="/services">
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
        

<section class="svc-hero">
    <div class="container text-center">
        <div class="section-badge mb-3">
            <a href="/services" class="text-white text-decoration-none"><i class="fas fa-arrow-left me-2"></i> Kembali ke Layanan</a>
        </div>
        <h1 class="section-title text-white mb-3">
             Jasa Pembuatan Website Custom Development
                    </h1>
        <p class="lead text-white-50 mb-0">Solusi terbaik untuk kebutuhan transformasi digital bisnis Anda.</p>
    </div>
    <div class="svc-hero-wave"><svg viewBox="0 0 1440 60" preserveAspectRatio="none"><path d="M0,60 C360,0 1080,0 1440,60 L1440,60 L0,60 Z" fill="#f4f9f7"/></svg></div>
</section>

<section class="py-5" style="background:#f4f9f7; min-height: 50vh;">
<div class="container">

    <div class="text-center mb-5">
        <p class="section-sub mx-auto" style="max-width: 800px;">Layanan untuk klien yang tidak ingin menggunakan template dan membutuhkan desain antarmuka (UI/UX) elegan serta fitur spesifik menggunakan framework seperti CodeIgniter, Laravel, PHP, atau React.</p>
    </div>
    
    <h4 class="fw-bold mb-4 text-center">Kategori Custom Company Profile</h4>
    <div class="row g-4 justify-content-center mb-5">
                        <div class="col-lg-4">
            <div class="pricing-card-custom h-100 d-flex flex-column">
                <div class="pricing-header-blue" style="background-color: #0a6e4a;">
                    Pilihan Custom
                </div>
                <div class="pricing-body flex-grow-1 d-flex flex-column">
                    <h5 class="pricing-title text-center mt-3 mb-4" style="color: #11422b; font-weight: 700; font-size: 1.1rem; height: 30px;">
                        Custom Statis
                    </h5>
                    <div class="text-center mb-4">
                        <div class="text-muted" style="font-size: .8rem;">Mulai dari</div>
                        <div style="font-size: 2.2rem; font-weight: 900; color: #07966a; line-height: 1;">Rp 2.500.000</div>
                    </div>
                    <ul class="pricing-features list-unstyled text-center mb-4 flex-grow-1" style="font-size: .85rem; color: #555;">
                                                    <li class="mb-2">Berbasis HTML + Javascript</li>
                                                    <li class="mb-2">Tanpa Content Management System (CMS)</li>
                                                    <li class="mb-2">UI/UX Sesuai Template</li>
                                            </ul>
                    <div class="text-center mt-auto">
                        <a href="https://wa.me/1234567890" target="_blank" class="btn fw-bold w-100 rounded-pill py-2 text-white" style="background-color: #0a6e4a; border-color: #0a6e4a;">KONSULTASI â†’</a>
                    </div>
                </div>
            </div>
        </div>
                <div class="col-lg-4">
            <div class="pricing-card-custom h-100 d-flex flex-column">
                <div class="pricing-header-blue" style="background-color: #0a6e4a;">
                    Pilihan Custom
                </div>
                <div class="pricing-body flex-grow-1 d-flex flex-column">
                    <h5 class="pricing-title text-center mt-3 mb-4" style="color: #11422b; font-weight: 700; font-size: 1.1rem; height: 30px;">
                        Custom Dinamis with Template
                    </h5>
                    <div class="text-center mb-4">
                        <div class="text-muted" style="font-size: .8rem;">Mulai dari</div>
                        <div style="font-size: 2.2rem; font-weight: 900; color: #07966a; line-height: 1;">Rp 8.000.000</div>
                    </div>
                    <ul class="pricing-features list-unstyled text-center mb-4 flex-grow-1" style="font-size: .85rem; color: #555;">
                                                    <li class="mb-2">Desain semi custom</li>
                                                    <li class="mb-2">Menggunakan CMS</li>
                                                    <li class="mb-2">Mudah Dikelola</li>
                                            </ul>
                    <div class="text-center mt-auto">
                        <a href="https://wa.me/1234567890" target="_blank" class="btn fw-bold w-100 rounded-pill py-2 text-white" style="background-color: #0a6e4a; border-color: #0a6e4a;">KONSULTASI â†’</a>
                    </div>
                </div>
            </div>
        </div>
                <div class="col-lg-4">
            <div class="pricing-card-custom h-100 d-flex flex-column">
                <div class="pricing-header-blue" style="background-color: #0a6e4a;">
                    Pilihan Custom
                </div>
                <div class="pricing-body flex-grow-1 d-flex flex-column">
                    <h5 class="pricing-title text-center mt-3 mb-4" style="color: #11422b; font-weight: 700; font-size: 1.1rem; height: 30px;">
                        Custom Dinamis with Figma
                    </h5>
                    <div class="text-center mb-4">
                        <div class="text-muted" style="font-size: .8rem;">Mulai dari</div>
                        <div style="font-size: 2.2rem; font-weight: 900; color: #07966a; line-height: 1;">Rp 15.000.000</div>
                    </div>
                    <ul class="pricing-features list-unstyled text-center mb-4 flex-grow-1" style="font-size: .85rem; color: #555;">
                                                    <li class="mb-2">Desain full custom UI/UX dari Figma</li>
                                                    <li class="mb-2">Fitur Spesifik &amp; Kompleks</li>
                                                    <li class="mb-2">Framework Laravel / React</li>
                                            </ul>
                    <div class="text-center mt-auto">
                        <a href="https://wa.me/1234567890" target="_blank" class="btn fw-bold w-100 rounded-pill py-2 text-white" style="background-color: #0a6e4a; border-color: #0a6e4a;">KONSULTASI â†’</a>
                    </div>
                </div>
            </div>
        </div>
            </div>

    <hr class="my-5">
    
    <h4 class="fw-bold mb-4 text-center">Kategori Custom Feature & Web System</h4>
    <div class="row g-4 justify-content-center">
                        <div class="col-lg-4 col-md-6">
            <div class="pricing-card-custom h-100 d-flex flex-column">
                <div class="pricing-header-blue" style="background-color: #07966a;">
                    <i class="fas fa-graduation-cap me-2"></i> Aplikasi Custom
                </div>
                <div class="pricing-body flex-grow-1 d-flex flex-column">
                    <h5 class="pricing-title text-center mt-2 mb-4" style="color: #11422b; font-weight: 700; font-size: 1.05rem; height: 40px;">
                        Website Kursus Online Custom
                    </h5>
                    <div class="text-center mb-4">
                        <div class="text-muted" style="font-size: .8rem;">Mulai dari</div>
                        <div style="font-size: 2rem; font-weight: 900; color: #07966a; line-height: 1;">Rp 15.000.000</div>
                    </div>
                    <ul class="pricing-features list-unstyled text-center mb-4 flex-grow-1" style="font-size: .85rem; color: #555;">
                                                    <li class="mb-2">Sistem manajemen kelas</li>
                                                    <li class="mb-2">Kuis &amp; Sertifikat</li>
                                                    <li class="mb-2">Integrasi Payment Gateway</li>
                                            </ul>
                    <div class="text-center mt-auto">
                        <a href="https://wa.me/1234567890" target="_blank" class="btn fw-bold w-100 rounded-pill py-2 text-white" style="background-color: #07966a; border-color: #07966a;">KONSULTASI â†’</a>
                    </div>
                </div>
            </div>
        </div>
                <div class="col-lg-4 col-md-6">
            <div class="pricing-card-custom h-100 d-flex flex-column">
                <div class="pricing-header-blue" style="background-color: #07966a;">
                    <i class="fas fa-user-clock me-2"></i> Aplikasi Custom
                </div>
                <div class="pricing-body flex-grow-1 d-flex flex-column">
                    <h5 class="pricing-title text-center mt-2 mb-4" style="color: #11422b; font-weight: 700; font-size: 1.05rem; height: 40px;">
                        Web Perhitungan Cuti &amp; Lembur Custom
                    </h5>
                    <div class="text-center mb-4">
                        <div class="text-muted" style="font-size: .8rem;">Mulai dari</div>
                        <div style="font-size: 2rem; font-weight: 900; color: #07966a; line-height: 1;">Rp 20.000.000</div>
                    </div>
                    <ul class="pricing-features list-unstyled text-center mb-4 flex-grow-1" style="font-size: .85rem; color: #555;">
                                                    <li class="mb-2">Manajemen Shift</li>
                                                    <li class="mb-2">Approval Berjenjang</li>
                                                    <li class="mb-2">Laporan Kinerja</li>
                                            </ul>
                    <div class="text-center mt-auto">
                        <a href="https://wa.me/1234567890" target="_blank" class="btn fw-bold w-100 rounded-pill py-2 text-white" style="background-color: #07966a; border-color: #07966a;">KONSULTASI â†’</a>
                    </div>
                </div>
            </div>
        </div>
                <div class="col-lg-4 col-md-6">
            <div class="pricing-card-custom h-100 d-flex flex-column">
                <div class="pricing-header-blue" style="background-color: #07966a;">
                    <i class="fas fa-boxes me-2"></i> Aplikasi Custom
                </div>
                <div class="pricing-body flex-grow-1 d-flex flex-column">
                    <h5 class="pricing-title text-center mt-2 mb-4" style="color: #11422b; font-weight: 700; font-size: 1.05rem; height: 40px;">
                        Web Pengelolaan Inventory Custom
                    </h5>
                    <div class="text-center mb-4">
                        <div class="text-muted" style="font-size: .8rem;">Mulai dari</div>
                        <div style="font-size: 2rem; font-weight: 900; color: #07966a; line-height: 1;">Rp 12.000.000</div>
                    </div>
                    <ul class="pricing-features list-unstyled text-center mb-4 flex-grow-1" style="font-size: .85rem; color: #555;">
                                                    <li class="mb-2">Tracking Stok</li>
                                                    <li class="mb-2">Scan Barcode</li>
                                                    <li class="mb-2">Laporan Keluar Masuk</li>
                                            </ul>
                    <div class="text-center mt-auto">
                        <a href="https://wa.me/1234567890" target="_blank" class="btn fw-bold w-100 rounded-pill py-2 text-white" style="background-color: #07966a; border-color: #07966a;">KONSULTASI â†’</a>
                    </div>
                </div>
            </div>
        </div>
                <div class="col-lg-4 col-md-6">
            <div class="pricing-card-custom h-100 d-flex flex-column">
                <div class="pricing-header-blue" style="background-color: #07966a;">
                    <i class="fas fa-users-cog me-2"></i> Aplikasi Custom
                </div>
                <div class="pricing-body flex-grow-1 d-flex flex-column">
                    <h5 class="pricing-title text-center mt-2 mb-4" style="color: #11422b; font-weight: 700; font-size: 1.05rem; height: 40px;">
                        Web Client Management Custom
                    </h5>
                    <div class="text-center mb-4">
                        <div class="text-muted" style="font-size: .8rem;">Mulai dari</div>
                        <div style="font-size: 2rem; font-weight: 900; color: #07966a; line-height: 1;">Rp 12.000.000</div>
                    </div>
                    <ul class="pricing-features list-unstyled text-center mb-4 flex-grow-1" style="font-size: .85rem; color: #555;">
                                                    <li class="mb-2">Database Klien</li>
                                                    <li class="mb-2">Tracking Follow-up</li>
                                                    <li class="mb-2">Manajemen Dokumen</li>
                                            </ul>
                    <div class="text-center mt-auto">
                        <a href="https://wa.me/1234567890" target="_blank" class="btn fw-bold w-100 rounded-pill py-2 text-white" style="background-color: #07966a; border-color: #07966a;">KONSULTASI â†’</a>
                    </div>
                </div>
            </div>
        </div>
                <div class="col-lg-4 col-md-6">
            <div class="pricing-card-custom h-100 d-flex flex-column">
                <div class="pricing-header-blue" style="background-color: #07966a;">
                    <i class="fas fa-money-check-alt me-2"></i> Aplikasi Custom
                </div>
                <div class="pricing-body flex-grow-1 d-flex flex-column">
                    <h5 class="pricing-title text-center mt-2 mb-4" style="color: #11422b; font-weight: 700; font-size: 1.05rem; height: 40px;">
                        Web Penggajian Karyawan Custom
                    </h5>
                    <div class="text-center mb-4">
                        <div class="text-muted" style="font-size: .8rem;">Mulai dari</div>
                        <div style="font-size: 2rem; font-weight: 900; color: #07966a; line-height: 1;">Rp 17.000.000</div>
                    </div>
                    <ul class="pricing-features list-unstyled text-center mb-4 flex-grow-1" style="font-size: .85rem; color: #555;">
                                                    <li class="mb-2">Hitung BPJS &amp; PPh21</li>
                                                    <li class="mb-2">Generate Payslip</li>
                                                    <li class="mb-2">Integrasi Bank</li>
                                            </ul>
                    <div class="text-center mt-auto">
                        <a href="https://wa.me/1234567890" target="_blank" class="btn fw-bold w-100 rounded-pill py-2 text-white" style="background-color: #07966a; border-color: #07966a;">KONSULTASI â†’</a>
                    </div>
                </div>
            </div>
        </div>
                <div class="col-lg-4 col-md-6">
            <div class="pricing-card-custom h-100 d-flex flex-column">
                <div class="pricing-header-blue" style="background-color: #07966a;">
                    <i class="fas fa-code me-2"></i> Aplikasi Custom
                </div>
                <div class="pricing-body flex-grow-1 d-flex flex-column">
                    <h5 class="pricing-title text-center mt-2 mb-4" style="color: #11422b; font-weight: 700; font-size: 1.05rem; height: 40px;">
                        Web Custom Lainnya (Sesuai Permintaan)
                    </h5>
                    <div class="text-center mb-4">
                        <div class="text-muted" style="font-size: .8rem;">Mulai dari</div>
                        <div style="font-size: 2rem; font-weight: 900; color: #07966a; line-height: 1;">Rp 10.000.000</div>
                    </div>
                    <ul class="pricing-features list-unstyled text-center mb-4 flex-grow-1" style="font-size: .85rem; color: #555;">
                                                    <li class="mb-2">Sistem Sesuai Bisnis Anda</li>
                                                    <li class="mb-2">Framework Laravel/React</li>
                                                    <li class="mb-2">Konsultasi Fitur</li>
                                            </ul>
                    <div class="text-center mt-auto">
                        <a href="https://wa.me/1234567890" target="_blank" class="btn fw-bold w-100 rounded-pill py-2 text-white" style="background-color: #07966a; border-color: #07966a;">KONSULTASI â†’</a>
                    </div>
                </div>
            </div>
        </div>
            </div>


</div>
</section>


<section class="cta-section py-5 bg-success">
    <div class="container text-center">
        <h2 class="fw-bold mb-3 text-white">Butuh Konsultasi Lebih Lanjut?</h2>
        <p class="lead mb-4 text-white-50">Tim ahli kami siap membantu menemukan solusi terbaik untuk bisnis Anda!</p>
        <a href="https://wa.me/1234567890" target="_blank" class="btn btn-light btn-lg px-5 text-success fw-bold rounded-pill"><i class="fab fa-whatsapp"></i> Hubungi Kami Sekarang</a>
    </div>
</section>

<style>
/* Re-use CSS styles from index */
.svc-hero{background:linear-gradient(135deg,#07966a,#11422b);padding:110px 0 80px;position:relative;overflow:hidden;}
.svc-hero-wave{position:absolute;bottom:0;left:0;right:0;}
.svc-hero-wave svg{display:block;width:100%;height:60px;}

.price-card{background:#fff;border:1px solid rgba(7,150,106,.12);border-radius:14px;padding:24px 20px;text-align:center;transition:all .3s;height:100%;}
.price-card:hover{border-color:rgba(7,150,106,.3);box-shadow:0 8px 24px rgba(7,150,106,.1);transform:translateY(-4px);}
.price-card-featured{border-color:#07966a;background:linear-gradient(135deg,rgba(7,150,106,.04),rgba(7,150,106,.08));position:relative;}
.price-badge{position:absolute;top:-1px;right:20px;background:#07966a;color:#fff;font-size:.7rem;font-weight:700;padding:4px 14px;border-radius:0 0 10px 10px;text-transform:uppercase;letter-spacing:.5px;}
.price-name{font-size:.85rem;font-weight:700;color:#07966a;text-transform:uppercase;letter-spacing:.5px;margin-bottom:8px;}
.price-amount{font-size:1.25rem;font-weight:800;color:#11422b;margin-bottom:10px;}
.price-desc{font-size:.82rem;color:#6b7c74;margin:0;line-height:1.5;}

.price-mini{background:rgba(7,150,106,.04);border-radius:12px;padding:16px;text-align:center;transition:all .3s;height:100%;}
.price-mini:hover{background:rgba(7,150,106,.08);transform:translateY(-2px);}
.price-mini-name{font-size:.8rem;font-weight:700;color:#11422b;margin-bottom:4px;}
.price-mini-amount{font-size:.95rem;font-weight:800;color:#07966a;}

/* Landing Page Custom Cards */
.pricing-card-custom {background: #fff;border-radius: 12px;box-shadow: 0 4px 20px rgba(0,0,0,.08);overflow: hidden;transition: transform .3s ease;}
.pricing-card-custom:hover {transform: translateY(-8px);box-shadow: 0 12px 30px rgba(0,0,0,.15);}
.pricing-header-blue {background-color: #07966a;color: #fff;text-align: center;padding: 15px 10px;font-weight: 700;font-size: 1.1rem;}
.pricing-body {padding: 25px 20px;}
.pricing-features li {padding: 8px 0;border-bottom: 1px dashed #eee;}
.pricing-features li:last-child {border-bottom: none;}

/* Ref Cards */
.ref-card{background:#fff;border-radius:16px;border:1px solid rgba(7,150,106,.12);overflow:hidden;transition:all .3s ease;}
.ref-card:hover{transform:translateY(-6px);box-shadow:0 14px 36px rgba(7,150,106,.14);border-color:rgba(7,150,106,.25);}
.ref-card-thumb{padding:32px 24px;display:flex;align-items:center;justify-content:center;min-height:120px;}
.ref-card-icon{width:64px;height:64px;border-radius:16px;display:flex;align-items:center;justify-content:center;font-size:1.6rem;box-shadow:0 6px 18px rgba(0,0,0,.12);}
.ref-card-body{padding:18px 22px 24px;}
.ref-card-title{font-size:1rem;font-weight:700;color:#11422b;margin-bottom:8px;}
.ref-card-desc{font-size:.85rem;color:#6b7c74;line-height:1.6;margin:0;}
</style>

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

<!-- Mirrored from http://selicorp.com/services/detail/custom-development by HTTrack Website Copier/3.x [XR&CO], Mon, 16 Nov 2026 08:06:54 GMT -->
</html>







