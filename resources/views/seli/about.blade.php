<!DOCTYPE html>
<html lang="id">

<!-- Mirrored from http://selicorp.com/about by HTTrack Website Copier/3.x [XR&CO], Mon, 16 Nov 2026 08:06:52 GMT -->
<!-- Added by HTTrack --><meta http-equiv="content-type" content="text/html;charset=utf-8" /><!-- /Added by HTTrack -->
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - PT Semanggi Lentera Indonesia</title>
    <meta name="description" content="Mengenal PT Semanggi Lentera Indonesia, software house profesional yang menyediakan jasa pembuatan website company profile dan aplikasi custom inovatif.">
    <link rel="icon" href="/seli/favicon.ico" type="image/x-icon">
    <link rel="canonical" href="/about">

    <!-- Open Graph / Social Sharing -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="Tentang Kami - PT Semanggi Lentera Indonesia">
    <meta property="og:description" content="Mengenal PT Semanggi Lentera Indonesia, software house profesional yang menyediakan jasa pembuatan website company profile dan aplikasi custom inovatif.">
    <meta property="og:url" content="about.html">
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
                        <a class="nav-link active" href="/about">Tentang Kami</a>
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
        
<!-- Page Header -->
<section class="page-header-about" style="background: linear-gradient(rgba(23,29,60,0.8), rgba(23,29,60,0.8)), url(/seli/images/about-header.png'); background-size: cover; background-position: center;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h1 class="display-4 fw-bold text-white mb-3">Tentang Kami</h1>
                <p class="lead text-white mb-0">
                    Mengenal lebih dekat PT Semanggi Lentera Indonesia, software house Indonesia dengan komitmen memberikan solusi jasa pembuatan website profesional dan pengembangan aplikasi kustom untuk bisnis Anda.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Profil Perusahaan Section -->
<section class="company-profile-section py-5 bg-light">
    <div class="container">
        <div class="row align-items-center mb-5">
            <div class="col-lg-12">
                <div class="d-flex align-items-start mb-4">
                    <div class="profile-icon-box me-4 flex-shrink-0">
                        <i class="fas fa-code"></i>
                    </div>
                    <div>
                        <h2 class="profile-title mb-3">PROFIL PERUSAHAAN</h2>
                        <p class="profile-description text-muted mb-4">
                            Kami hadir sebagai mitra teknologi terpercaya untuk mendukung transformasi digital bisnis Anda. Sebagai software house profesional, PT Semanggi Lentera Indonesia menawarkan solusi lengkap mulai dari pengembangan website, aplikasi mobile, hingga sistem informasi perusahaan yang disesuaikan dengan kebutuhan spesifik Anda.
                        </p>
                        
                        <div class="row g-4">
                            <div class="col-md-6">
                                <ul class="profile-features list-unstyled">
                                    <li class="mb-3">
                                        <i class="fas fa-chevron-right me-2" style="color:#7657ff;font-size:.8rem;"></i>
                                        <span>SOLUSI INOVATIF</span>
                                    </li>
                                    <li class="mb-3">
                                        <i class="fas fa-chevron-right me-2" style="color:#7657ff;font-size:.8rem;"></i>
                                        <span>PENGEMBANGAN PROFESIONAL</span>
                                    </li>
                                    <li class="mb-3">
                                        <i class="fas fa-chevron-right me-2" style="color:#7657ff;font-size:.8rem;"></i>
                                        <span>TEKNOLOGI TERKINI</span>
                                    </li>
                                    <li class="mb-3">
                                        <i class="fas fa-chevron-right me-2" style="color:#7657ff;font-size:.8rem;"></i>
                                        <span>DUKUNGAN PENUH</span>
                                    </li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <ul class="profile-features list-unstyled">
                                    <li class="mb-3">
                                        <i class="fas fa-chevron-right me-2" style="color:#7657ff;font-size:.8rem;"></i>
                                        <span>KODE BERKUALITAS</span>
                                    </li>
                                    <li class="mb-3">
                                        <i class="fas fa-chevron-right me-2" style="color:#7657ff;font-size:.8rem;"></i>
                                        <span>KEAMANAN TERJAMIN</span>
                                    </li>
                                    <li class="mb-3">
                                        <i class="fas fa-chevron-right me-2" style="color:#7657ff;font-size:.8rem;"></i>
                                        <span>PERFORMA TINGGI</span>
                                    </li>
                                    <li class="mb-3">
                                        <i class="fas fa-chevron-right me-2" style="color:#7657ff;font-size:.8rem;"></i>
                                        <span>SCALABLE & RELIABLE</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        
                        <div class="d-flex gap-3 mt-4 flex-wrap">
                            <a href="/contact" class="btn btn-contact-about btn-custom-size px-4">
                                KONSULTASI SEKARANG
                            </a>
                            <a href="/services" class="btn btn-outline-light-about btn-custom-size px-4">
                                LIHAT LAYANAN
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Visi Misi Section -->
<section class="vision-mission-section py-4">
    <div class="container">
        <div class="row g-4">
            <!-- Visi -->
            <div class="col-lg-6">
                <div class="vision-mission-card h-100">
                    <div class="vm-icon-wrapper mb-3">
                        <i class="fas fa-eye"></i>
                    </div>
                    <h3 class="vm-title mb-3">VISI</h3>
                    <p class="vm-content">
                        Menjadi perusahaan teknologi dan pengembangan perangkat lunak terdepan di Indonesia yang memberikan solusi digital inovatif dan berdampak positif bagi kemajuan bisnis klien.
                    </p>
                </div>
            </div>
            
            <!-- Misi -->
            <div class="col-lg-6">
                <div class="vision-mission-card h-100">
                    <div class="vm-icon-wrapper mb-3">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <h3 class="vm-title mb-3">MISI</h3>
                    <ol class="vm-content vm-list">
                        <li>Mengembangkan solusi perangkat lunak yang inovatif, efisien, dan berkualitas tinggi.</li>
                        <li>Memberikan layanan konsultasi IT yang profesional dan berorientasi pada kepuasan klien.</li>
                        <li>Membangun kemitraan strategis jangka panjang dengan klien dari berbagai sektor industri.</li>
                        <li>Menghadirkan transformasi digital yang tepat guna untuk meningkatkan efisiensi operasional.</li>
                        <li>Terus berinovasi dan mengadopsi perkembangan teknologi terbaru.</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="stats-section py-5 text-white" style="background-color: #171d3c;">
    <div class="container">
        <div class="row text-center g-4">
            <div class="col-md-3">
                <h2 class="fw-bold mb-0">50+</h2>
                <p class="mb-0">Proyek Selesai</p>
            </div>
            <div class="col-md-3">
                <h2 class="fw-bold mb-0">50+</h2>
                <p class="mb-0">Klien Puas</p>
            </div>
            <div class="col-md-3">
                <h2 class="fw-bold mb-0">10+</h2>
                <p class="mb-0">Tenaga Ahli</p>
            </div>
            <div class="col-md-3">
                <h2 class="fw-bold mb-0">3+</h2>
                <p class="mb-0">Tahun Pengalaman</p>
            </div>
        </div>
    </div>
</section>

<!-- Sejarah & Nilai Section -->
<section class="story-values-section py-5 bg-white">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <h2 class="fw-bold mb-4"><span style="color: #7657ff;">Cerita</span> Kami</h2>
                <p class="text-muted">
                    PT Semanggi Lentera Indonesia adalah badan usaha resmi berbentuk Perseroan Terbatas yang didirikan dengan visi untuk menjembatani kesenjangan teknologi bagi pelaku bisnis di Indonesia. Berawal dari sebuah tim kecil yang bersemangat dalam dunia pengembangan perangkat lunak, kini kami telah berkembang menjadi mitra strategis bagi berbagai perusahaan berskala nasional.
                </p>
                <p class="text-muted">
                    Kami percaya bahwa teknologi seharusnya mempermudah, bukan mempersulit. Itulah mengapa setiap baris kode yang kami tulis dan setiap sistem yang kami rancang selalu mengutamakan kemudahan penggunaan dan efektivitas hasil.
                </p>
            </div>
            <div class="col-lg-6">
                <div class="row g-4">
                    <div class="col-sm-6">
                        <div class="value-item p-4 rounded-4 shadow-sm border h-100">
                            <i class="fas fa-handshake fa-2x mb-3" style="color: #7657ff;"></i>
                            <h5 class="fw-bold">Integritas</h5>
                            <p class="small text-muted mb-0">Membangun kepercayaan melalui kejujuran dan transparansi.</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="value-item p-4 rounded-4 shadow-sm border h-100">
                            <i class="fas fa-rocket fa-2x mb-3" style="color: #7657ff;"></i>
                            <h5 class="fw-bold">Inovasi</h5>
                            <p class="small text-muted mb-0">Selalu mencari cara baru dan lebih baik untuk solusi Anda.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Tech Stack Section -->
<section class="tech-stack-section py-5">
    <div class="container-fluid px-0">
        <div class="row">
            <div class="col-12 text-center mb-4">
                <h2 class="partners-title mb-3">Teknologi Yang Kami Gunakan</h2>
                <div class="partners-divider mx-auto"></div>
            </div>
        </div>
        
        <div class="marquee-wrapper mt-4">
            <div class="marquee-content">
                                
                
                                    <div class="tech-item">
                        <i class="fab fa-laravel fa-3x" style="color: #FF2D20;"></i>
                        <p class="mt-2 fw-bold text-dark mb-0">Laravel</p>
                    </div>
                                    <div class="tech-item">
                        <i class="fab fa-react fa-3x" style="color: #61DAFB;"></i>
                        <p class="mt-2 fw-bold text-dark mb-0">React</p>
                    </div>
                                    <div class="tech-item">
                        <i class="fab fa-vuejs fa-3x" style="color: #4fadc0;"></i>
                        <p class="mt-2 fw-bold text-dark mb-0">Vue.js</p>
                    </div>
                                    <div class="tech-item">
                        <i class="fab fa-node-js fa-3x" style="color: #5e3399;"></i>
                        <p class="mt-2 fw-bold text-dark mb-0">Node.js</p>
                    </div>
                                    <div class="tech-item">
                        <i class="fab fa-python fa-3x" style="color: #3776AB;"></i>
                        <p class="mt-2 fw-bold text-dark mb-0">Python</p>
                    </div>
                                    <div class="tech-item">
                        <i class="fab fa-php fa-3x" style="color: #777BB4;"></i>
                        <p class="mt-2 fw-bold text-dark mb-0">PHP</p>
                    </div>
                                    <div class="tech-item">
                        <i class="fab fa-js fa-3x" style="color: #F7DF1E;"></i>
                        <p class="mt-2 fw-bold text-dark mb-0">JavaScript</p>
                    </div>
                                    <div class="tech-item">
                        <i class="fab fa-aws fa-3x" style="color: #FF9900;"></i>
                        <p class="mt-2 fw-bold text-dark mb-0">AWS</p>
                    </div>
                                    <div class="tech-item">
                        <i class="fab fa-docker fa-3x" style="color: #2496ED;"></i>
                        <p class="mt-2 fw-bold text-dark mb-0">Docker</p>
                    </div>
                                    <div class="tech-item">
                        <i class="fab fa-github fa-3x" style="color: #181717;"></i>
                        <p class="mt-2 fw-bold text-dark mb-0">GitHub</p>
                    </div>
                                
                
                                    <div class="tech-item">
                        <i class="fab fa-laravel fa-3x" style="color: #FF2D20;"></i>
                        <p class="mt-2 fw-bold text-dark mb-0">Laravel</p>
                    </div>
                                    <div class="tech-item">
                        <i class="fab fa-react fa-3x" style="color: #61DAFB;"></i>
                        <p class="mt-2 fw-bold text-dark mb-0">React</p>
                    </div>
                                    <div class="tech-item">
                        <i class="fab fa-vuejs fa-3x" style="color: #4fadc0;"></i>
                        <p class="mt-2 fw-bold text-dark mb-0">Vue.js</p>
                    </div>
                                    <div class="tech-item">
                        <i class="fab fa-node-js fa-3x" style="color: #5e3399;"></i>
                        <p class="mt-2 fw-bold text-dark mb-0">Node.js</p>
                    </div>
                                    <div class="tech-item">
                        <i class="fab fa-python fa-3x" style="color: #3776AB;"></i>
                        <p class="mt-2 fw-bold text-dark mb-0">Python</p>
                    </div>
                                    <div class="tech-item">
                        <i class="fab fa-php fa-3x" style="color: #777BB4;"></i>
                        <p class="mt-2 fw-bold text-dark mb-0">PHP</p>
                    </div>
                                    <div class="tech-item">
                        <i class="fab fa-js fa-3x" style="color: #F7DF1E;"></i>
                        <p class="mt-2 fw-bold text-dark mb-0">JavaScript</p>
                    </div>
                                    <div class="tech-item">
                        <i class="fab fa-aws fa-3x" style="color: #FF9900;"></i>
                        <p class="mt-2 fw-bold text-dark mb-0">AWS</p>
                    </div>
                                    <div class="tech-item">
                        <i class="fab fa-docker fa-3x" style="color: #2496ED;"></i>
                        <p class="mt-2 fw-bold text-dark mb-0">Docker</p>
                    </div>
                                    <div class="tech-item">
                        <i class="fab fa-github fa-3x" style="color: #181717;"></i>
                        <p class="mt-2 fw-bold text-dark mb-0">GitHub</p>
                    </div>
                            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section py-5">
    <div class="container text-center">
        <h2 class="fw-bold mb-3 text-white">Butuh Konsultasi IT?</h2>
        <p class="lead mb-4 text-white">Hubungi kami sekarang untuk mendiskusikan kebutuhan sistem dan aplikasi Anda!</p>
        <a href="/contact" target="_blank" class="btn btn-white-custom btn-lg px-5 fw-bold">
            <i class="fab fa-whatsapp me-2"></i>Hubungi Kami
        </a>
    </div>
</section>

<style>
    /* Prevent horizontal scroll */
    html, body {
        overflow-x: hidden;
        max-width: 100vw;
    }
    
    .page-header-about,
    .company-profile-section,
    .vision-mission-section,
    .commitment-section,
    .tech-stack-section,
    .cta-section {
        overflow-x: hidden;
    }

    /* Page Header */
    .page-header-about {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-color) 100%);
        padding: 100px 0 80px;
        margin-bottom: 0;
    }

    /* Profil Perusahaan Section */
    .profile-icon-box {
        width: 80px;
        height: 80px;
        background: var(--primary-color);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .profile-icon-box i {
        font-size: 2.5rem;
        color: white;
    }

    .profile-title {
        font-size: 2rem;
        font-weight: 700;
        color: var(--secondary-color);
        letter-spacing: 1px;
    }

    .profile-description {
        font-size: 1rem;
        line-height: 1.8;
        color: var(--secondary-color);
    }

    .profile-features {
        font-size: 0.95rem;
    }

    .profile-features li {
        color: var(--secondary-color);
        font-weight: 500;
    }

    .profile-features i {
        font-size: 0.8rem;
    }

    /* Visi Misi Section */
    .vision-mission-card {
        background: white;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 3px 10px rgba(23,29,60,0.06);
        transition: all 0.3s ease;
    }

    .vision-mission-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(23,29,60,0.1);
    }

    .vm-icon-wrapper {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #FFFFFF 0%, var(--primary-color) 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .vm-icon-wrapper i {
        font-size: 1.2rem;
        color: var(--primary-color);
    }

    .vm-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--secondary-color);
        letter-spacing: 0.5px;
        margin-bottom: 15px !important;
    }

    .vm-content {
        font-size: 0.9rem;
        line-height: 1.6;
        color: var(--secondary-color);
        margin: 0;
    }

    .vm-list {
        padding-left: 20px;
    }

    .vm-list li {
        margin-bottom: 12px;
    }

    /* Commitment Section */
    .commitment-headline {
        font-size: 2.5rem;
        font-weight: 700;
        line-height: 1.3;
        color: var(--secondary-color);
    }

    .commitment-text {
        font-size: 1.1rem;
        line-height: 1.8;
        color: var(--secondary-color);
    }

    /* Partners Section (Tech Stack) */
    .partners-title {
        font-size: 2rem;
        font-weight: 700;
        color: var(--secondary-color);
    }

    .partners-divider {
        width: 100px;
        height: 4px;
        background: var(--primary-color);
        margin-top: 15px;
    }

    .tech-stack-section i {
        transition: transform 0.3s ease;
    }

    .tech-stack-section i:hover {
        transform: scale(1.1);
    }

    /* Button Styles */
    .btn-custom-size {
        font-size: 0.95rem;
        padding: 12px 24px;
        font-weight: 600;
        border-radius: 8px;
        letter-spacing: .3px;
    }

    .btn-contact-about {
        background-color: #7657ff;
        border: 2px solid #7657ff;
        color: #ffffff !important;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-contact-about:hover {
        background-color: #171d3c;
        border-color: #171d3c;
        color: #ffffff !important;
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(118,87,255,.35);
    }

    .btn-outline-light-about {
        border: 2px solid #7657ff;
        color: #7657ff !important;
        background: transparent;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-outline-light-about:hover {
        background-color: #7657ff;
        color: #ffffff !important;
        border-color: #7657ff;
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(118,87,255,.35);
    }

    .cta-section {
        background-color: var(--primary-color);
    }

    .btn-white-custom {
        background-color: #ffffff;
        color: #7657ff !important;
        border: 2px solid #ffffff;
        transition: all 0.3s ease;
    }

    .btn-white-custom:hover {
        background-color: #f8f9fa;
        color: #171d3c !important;
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }

    /* Infinite Marquee */
    .marquee-wrapper {
        overflow: hidden;
        white-space: nowrap;
        position: relative;
        padding: 20px 0;
    }

    .marquee-content {
        display: inline-block;
        animation: marquee 30s linear infinite;
        white-space: nowrap;
    }

    .tech-item {
        display: inline-block;
        width: 150px;
        text-align: center;
        margin: 0 30px;
        transition: transform 0.3s ease;
    }

    .tech-item:hover {
        transform: scale(1.1);
    }

    @keyframes marquee {
        0% { transform: translateX(0); }
        100% { transform: translateX(-50%); }
    }

    /* Responsive */
    @media (max-width: 768px) {
        .page-header-about {
            padding: 80px 0 60px;
        }

        .profile-title {
            font-size: 1.5rem;
        }

        .commitment-headline {
            font-size: 1.8rem;
        }

        .tech-item {
            width: 100px;
            margin: 0 15px;
        }
        
        .tech-item i {
            font-size: 2.5rem;
        }
    }
</style>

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

<!-- Mirrored from http://selicorp.com/about by HTTrack Website Copier/3.x [XR&CO], Mon, 16 Nov 2026 08:06:53 GMT -->
</html>







