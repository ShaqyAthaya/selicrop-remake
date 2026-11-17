<!DOCTYPE html>
<html lang="id">

<!-- Mirrored from http://selicorp.com/ by HTTrack Website Copier/3.x [XR&CO], Mon, 16 Nov 2026 08:06:43 GMT -->
<!-- Added by HTTrack --><meta http-equiv="content-type" content="text/html;charset=utf-8" /><!-- /Added by HTTrack -->
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jasa Pembuatan Website Profesional &amp; Software House Indonesia - SELI</title>
    <meta name="description" content="PT Semanggi Lentera Indonesia adalah software house Indonesia yang menyediakan jasa pembuatan website profesional, aplikasi custom, dan sistem informasi untuk bisnis Anda.">
    <link rel="icon" href="/seli/favicon.ico" type="image/x-icon">
    <link rel="canonical" href="/">

    <!-- Open Graph / Social Sharing -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="Jasa Pembuatan Website Profesional &amp; Software House Indonesia - SELI">
    <meta property="og:description" content="PT Semanggi Lentera Indonesia adalah software house Indonesia yang menyediakan jasa pembuatan website profesional, aplikasi custom, dan sistem informasi untuk bisnis Anda.">
    <meta property="og:url" content="index.html">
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
                        <a class="nav-link active" href="/">Beranda</a>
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
        

<section class="hero-section">
    <div class="hero-bg-mesh"></div>
    <div class="hero-orb hero-orb-1"></div>
    <div class="hero-orb hero-orb-2"></div>
    <div class="container hero-container">
        <div class="row align-items-center min-vh-hero">
            <div class="col-lg-6 hero-text">
                <div class="section-badge reveal"><i class="fas fa-bolt"></i> Software House Indonesia</div>
                <h1 class="hero-title reveal">
                    Jasa Pembuatan <span>Website Profesional</span> di Indonesia
                </h1>
                <p class="hero-sub reveal">
                    PT Semanggi Lentera Indonesia adalah software house yang menyediakan jasa pembuatan website profesional, aplikasi custom, dan sistem informasi untuk bisnis Anda.
                </p>
                <div class="hero-cta reveal">
                    <a href="https://wa.me/1234567890" class="btn-seli-primary" target="_blank">
                        <i class="fab fa-whatsapp"></i> Konsultasi Gratis
                    </a>
                    <a href="/services" class="btn-seli-outline">
                        Lihat Layanan <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                <div class="hero-stats reveal">
                    <div class="stat-item">
                        <span class="stat-num">50+</span>
                        <span class="stat-lbl">Proyek Selesai</span>
                    </div>
                    <div class="stat-divider"></div>
                    <div class="stat-item">
                        <span class="stat-num">3+</span>
                        <span class="stat-lbl">Tahun Pengalaman</span>
                    </div>
                    <div class="stat-divider"></div>
                    <div class="stat-item">
                        <span class="stat-num">100%</span>
                        <span class="stat-lbl">Klien Puas</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 d-flex align-items-center justify-content-center hero-visual-col reveal-right">
                <div class="hero-visual-wrap">

                    
                    <div class="h-badge h-badge-tl">
                        <div class="h-badge-icon"><i class="fas fa-check-circle"></i></div>
                        <div>
                            <div class="h-badge-val">50+ Proyek</div>
                            <div class="h-badge-sub">Berhasil Selesai</div>
                        </div>
                    </div>

                    
                    <div class="h-badge h-badge-br">
                        <div class="h-badge-icon star"><i class="fas fa-star"></i></div>
                        <div>
                            <div class="h-badge-val">5.0 Rating</div>
                            <div class="h-badge-sub">Klien Puas</div>
                        </div>
                    </div>

                    
                    <div class="hero-main-img reveal-right">
                        <img src="/seli/images/website-hero.png" alt="Semanggi Lentera Indonesia Hero" class="img-fluid hero-img-anim">
                        <div class="img-glow"></div>
                    </div>

                    
                    <div class="hero-chips">
                        <div class="hero-chip"><i class="fas fa-laptop-code"></i> Software Dev</div>
                        <div class="hero-chip"><i class="fas fa-globe"></i> Web Programming</div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <div class="hero-wave">
        <svg viewBox="0 0 1440 80" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
            <path d="M0,0 C480,80 960,0 1440,60 L1440,80 L0,80 Z" fill="#f4f9f7"/>
        </svg>
    </div>
</section>


<section id="layanan" class="section-layanan">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-badge reveal"><i class="fas fa-cogs"></i> Solusi Digital Terbaik</div>
            <h2 class="section-title reveal">Layanan <span>Software House</span> untuk Bisnis Anda</h2>
            <p class="section-sub reveal">Kami membantu bisnis berkembang melalui layanan pembuatan website company profile, aplikasi berbasis web, dan sistem custom sesuai kebutuhan.</p>
        </div>
        <div class="row g-4 justify-content-center">
            <div class="col-lg-6 col-md-6 reveal">
                <div class="service-card">
                    <div class="service-icon-wrap"><i class="fas fa-laptop-code"></i></div>
                    <h5 class="service-title">Software Development</h5>
                    <p class="service-desc">Sistem aplikasi kustom yang dirancang khusus untuk mengotomatisasi dan meningkatkan efisiensi proses bisnis Anda.</p>
                    <a href="/services" class="service-link">Selengkapnya <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            <div class="col-lg-6 col-md-6 reveal">
                <div class="service-card service-card-featured">
                    <div class="service-badge-top">Populer</div>
                    <div class="service-icon-wrap"><i class="fas fa-globe"></i></div>
                    <h5 class="service-title">Web Programming</h5>
                    <p class="service-desc">Website responsif, cepat, dan modern untuk memperkuat identitas digital dan kredibilitas perusahaan Anda.</p>
                    <a href="/services" class="service-link">Selengkapnya <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>


<section class="section-keunggulan">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-badge reveal"><i class="fas fa-trophy"></i> Jasa Website SEO Friendly</div>
            <h2 class="section-title reveal">Keunggulan <span>Web Developer</span> Kami</h2>
        </div>
        <div class="row g-4">
                                    <div class="col-lg-3 col-md-6 reveal" data-delay="0">
                <div class="advantage-card">
                    <div class="advantage-number">01</div>
                    <div class="advantage-icon"><i class="fas fa-rocket"></i></div>
                    <h5 class="advantage-title">Pengerjaan Cepat</h5>
                    <p class="advantage-desc">Proyek diselesaikan tepat waktu tanpa mengorbankan kualitas hasil akhir.</p>
                </div>
            </div>
                        <div class="col-lg-3 col-md-6 reveal" data-delay="100">
                <div class="advantage-card">
                    <div class="advantage-number">02</div>
                    <div class="advantage-icon"><i class="fas fa-shield-alt"></i></div>
                    <h5 class="advantage-title">Kode Berkualitas</h5>
                    <p class="advantage-desc">Standar tinggi dalam setiap baris kode untuk performa, keamanan, dan skalabilitas.</p>
                </div>
            </div>
                        <div class="col-lg-3 col-md-6 reveal" data-delay="200">
                <div class="advantage-card">
                    <div class="advantage-number">03</div>
                    <div class="advantage-icon"><i class="fas fa-headset"></i></div>
                    <h5 class="advantage-title">Support 24/7</h5>
                    <p class="advantage-desc">Tim kami siap membantu kapan saja setelah sistem diluncurkan.</p>
                </div>
            </div>
                        <div class="col-lg-3 col-md-6 reveal" data-delay="300">
                <div class="advantage-card">
                    <div class="advantage-number">04</div>
                    <div class="advantage-icon"><i class="fas fa-handshake"></i></div>
                    <h5 class="advantage-title">Harga Transparan</h5>
                    <p class="advantage-desc">Tidak ada biaya tersembunyi. Semua disampaikan jelas dari awal proyek.</p>
                </div>
            </div>
                    </div>
    </div>
</section>


<section class="section-proses">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-badge reveal"><i class="fas fa-map-signs"></i> Alur Kerja</div>
            <h2 class="section-title reveal">Cara Kami <span>Bekerja</span></h2>
        </div>
        <div class="proses-steps">
                                    <div class="proses-step reveal" data-delay="0">
                <div class="step-connector show"></div>
                <div class="step-circle">
                    <i class="fas fa-comments"></i>
                </div>
                <div class="step-num">01</div>
                <h6 class="step-title">Konsultasi</h6>
                <p class="step-desc">Ceritakan kebutuhan Anda. Kami dengarkan dan analisa dengan seksama.</p>
            </div>
                        <div class="proses-step reveal" data-delay="120">
                <div class="step-connector show"></div>
                <div class="step-circle">
                    <i class="fas fa-file-alt"></i>
                </div>
                <div class="step-num">02</div>
                <h6 class="step-title">Penawaran</h6>
                <p class="step-desc">Proposal dan estimasi biaya yang transparan dan kompetitif.</p>
            </div>
                        <div class="proses-step reveal" data-delay="240">
                <div class="step-connector show"></div>
                <div class="step-circle">
                    <i class="fas fa-code"></i>
                </div>
                <div class="step-num">03</div>
                <h6 class="step-title">Pengerjaan</h6>
                <p class="step-desc">Tim profesional kami mengerjakan proyek dengan standar kualitas tinggi.</p>
            </div>
                        <div class="proses-step reveal" data-delay="360">
                <div class="step-connector "></div>
                <div class="step-circle">
                    <i class="fas fa-flag-checkered"></i>
                </div>
                <div class="step-num">04</div>
                <h6 class="step-title">Peluncuran</h6>
                <p class="step-desc">Testing, penyerahan, dan dukungan purna jual yang berkelanjutan.</p>
            </div>
                    </div>
    </div>
</section>


<section class="section-faq">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-4 reveal-left">
                <div class="section-badge"><i class="fas fa-question-circle"></i> FAQ & Harga Pembuatan Website</div>
                <h2 class="section-title mt-2">Pertanyaan Seputar <span>Pembuatan Website</span></h2>
                <p class="section-sub text-start mt-3">Temukan jawaban atas pertanyaan yang sering diajukan seputar layanan jasa pembuatan website dan aplikasi kami.</p>
                <a href="/contact" class="btn-seli-primary mt-4 d-inline-flex">
                    Tanya Lebih Lanjut <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            <div class="col-lg-8 reveal-right">
                <div class="accordion faq-accordion" id="accordionFAQ">
                                                            <div class="faq-item">
                        <button class="faq-question " type="button"
                                data-bs-toggle="collapse" data-bs-target="#faq0">
                            Berapa lama proses pembuatan aplikasi?
                            <span class="faq-icon"><i class="fas fa-plus"></i></span>
                        </button>
                        <div id="faq0" class="collapse show">
                            <div class="faq-answer">Tergantung kompleksitasnya. Website umumnya 2-4 minggu, sedangkan sistem enterprise bisa 1-3 bulan.</div>
                        </div>
                    </div>
                                        <div class="faq-item">
                        <button class="faq-question collapsed" type="button"
                                data-bs-toggle="collapse" data-bs-target="#faq1">
                            Apakah ada biaya tambahan setelah selesai?
                            <span class="faq-icon"><i class="fas fa-plus"></i></span>
                        </button>
                        <div id="faq1" class="collapse ">
                            <div class="faq-answer">Biaya utama adalah pembuatan. Untuk hosting dan domain ada biaya perpanjangan tahunan, serta maintenance jika diperlukan.</div>
                        </div>
                    </div>
                                        <div class="faq-item">
                        <button class="faq-question collapsed" type="button"
                                data-bs-toggle="collapse" data-bs-target="#faq2">
                            Apakah sistem bisa di-custom sepenuhnya?
                            <span class="faq-icon"><i class="fas fa-plus"></i></span>
                        </button>
                        <div id="faq2" class="collapse ">
                            <div class="faq-answer">Tentu! Kami spesialis custom software. Sistem kami buat 100% mengikuti alur kerja bisnis Anda dari awal.</div>
                        </div>
                    </div>
                                        <div class="faq-item">
                        <button class="faq-question collapsed" type="button"
                                data-bs-toggle="collapse" data-bs-target="#faq3">
                            Teknologi apa yang kalian gunakan?
                            <span class="faq-icon"><i class="fas fa-plus"></i></span>
                        </button>
                        <div id="faq3" class="collapse ">
                            <div class="faq-answer">Kami menggunakan teknologi modern: Laravel, React, Vue.js, Flutter, dan berbagai stack lain sesuai kebutuhan proyek.</div>
                        </div>
                    </div>
                                    </div>
            </div>
        </div>
    </div>
</section>


<section class="cta-section">
    <div class="glowing-orb" style="width:350px;height:350px;background:rgba(186,223,211,.15);top:-100px;left:-80px;"></div>
    <div class="glowing-orb" style="width:250px;height:250px;background:rgba(255,255,255,.08);bottom:-60px;right:-60px;"></div>
    <div class="container text-center" style="position:relative;z-index:1;">
        <div class="section-badge reveal" style="background:rgba(255,255,255,.15);color:#fff;">
            <i class="fas fa-rocket"></i> Mari Mulai
        </div>
        <h2 class="fw-800 text-white reveal" style="font-size:clamp(1.8rem,4vw,2.8rem);font-weight:800;">
            Siap Memulai Proyek Anda?
        </h2>
        <p class="reveal" style="color:rgba(255,255,255,.8);font-size:1.1rem;max-width:500px;margin:0 auto 2rem;">
            Konsultasikan kebutuhan IT Anda sekarang, gratis dan tanpa kewajiban.
        </p>
        <a href="https://wa.me/1234567890" class="btn-seli-white reveal" target="_blank">
            <i class="fab fa-whatsapp"></i> Hubungi Kami Sekarang
        </a>
    </div>
</section>

<style>
/* ====== HERO ====== */
.hero-section {
    position: relative;
    background: linear-gradient(135deg, #e8f5f0 0%, #f4f9f7 50%, #ffffff 100%);
    overflow: hidden;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}
.hero-bg-mesh {
    position: absolute; inset: 0;
    background-image: radial-gradient(rgba(7,150,106,.07) 1px, transparent 1px);
    background-size: 32px 32px;
    pointer-events: none;
}
.hero-orb {
    position: absolute; border-radius: 50%;
    pointer-events: none; filter: blur(80px);
}
.hero-orb-1 { width:500px;height:500px;background:rgba(7,150,106,.12);top:-100px;right:-80px; }
.hero-orb-2 { width:300px;height:300px;background:rgba(186,223,211,.25);bottom:0;left:-50px; }
.hero-container { flex: 1; }
.min-vh-hero { min-height: calc(100vh - 88px); padding: 80px 0 60px; }
.hero-text { padding-right: 2rem; }
.hero-title {
    font-size: clamp(2.2rem, 5vw, 3.5rem);
    font-weight: 900;
    line-height: 1.15;
    color: var(--clr-primary-dk);
    margin: 1rem 0 1.25rem;
}
.hero-title span { color: var(--clr-primary); }
.hero-sub { font-size: 1.1rem; color: var(--clr-text-muted); line-height: 1.7; max-width: 480px; margin-bottom: 2rem; }
.hero-cta { display: flex; gap: 14px; flex-wrap: wrap; margin-bottom: 2.5rem; }
.hero-stats { display: flex; align-items: center; gap: 1.5rem; flex-wrap: wrap; }
.stat-item { text-align: center; }
.stat-num { display: block; font-size: 1.6rem; font-weight: 800; color: var(--clr-primary); line-height: 1; }
.stat-lbl { font-size: .75rem; color: var(--clr-text-muted); text-transform: uppercase; letter-spacing: .5px; }
.stat-divider { width: 1px; height: 36px; background: var(--clr-border); }
/* Hero visual column */
.hero-visual-col { padding-left: 1rem; }
.hero-visual-wrap {
    position: relative;
    width: 100%;
    max-width: 520px;
}

/* Floating badges */
.h-badge {
    position: absolute;
    z-index: 10;
    background: #fff;
    border-radius: 14px;
    padding: 10px 16px;
    display: flex;
    align-items: center;
    gap: 12px;
    box-shadow: 0 8px 30px rgba(7,150,106,.18);
    animation: floatBadge 3.5s ease-in-out infinite;
    white-space: nowrap;
}
.h-badge-tl { top: -18px; left: -18px; animation-delay: 0s; }
.h-badge-br { bottom: 70px; right: -18px; animation-delay: 1.8s; }
.h-badge-icon {
    width: 34px; height: 34px;
    border-radius: 50%;
    background: rgba(7,150,106,.12);
    color: var(--clr-primary);
    display: flex; align-items: center; justify-content: center;
    font-size: .9rem; flex-shrink: 0;
}
.h-badge-icon.star { background: rgba(255,180,0,.12); color: #f59e0b; }
.h-badge-val { font-size: .82rem; font-weight: 700; color: var(--clr-primary-dk); line-height: 1.2; }
.h-badge-sub { font-size: .7rem; color: var(--clr-text-muted); }
@keyframes floatBadge {
    0%,100% { transform: translateY(0); }
    50%      { transform: translateY(-10px); }
}

/* Hero Image Visual */
.hero-main-img {
    position: relative;
    z-index: 1;
    filter: drop-shadow(0 20px 50px rgba(7,150,106,.15));
}
.hero-img-anim {
    border-radius: 24px;
    animation: mainImgFloat 6s ease-in-out infinite;
    position: relative;
    z-index: 2;
}
.img-glow {
    position: absolute;
    top: 50%; left: 50%;
    transform: translate(-50%, -50%);
    width: 120%; height: 120%;
    background: radial-gradient(circle, rgba(7,150,106,0.15) 0%, transparent 70%);
    z-index: 0;
    pointer-events: none;
    animation: glowPulse 4s ease-in-out infinite;
}

@keyframes mainImgFloat {
    0%, 100% { transform: translateY(0) rotate(0deg); }
    33% { transform: translateY(-15px) rotate(1deg); }
    66% { transform: translateY(-5px) rotate(-1deg); }
}

@keyframes glowPulse {
    0%, 100% { opacity: 0.5; transform: translate(-50%, -50%) scale(1); }
    50% { opacity: 0.8; transform: translate(-50%, -50%) scale(1.1); }
}

/* Service Chips */
.hero-chips {
    display: flex;
    gap: 10px;
    margin-top: 16px;
    flex-wrap: wrap;
}
.hero-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #fff;
    border: 1px solid var(--clr-border);
    border-radius: 99px;
    padding: 7px 16px;
    font-size: .8rem;
    font-weight: 600;
    color: var(--clr-primary-dk);
    box-shadow: var(--shadow-sm);
    transition: all .25s ease;
}
.hero-chip i { color: var(--clr-primary); }
.hero-chip:hover {
    background: var(--clr-primary);
    color: #fff;
    border-color: var(--clr-primary);
    transform: translateY(-2px);
}
.hero-chip:hover i { color: #fff; }

.hero-wave { position: relative; margin-top: auto; line-height: 0; }
.hero-wave svg { display: block; height: 80px; width: 100%; }

/* ====== LAYANAN ====== */
.section-layanan {
    background: #f4f9f7;
    padding: 90px 0;
}
.service-card {
    background: #fff;
    border-radius: 20px;
    padding: 36px 28px;
    border: 1px solid var(--clr-border);
    transition: all .35s ease;
    height: 100%;
    position: relative;
    overflow: hidden;
}
.service-card::before {
    content: '';
    position: absolute; inset: 0;
    background: linear-gradient(135deg, rgba(7,150,106,.03), transparent);
    transition: opacity .35s ease;
    opacity: 0;
}
.service-card:hover { transform: translateY(-8px); box-shadow: var(--shadow-lg); border-color: rgba(7,150,106,.25); }
.service-card:hover::before { opacity: 1; }
.service-card-featured {
    background: linear-gradient(135deg, var(--clr-primary) 0%, var(--clr-primary-dk) 100%);
    border-color: transparent;
    color: #fff;
}
.service-card-featured .service-icon-wrap { background: rgba(255,255,255,.15); color: #fff; }
.service-card-featured .service-title { color: #fff; }
.service-card-featured .service-desc { color: rgba(255,255,255,.8); }
.service-card-featured .service-link { color: #badfd3; }
.service-card-featured .service-link:hover { color: #fff; }
.service-badge-top {
    position: absolute; top: 20px; right: 20px;
    background: rgba(255,255,255,.25);
    color: #fff;
    font-size: .72rem; font-weight: 700;
    letter-spacing: .8px; text-transform: uppercase;
    padding: 4px 12px; border-radius: 99px;
}
.service-icon-wrap {
    width: 64px; height: 64px;
    border-radius: 16px;
    background: rgba(7,150,106,.1);
    display: flex; align-items: center; justify-content: center;
    color: var(--clr-primary);
    font-size: 1.6rem;
    margin-bottom: 1.25rem;
    transition: all .3s ease;
}
.service-card:hover .service-icon-wrap { transform: scale(1.1) rotate(-5deg); }
.service-title { font-size: 1.15rem; font-weight: 700; color: var(--clr-primary-dk); margin-bottom: .75rem; }
.service-desc { font-size: .9rem; color: var(--clr-text-muted); line-height: 1.65; margin-bottom: 1.5rem; }
.service-link {
    font-size: .88rem; font-weight: 600;
    color: var(--clr-primary);
    text-decoration: none;
    display: inline-flex; align-items: center; gap: 6px;
    transition: gap .25s ease;
}
.service-link:hover { gap: 10px; }

/* ====== KEUNGGULAN ====== */
.section-keunggulan { padding: 90px 0; background: #fff; }
.advantage-card {
    background: #fff;
    border-radius: 20px;
    padding: 32px 24px;
    border: 1px solid var(--clr-border);
    height: 100%;
    position: relative;
    overflow: hidden;
    transition: all .35s ease;
}
.advantage-card:hover { transform: translateY(-6px); box-shadow: var(--shadow-md); border-color: rgba(7,150,106,.3); }
.advantage-card:hover .advantage-icon { transform: scale(1.1) rotate(-8deg); background: var(--clr-primary); color: #fff; }
.advantage-number {
    position: absolute; top: 20px; right: 20px;
    font-size: 2.5rem; font-weight: 900;
    color: rgba(7,150,106,.07);
    line-height: 1;
}
.advantage-icon {
    width: 56px; height: 56px;
    border-radius: 14px;
    background: rgba(7,150,106,.1);
    color: var(--clr-primary);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.4rem;
    margin-bottom: 1.25rem;
    transition: all .3s ease;
}
.advantage-title { font-size: 1rem; font-weight: 700; color: var(--clr-primary-dk); margin-bottom: .5rem; }
.advantage-desc { font-size: .88rem; color: var(--clr-text-muted); line-height: 1.65; margin: 0; }

/* ====== PROSES ====== */
.section-proses { padding: 90px 0; background: #f4f9f7; }
.proses-steps {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 0;
    position: relative;
}
.proses-step {
    text-align: center;
    padding: 0 20px;
    position: relative;
}
.step-connector {
    display: none;
}
.proses-steps::before {
    content: '';
    position: absolute;
    top: 44px; left: calc(12.5% + 20px); right: calc(12.5% + 20px);
    height: 2px;
    background: linear-gradient(90deg, var(--clr-primary-lt), var(--clr-primary));
    z-index: 0;
}
.step-circle {
    width: 88px; height: 88px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--clr-primary), var(--clr-primary-dk));
    color: #fff;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.6rem;
    margin: 0 auto 1rem;
    position: relative; z-index: 1;
    box-shadow: 0 8px 24px rgba(7,150,106,.3);
    transition: all .3s ease;
}
.proses-step:hover .step-circle { transform: scale(1.1); box-shadow: 0 12px 32px rgba(7,150,106,.45); }
.step-num {
    font-size: .72rem; font-weight: 700;
    letter-spacing: 1px; text-transform: uppercase;
    color: var(--clr-primary);
    margin-bottom: .4rem;
}
.step-title { font-size: 1rem; font-weight: 700; color: var(--clr-primary-dk); margin-bottom: .4rem; }
.step-desc { font-size: .83rem; color: var(--clr-text-muted); line-height: 1.6; margin: 0; }

/* ====== FAQ ====== */
.section-faq { padding: 90px 0; background: #fff; }
.faq-accordion { display: flex; flex-direction: column; gap: .75rem; }
.faq-item {
    background: #fff;
    border-radius: 14px;
    border: 1px solid var(--clr-border);
    overflow: hidden;
    transition: box-shadow .3s ease;
}
.faq-item:hover { box-shadow: var(--shadow-sm); }
.faq-question {
    width: 100%; text-align: left;
    background: none; border: none;
    padding: 18px 20px;
    font-weight: 600; font-size: .95rem;
    color: var(--clr-primary-dk);
    display: flex; align-items: center; justify-content: space-between;
    gap: 12px; cursor: pointer;
    transition: color .25s ease;
}
.faq-question:hover { color: var(--clr-primary); }
.faq-icon {
    width: 28px; height: 28px; flex-shrink: 0;
    border-radius: 50%;
    background: rgba(7,150,106,.1);
    color: var(--clr-primary);
    display: flex; align-items: center; justify-content: center;
    font-size: .75rem;
    transition: all .3s ease;
}
.faq-question:not(.collapsed) .faq-icon { background: var(--clr-primary); color: #fff; transform: rotate(45deg); }
.faq-answer { padding: 0 20px 18px; color: var(--clr-text-muted); font-size: .9rem; line-height: 1.7; }

/* ====== RESPONSIVE ====== */
@media (max-width: 991px) {
    .min-vh-hero { min-height: auto; padding: 50px 0 40px; }
    .hero-text { padding-right: 0; text-align: center; }
    .hero-cta { justify-content: center; }
    .hero-stats { justify-content: center; }
    .hero-visual { margin-top: 2.5rem; }
    .proses-steps { grid-template-columns: 1fr 1fr; gap: 2rem; }
    .proses-steps::before { display: none; }
}
@media (max-width: 576px) {
    .proses-steps { grid-template-columns: 1fr; }
    .hero-title { font-size: 2rem; }
}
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

<!-- Mirrored from http://selicorp.com/ by HTTrack Website Copier/3.x [XR&CO], Mon, 16 Nov 2026 08:06:51 GMT -->
</html>







