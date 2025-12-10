@extends('layouts.guest')

@section('title', 'Furgetech Academy - Belajar Coding Profesional')

{{-- Font Awesome + Google Fonts --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

<style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
    :root {
        --primary: #4338ca;
        --purple-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --gray-bg: #f8fafc;
    }

    /* NAVBAR — TOMBOL MASUK & DAFTAR DI KIRI ATAS */
    .navbar-top {
        position: fixed; top: 0; left: 0; right: 0;
        background: white;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        z-index: 9999;
        padding: 14px 0;
    }
    .navbar-container {
        max-width: 1400px; margin: 0 auto; padding: 0 24px;
        display: flex; align-items: center; justify-content: space-between; height: 72px;
    }
    .left-group { display: flex; align-items: center; gap: 20px; }
    .logo { width: 44px; height: 44px; }
    .search-wrapper { position: relative; height: 52px; flex: 1; max-width: 520px; }
    .search-input {
        width: 100%; height: 100%; padding: 0 20px 0 56px;
        border: 1px solid #e2e8f0; border-radius: 9999px; background: #f1f5f9;
        font-size: 1rem; outline: none; transition: all 0.3s;
    }
    .search-input:focus { background: white; border-color: var(--primary); box-shadow: 0 0 0 5px rgba(67,56,202,0.15); }
    .search-icon { position: absolute; left: 20px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 1.1rem; }

    .auth-group { display: flex; align-items: center; gap: 12px; margin-left: 24px; }
    .btn-auth {
        height: 52px; padding: 0 32px; border-radius: 9999px;
        font-weight: 600; font-size: 0.95rem; display: flex; align-items: center; justify-content: center;
        text-decoration: none; transition: all 0.3s; white-space: nowrap;
    }
    .btn-masuk { background: transparent; color: #374151; border: 1px solid #e2e8f0; }
    .btn-masuk:hover { background: #f1f5f9; color: var(--primary); border-color: var(--primary); }
    .btn-daftar { background: var(--primary); color: white; border: none; box-shadow: 0 6px 20px rgba(67,56,202,0.3); }
    .btn-daftar:hover { background: #3730a3; transform: translateY(-2px); box-shadow: 0 12px 30px rgba(67,56,202,0.4); }

    .nav-right { display: flex; align-items: center; gap: 32px; }
    .nav-right a { color: #374151; font-weight: 600; font-size: 0.95rem; text-decoration: none; transition: color 0.3s; }
    .nav-right a:hover { color: var(--primary); }

    /* HERO */
    .hero {
        background: var(--purple-gradient);
        min-height: 100vh; display: flex; align-items: center; justify-content: center;
        text-align: center; color: white; padding-top: 120px;
    }
    .hero h1 { font-size: 3.5rem; font-weight: 900; line-height: 1.1; margin-bottom: 1.5rem; }
    @media (min-width: 768px) { .hero h1 { font-size: 5.2rem; } }
    .btn-hero {
        background: white; color: #667eea; font-weight: 800; padding: 20px 80px;
        border-radius: 60px; font-size: 1.5rem; box-shadow: 0 20px 50px rgba(0,0,0,0.3);
        transition: all 0.4s; text-decoration: none; display: inline-block; margin-top: 2rem;
    }
    .btn-hero:hover { transform: translateY(-10px); box-shadow: 0 30px 70px rgba(0,0,0,0.4); }

    /* PARTNER SECTION — 100% MUNCUL & RAPI */
    .partner-section {
        padding: 100px 0 80px;
        background: white;
    }
    .partner-title {
        text-align: center;
        font-size: 2.5rem;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 70px;
    }
    .partner-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 40px;
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 24px;
    }
    .partner-item {
        background: white;
        padding: 32px 20px;
        border-radius: 20px;
        box-shadow: 0 8px 30px rgba(0,0,0,0.08);
        text-align: center;
        transition: all 0.4s ease;
        height: 140px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #f1f5f9;
    }
    .partner-item:hover {
        transform: translateY(-12px);
        box-shadow: 0 25px 50px rgba(0,0,0,0.15);
        border-color: #e0e7ff;
    }
    .partner-item img {
        max-height: 70px;
        max-width: 160px;
        object-fit: contain;
        filter: grayscale(30%) brightness(0.95);
        transition: all 0.4s ease;
    }
    .partner-item:hover img {
        filter: grayscale(0%) brightness(1);
    }

    /* Mobile Responsive */
    @media (max-width: 992px) {
        .search-wrapper { max-width: 350px; }
        .auth-group { gap: 8px; margin-left: 16px; }
        .btn-auth { padding: 0 20px; font-size: 0.9rem; }
    }
    @media (max-width: 768px) {
        .search-wrapper, .auth-group { display: none; }
        .partner-grid { grid-template-columns: repeat(3, 1fr); gap: 24px; }
        .partner-item { height: 110px; padding: 20px; }
        .partner-title { font-size: 2rem; margin-bottom: 50px; }
    }
</style>

@section('content')

{{-- NAVBAR — TOMBOL MASUK & DAFTAR DI KIRI ATAS --}}
<nav class="navbar-top">
    <div class="navbar-container">
        <div class="left-group">
            <a href="/">
                <svg class="logo" viewBox="0 0 24 24" fill="none">
                    <circle cx="12" cy="12" r="10" stroke="#4338ca" stroke-width="3"/>
                    <path d="M8 12L11 15L16 9" stroke="#4338ca" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>

            <div class="search-wrapper">
                <i class="fas fa-search search-icon"></i>
                <input type="text" class="search-input" placeholder="Apa yang ingin Anda pelajari hari ini?">
            </div>

            <div class="auth-group">
                @guest
                    <a href="{{ route('login') }}" class="btn-auth btn-masuk">Masuk</a>
                    <a href="{{ route('register') }}" class="btn-auth btn-daftar">Daftar</a>
                @else
                    <a href="{{ route('admin.dashboard') }}" class="btn-auth btn-daftar">Dashboard</a>
                @endguest
            </div>
        </div>

        <div class="nav-right">
            <a href="#">Learning Path</a>
            <a href="#">Langganan</a>
            <a href="#">Program</a>
            <a href="#">Capaian & Dampak</a>
            <a href="#">Lainnya</a>
        </div>

        <button class="d-lg-none btn p-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu">
            <i class="fas fa-bars fa-xl"></i>
        </button>
    </div>
</nav>

{{-- HERO --}}
<section class="hero">
    <div class="container">
        <h1 class="display-1 fw-bold mb-4">
            Bangun Karirmu Sebagai<br>
            <span class="text-warning">Developer Profesional</span>
        </h1>
        <p class="lead fs-3 mb-5 opacity-90">
            Mulai belajar terarah dengan <strong>learning path</strong> dari expert industri
        </p>
        <a href="{{ route('login') }}" class="btn-hero">
            Belajar Sekarang <i class="fas fa-arrow-right ms-4"></i>
        </a>
    </div>
</section>

{{-- SECTION PARTNER — 100% MUNCUL & RAPI --}}
<section class="partner-section">
    <div class="container">
        <h2 class="partner-title">Telah dipercaya oleh</h2>
        <div class="partner-grid">
            @php
                $partners = [
                    'https://upload.wikimedia.org/wikipedia/commons/2/2f/Google_2015_logo.svg',
                    'https://upload.wikimedia.org/wikipedia/commons/4/44/Microsoft_logo.svg',
                    'https://upload.wikimedia.org/wikipedia/commons/9/93/Amazon_Web_Services_Logo.svg',
                    'https://upload.wikimedia.org/wikipedia/commons/5/51/IBM_logo.svg',
                    'https://dicoding-web-img.sgp1.cdn.digitaloceanspaces.com/original/Commons/line-logo.png',
                    'https://upload.wikimedia.org/wikipedia/commons/2/24/Samsung_Logo.svg',
                    'https://upload.wikimedia.org/wikipedia/commons/c/c9/Intel-logo.svg',
                    'https://upload.wikimedia.org/wikipedia/commons/8/82/Lenovo_global_corporate_logo.png',
                    'https://dicoding-web-img.sgp1.cdn.digitaloceanspaces.com/original/Commons/xl-axiata-logo.png',
                    'https://dicoding-web-img.sgp1.cdn.digitaloceanspaces.com/original/Commons/kemdikbud-logo.png',
                    'https://dicoding-web-img.sgp1.cdn.digitaloceanspaces.com/original/Commons/kampus-merdeka-logo.png',
                    'https://dicoding-web-img.sgp1.cdn.digitaloceanspaces.com/original/Commons/bangkit-logo.png',
                ];
            @endphp

            @foreach($partners as $url)
            <div class="partner-item">
                <img src="{{ $url }}"
                     alt="Partner Logo"
                     onerror="this.style.display='none'">
            </div>
            @endforeach
        </div>
    </div>
</section>

@endsection
