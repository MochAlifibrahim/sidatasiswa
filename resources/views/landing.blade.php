<!-- 
========================================
LANDING PAGE - VERSI PERBAIKAN OVERLAP
========================================
Deskripsi: Halaman landing dengan dekorasi yang tidak menutupi teks
Fitur: Z-index tersusun benar, responsive mobile, no transform berlebihan
Author: Generated with decoration fix guide
Last Update: Nov 2025
======================================== -->

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SiData - Sistem Informasi Data SMK Wikrama</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <link href="https://cdn.tailwindcss.com" rel="stylesheet">
    @endif
    <style>
        /* ===== CUSTOM STYLES ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        html {
            scroll-behavior: smooth;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
        }
        
        /* ===== COLOR SCHEME ===== */
        :root {
            --primary-blue: #1e40af;
            --primary-dark: #1e3a8a;
            --light-blue: #eff6ff;
            --light-gray: #f8fafc;
            --text-dark: #1f2937;
            --text-light: #6b7280;
            --border-gray: #e5e7eb;
        }
        
        /* Gradient text untuk heading */
        .gradient-text {
            background: linear-gradient(135deg, #1e40af 0%, #1e3a8a 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        /* Gradient background untuk accent */
        .gradient-bg {
            background: linear-gradient(135deg, #1e40af 0%, #1e3a8a 100%);
        }
        
        /* Feature card dengan hover effect */
        .feature-icon {
            width: 56px;
            height: 56px;
            background: linear-gradient(135deg, var(--light-blue) 0%, #dbeafe 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px; /* center horizontally */
            color: var(--primary-blue);
            font-weight: bold;
        }

        /* Feature card styles (restored) */
        .feature-card {
            transition: all 0.3s ease;
            border: none;
            background: white;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            border-radius: 12px;
            text-align: center;
            display: block;
        }

        .feature-card:hover {
            box-shadow: 0 12px 32px rgba(30, 64, 175, 0.12);
            transform: translateY(-6px);
            border-top: 4px solid var(--primary-blue);
        }

        .feature-card .feature-icon {
            margin: 0 auto 20px; /* center icon horizontally and keep spacing */
        }

        .feature-card h3 {
            color: var(--text-dark);
            font-weight: 700;
            margin-bottom: 12px;
            font-size: 18px;
            text-align: center;
        }

        .feature-card p {
            color: var(--text-light);
            font-size: 14px;
            line-height: 1.6;
            text-align: center;
        }
        
        /* ===== BUTTON STYLES ===== */
        .btn-primary {
            background: var(--primary-blue);
            color: white;
            padding: 10px 24px;
            border-radius: 6px;
            border: none;
            font-weight: 500;
            transition: all 0.3s ease;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-primary:hover {
            background: var(--primary-dark);
            box-shadow: 0 4px 12px rgba(30, 64, 175, 0.3);
        }
        
        .btn-secondary {
            background: white;
            color: var(--primary-blue);
            border: 2px solid var(--primary-blue);
            padding: 8px 22px;
            border-radius: 6px;
            font-weight: 500;
            transition: all 0.3s ease;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-secondary:hover {
            background: var(--light-blue);
        }
        
        /* ===== SECTION STYLING ===== */
        .section-title {
            font-size: 36px;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 12px;
            text-align: center;
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--primary-dark) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .section-subtitle {
            font-size: 15px;
            color: var(--text-light);
            text-align: center;
            max-width: 700px;
            margin: 0 auto 48px;
            line-height: 1.8;
            font-weight: 400;
        }
        
        /* ===== NAVBAR STYLING ===== */
        nav {
            background: white;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }
        
        nav a {
            text-decoration: none;
            color: var(--text-dark);
            font-weight: 500;
            font-size: 15px;
            transition: color 0.3s ease;
            padding: 8px 4px;
        }
        
        nav a:hover {
            color: var(--primary-blue);
        }
        
        /* Navbar spacing */
        nav .flex {
            gap: 32px;
        }
        
        /* Logo section */
        nav .flex > div:first-child {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: fit-content;
        }

        nav .flex > div:first-child div:last-child {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        nav .flex > div:first-child div:last-child span {
            font-size: 18px;
            font-weight: 700;
            color: var(--primary-blue);
            line-height: 1;
            letter-spacing: -0.5px;
        }

        nav .flex > div:first-child div:last-child p {
            font-size: 11px;
            font-weight: 600;
            color: var(--text-light);
            letter-spacing: 0.5px;
            margin: 0;
        }
        
        /* Nav links section */
        nav .flex > div:last-child {
            display: flex;
            align-items: center;
            gap: 28px;
        }
        
        /* ===== HERO SECTION ===== */
        .hero-section {
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 50%, #ffffff 100%);
            padding-top: 120px;
            padding-bottom: 60px;
            position: relative;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 20% 50%, rgba(30, 64, 175, 0.05) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(30, 144, 255, 0.05) 0%, transparent 50%);
            pointer-events: none;
        }
        
        .hero-title {
            font-size: 48px;
            font-weight: 700;
            color: var(--text-dark);
            line-height: 1.2;
            margin-bottom: 24px;
        }
        
        .hero-subtitle {
            font-size: 18px;
            color: var(--text-light);
            line-height: 1.8;
            max-width: 600px;
            margin-bottom: 32px;
        }
        
        .hero-buttons {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 32px;
        }
        
        .hero-badges {
            display: flex;
            gap: 24px;
            flex-wrap: wrap;
        }
        
        .badge {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            color: var(--text-light);
        }
        
        .badge-icon {
            width: 20px;
            height: 20px;
            background: #dcfce7;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #15803d;
            font-weight: bold;
        }
        
        /* ===== FEATURES GRID ===== */
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 24px;
            margin-top: 40px;
        }
        
        .feature-icon {
            width: 56px;
            height: 56px;
            background: linear-gradient(135deg, var(--light-blue) 0%, #dbeafe 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            color: var(--primary-blue);
            font-weight: bold;
        }
        
        /* ===== ABOUT SECTION ===== */
        .about-section {
            background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
            position: relative;
        }
        
        .about-section::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(30, 64, 175, 0.08) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }
        
        .about-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 48px;
            align-items: center;
        }
        
        .about-content h2 {
            font-size: 36px;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 28px;
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--primary-dark) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .about-content p {
            color: var(--text-light);
            font-size: 15px;
            line-height: 1.8;
            margin-bottom: 20px;
        }

        /* Center description text in About section */
        .about-content {
            text-align: center;
        }

        /* Section spacing between major sections */
        .landing-section {
            padding-top: 6rem;
            padding-bottom: 6rem;
        }

        @media (max-width: 640px) {
            .landing-section {
                padding-top: 3rem;
                padding-bottom: 3rem;
            }
        }
        
        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 32px;
            margin-top: 36px;
            padding-top: 32px;
            border-top: 2px solid var(--border-gray);
        }
        
        .stat-item {
            text-align: center; /* center statistik */
        }

        .stat-item h3 {
            font-size: 32px;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--primary-dark) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 12px;
        }

        .stat-item p {
            font-size: 14px;
            color: var(--text-light);
            font-weight: 500;
        }

        /* Spotlight (senter) overlay untuk About section */
        .about-spotlight {
            position: absolute;
            left: 50%;
            top: 40%;
            transform: translate(-50%, -50%);
            width: 460px;
            height: 460px;
            border-radius: 50%;
            pointer-events: none;
            z-index: 15; /* di atas dekorasi, di bawah/di atas konten sesuai kebutuhan */
            background: radial-gradient(circle at 35% 35%, rgba(255,255,255,0.95) 0%, rgba(255,255,255,0.6) 20%, rgba(255,255,255,0.12) 45%, transparent 70%);
            mix-blend-mode: screen;
            opacity: 0.9;
        }
        
        .about-image {
            background: linear-gradient(135deg, var(--light-blue) 0%, #dbeafe 100%);
            border-radius: 16px;
            padding: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 32px rgba(30, 64, 175, 0.1);
        }
        
        /* ===== CONTACT SECTION ===== */
        .contact-section {
            background: linear-gradient(135deg, #f0f4f8 0%, #e9ecef 50%, #ffffff 100%);
            position: relative;
        }
        
        .contact-section::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(30, 144, 255, 0.05) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }
        
        .contact-section::after {
            content: '';
            position: absolute;
            top: 50%;
            right: 0;
            width: 350px;
            height: 350px;
            background: radial-gradient(circle, rgba(59, 130, 246, 0.05) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }
        
        .contact-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 24px;
            margin-top: 40px;
        }
        
        .contact-card {
            background: white;
            padding: 36px 28px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }
        
        .contact-card:hover {
            box-shadow: 0 12px 32px rgba(30, 64, 175, 0.12);
            transform: translateY(-6px);
        }
        
        .contact-icon {
            width: 56px;
            height: 56px;
            background: linear-gradient(135deg, var(--light-blue) 0%, #dbeafe 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
            color: var(--primary-blue);
        }
        
        .contact-card h3 {
            font-size: 18px;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 12px;
        }
        
        .contact-card p {
            font-size: 14px;
            color: var(--text-light);
            font-weight: 500;
        }
        
        /* ===== CTA SECTION ===== */
        .cta-section {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--primary-dark) 100%);
            border-radius: 16px;
            padding: 56px 40px;
            text-align: center;
            color: white;
            margin-top: 60px;
            box-shadow: 0 16px 40px rgba(30, 64, 175, 0.2);
        }
        
        .cta-section h3 {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 16px;
        }
        
        .cta-section p {
            font-size: 16px;
            opacity: 0.95;
            margin-bottom: 28px;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
            line-height: 1.6;
        }
        
        .cta-section .btn-primary {
            background: white;
            color: var(--primary-blue);
            font-weight: 600;
        }
        
        .cta-section .btn-primary:hover {
            background: var(--light-blue);
        }
        
        /* ===== FOOTER STYLING ===== */
        footer {
            background: #111827;
            color: #d1d5db;
            padding: 48px 0 24px;
        }
        
        footer a {
            color: #d1d5db;
            text-decoration: none;
            transition: color 0.3s ease;
            font-size: 14px;
        }
        
        footer a:hover {
            color: white;
        }
        
        footer h4 {
            color: white;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 16px;
        }
        
        footer ul {
            list-style: none;
        }
        
        footer li {
            margin-bottom: 12px;
        }
        
        .footer-top {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 32px;
            margin-bottom: 32px;
            border-bottom: 1px solid #374151;
            padding-bottom: 32px;
        }
        
        .footer-bottom {
            text-align: center;
            font-size: 13px;
            color: #6b7280;
        }
        
        .footer-bottom a {
            color: #60a5fa;
        }
        
        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 36px;
            }
            
            .section-title {
                font-size: 28px;
            }
            
            .about-grid {
                grid-template-columns: 1fr;
            }
            
            .stats {
                grid-template-columns: 1fr;
            }
            
            .hero-buttons {
                flex-direction: column;
            }
            
            .hero-badges {
                flex-direction: column;
                gap: 12px;
            }
        }
    </style>
</head>
<body class="bg-white text-gray-900">
    
    <!-- ===== SECTION 1: NAVIGATION ===== -->
    <!-- Deskripsi: Navigation bar fixed di top, z-index tertinggi (z-50) -->
    <!-- Fitur: Logo, branding, menu links, auth buttons -->
    <nav class="fixed top-0 w-full bg-white shadow-md z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logo & Branding Section -->
                <div class="flex items-center">
                    <!-- SI Logo Icon -->
                    <div class="w-12 h-12 gradient-bg rounded-lg flex items-center justify-center flex-shrink-0">
                        <span class="text-white font-bold text-xl">SI</span>
                    </div>
                    <!-- Branding Text -->
                    <div class="ml-4">
                        <div class="text-lg font-bold text-gray-900 leading-none">
                            <span class="block" style="color: var(--primary-blue);">SiData</span>
                        </div>
                        <p class="text-xs font-semibold text-gray-600" style="letter-spacing: 0.5px; margin-top: 2px;">SMK WIKRAMA</p>
                    </div>
                </div>

                <!-- Navigation Links & Auth Buttons Section -->
                <div class="flex items-center">
                    <a href="#hero" class="text-gray-700 hover:text-blue-700 transition font-medium">Beranda</a>
                    <a href="#features" class="text-gray-700 hover:text-blue-700 transition font-medium">Fitur</a>
                    <a href="#about" class="text-gray-700 hover:text-blue-700 transition font-medium">Tentang</a>
                    <a href="#contact" class="text-gray-700 hover:text-blue-700 transition font-medium">Kontak</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn-primary" style="padding: 8px 20px; font-size: 14px;">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn-primary" style="padding: 8px 20px; font-size: 14px;">
                            Sign In
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- ===== SECTION 2: HERO SECTION ===== -->
    <!-- Deskripsi: Hero section dengan background gradient dan text besar -->
    <!-- Fitur: Decorations di belakang, text di depan, call-to-action button -->
    <!-- Z-index: decoration z-0, content z-10 -->
    <section id="hero" class="hero-section landing-section relative overflow-hidden">
        
        <!-- DECORATIONS (Z-0 / BELAKANG) -->
        <!-- Deskripsi: Background decorative circles, opacity rendah agar tidak mengganggu teks -->
        <div class="absolute inset-0 z-0 opacity-5">
            <!-- Circle kiri atas -->
            <div class="absolute -top-40 -left-40 w-80 h-80 bg-blue-400 rounded-full blur-3xl"></div>
            <!-- Circle kanan bawah -->
            <div class="absolute -bottom-40 -right-40 w-80 h-80 bg-blue-300 rounded-full blur-3xl"></div>
        </div>

        <!-- CONTENT (Z-10 / DEPAN) -->
        <!-- Deskripsi: Hero text, heading, subtitle, CTA button -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div>
                <!-- Main Heading -->
                <h1 class="hero-title">
                    Selamat Datang di <span class="gradient-text">SiData</span>
                </h1>

                <!-- Subtitle -->
                <p class="hero-subtitle">
                    Solusi terbaik untuk mengelola dan mengakses data di SMK Wikrama. Sistem informasi yang inovatif, efektif, dan mudah digunakan.
                </p>

                <!-- CTA Buttons -->
                <div class="hero-buttons">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn-primary">
                            Ke Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn-primary">
                            Masuk Sekarang
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn-secondary">
                                Daftar
                            </a>
                        @endif
                    @endauth
                </div>

                <!-- Trust Badges -->
                <div class="hero-badges">
                    <div class="badge">
                        <span class="badge-icon">✓</span>
                        <span>Gratis & Aman</span>
                    </div>
                    <div class="badge">
                        <span class="badge-icon">✓</span>
                        <span>Akses Mudah</span>
                    </div>
                    <div class="badge">
                        <span class="badge-icon">✓</span>
                        <span>Responsif</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== SECTION 3: FEATURES SECTION ===== -->
    <!-- Deskripsi: Menampilkan fitur-fitur utama dalam card -->
    <!-- Fitur: 3 feature cards dengan icon dan deskripsi -->
    <!-- Z-index: decoration z-0, cards z-10 -->
    <section id="features" class="relative overflow-hidden py-24 px-4 sm:px-6 lg:px-8 landing-section" style="background: linear-gradient(180deg, #ffffff 0%, #f0f9ff 50%, #e0f4ff 100%);">
        
        <!-- DECORATIONS (Z-0 / BELAKANG) -->
        <!-- Deskripsi: Background decorative elements -->
        <div class="absolute inset-0 z-0 opacity-20 pointer-events-none">
            <div style="position: absolute; top: 50px; left: -100px; width: 300px; height: 300px; background: radial-gradient(circle, rgba(30, 64, 175, 0.3) 0%, transparent 70%); border-radius: 50%;"></div>
            <div style="position: absolute; bottom: -50px; right: -80px; width: 350px; height: 350px; background: radial-gradient(circle, rgba(30, 144, 255, 0.2) 0%, transparent 70%); border-radius: 50%;"></div>
        </div>

        <!-- CONTENT (Z-10 / DEPAN) -->
        <!-- Deskripsi: Features heading dan 3 feature cards -->
        <div class="max-w-7xl mx-auto relative z-10">
            <!-- Section Header -->
            <h2 class="section-title">Kenapa Pilih SiData?</h2>
            <p class="section-subtitle">
                Kami berkomitmen untuk memberikan solusi yang inovatif dan efektif untuk kebutuhan pengelolaan data sekolah, menyediakan Anda dengan akses mudah ke berbagai informasi penting.
            </p>

            <!-- Feature Cards Grid -->
            <div class="features-grid">
                
                <!-- Card 1: Akses Mudah -->
                <div class="feature-card p-8 rounded-lg">
                    <div class="feature-icon">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M11 3a1 1 0 10-2 0v1a1 1 0 102 0V3zM15.657 5.757a1 1 0 00-1.414-1.414l-.707.707a1 1 0 001.414 1.414l.707-.707zM18 10a1 1 0 01-1 1h-1a1 1 0 110-2h1a1 1 0 011 1zM15.657 14.243a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414l.707.707zM11 17a1 1 0 102 0v-1a1 1 0 10-2 0v1zM5.757 15.657a1 1 0 00-1.414-1.414l-.707.707a1 1 0 001.414 1.414l.707-.707zM3 10a1 1 0 01-1-1V8a1 1 0 012 0v1a1 1 0 01-1 1zM5.757 5.757a1 1 0 00-1.414 1.414l.707.707a1 1 0 001.414-1.414l-.707-.707z"/>
                        </svg>
                    </div>
                    <h3>Akses Mudah</h3>
                    <p>Memberikan kesempatan untuk mendapatkan data dengan cepat dan tanpa hambatan</p>
                </div>

                <!-- Card 2: Kolaborasi -->
                <div class="feature-card p-8 rounded-lg">
                    <div class="feature-icon">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v4h8v-4zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"/>
                        </svg>
                    </div>
                    <h3>Kolaborasi</h3>
                    <p>Memberikan fasilitas kolaborasi yang lancar antara berbagai siswa, guru, dan administrasi</p>
                </div>

                <!-- Card 3: Efisien -->
                <div class="feature-card p-8 rounded-lg">
                    <div class="feature-icon">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <h3>Efisien</h3>
                    <p>Menawarkan solusi yang dapat menghemat waktu dan upaya dengan pengelolaan informasi yang praktis</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== SECTION 4: ABOUT SECTION ===== -->
    <!-- Deskripsi: Tentang SiData, visi & misi -->
    <!-- Fitur: Informasi perusahaan dengan statistics -->
    <!-- Z-index: decoration z-0, content z-10 -->
    <section id="about" class="about-section relative overflow-hidden py-24 px-4 sm:px-6 lg:px-8 landing-section" style="background: linear-gradient(180deg, #ffffff 0%, #f8fafc 50%, #f0f4f8 100%);">
        
        <!-- DECORATIONS (Z-0 / BELAKANG) -->
        <!-- Deskripsi: Decorative gradient blob, opacity rendah -->
        <div class="absolute inset-0 z-0 opacity-20 pointer-events-none">
            <div style="position: absolute; top: 100px; right: -100px; width: 400px; height: 400px; background: radial-gradient(circle, rgba(30, 144, 255, 0.2) 0%, transparent 70%); border-radius: 50%;"></div>
            <div style="position: absolute; bottom: 50px; left: -50px; width: 300px; height: 300px; background: radial-gradient(circle, rgba(30, 64, 175, 0.15) 0%, transparent 70%); border-radius: 50%;"></div>
        </div>

        <!-- CONTENT (Z-10 / DEPAN) -->
        <!-- Deskripsi: About text, visi misi, statistics -->
        <!-- Spotlight overlay (senter) - aria-hidden untuk dekorasi -->
        <div class="about-spotlight" aria-hidden="true"></div>

        <div class="max-w-7xl mx-auto relative z-10">
            <h2 class="section-title mb-16">Tentang Kami</h2>
            
            <div class="about-grid">
                <!-- Left: Text Content -->
                <div class="about-content">
                    <p>
                        Selamat datang di <strong>SIDATA</strong>, Sistem Informasi Data untuk SMK Wikrama Bogor. Website ini dirancang sebagai wadah komprehensif untuk mengelola data peserta didik, guru, dan staf di SMK Wikrama.
                    </p>
                    <p>
                        Dengan tujuan utama memfasilitasi kelola data yang optimal, SIDATA menyediakan solusi yang menjembatani kebutuhan seluruh komunitas pendidikan di SMK Wikrama Bogor.
                    </p>

                    <div class="stats">
                        <div class="stat-item">
                            <h3>100+</h3>
                            <p>Pengguna Aktif</p>
                        </div>
                        <div class="stat-item">
                            <h3>1K+</h3>
                            <p>Data Tersimpan</p>
                        </div>
                        <div class="stat-item">
                            <h3>99%</h3>
                            <p>Uptime</p>
                        </div>
                    </div>
                </div>

                <!-- Right: Icon/Illustration -->
                <div class="about-image">
                    <svg class="w-full h-auto" style="max-width: 300px;" viewBox="0 0 200 200" fill="none">
                        <rect x="20" y="20" width="160" height="160" rx="20" class="stroke-blue-700" stroke-width="2"/>
                        <circle cx="100" cy="60" r="20" class="fill-blue-700"/>
                        <path d="M 70 100 L 130 100 M 70 130 L 130 130" class="stroke-blue-700" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </div>
            </div>

            <!-- About Features Cards Grid (sesuai website asli) -->
            <div class="features-grid" style="margin-top: 60px;">
                <!-- Card 1: Pengisian Data -->
                <div class="feature-card p-8 rounded-lg">
                    <div class="feature-icon">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z"/>
                            <path fill-rule="evenodd" d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <h3>Pengisian Data</h3>
                    <p>Melalui SIDATA, proses pengisian data menjadi lebih efisien dan mudah</p>
                </div>

                <!-- Card 2: Kelola Data -->
                <div class="feature-card p-8 rounded-lg">
                    <div class="feature-icon">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 11-2 0V5H5v12h6a1 1 0 110 2H4a1 1 0 01-1-1V4z"/>
                            <path d="M14.707 7.293a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414l4-4a1 1 0 011.414 0z"/>
                        </svg>
                    </div>
                    <h3>Kelola Data</h3>
                    <p>Dengan tujuan utama memfasilitasi kelola data yang optimal</p>
                </div>

                <!-- Card 3: Solusi -->
                <div class="feature-card p-8 rounded-lg">
                    <div class="feature-icon">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M12.316 3.051a1 1 0 01.633 1.265l-4 12a1 1 0 11-1.898-.632l4-12a1 1 0 011.265-.633zM5.707 6.293a1 1 0 010 1.414L3.414 10l2.293 2.293a1 1 0 11-1.414 1.414l-3-3a1 1 0 010-1.414l3-3a1 1 0 011.414 0zm8.586 0a1 1 0 011.414 0l3 3a1 1 0 010 1.414l-3 3a1 1 0 11-1.414-1.414L16.586 10l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <h3>Solusi</h3>
                    <p>Menjadi solusi yang menjembatani kebutuhan seluruh komunitas pendidikan di SMK Wikrama Bogor</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== SECTION 5: CONTACT SECTION ===== -->
    <!-- Deskripsi: Hubungi kami section dengan contact info -->
    <!-- Fitur: Contact cards dan CTA button -->
    <!-- Z-index: decoration z-0, content z-10 -->
    <section id="contact" class="contact-section relative overflow-hidden py-24 px-4 sm:px-6 lg:px-8 landing-section" style="background: linear-gradient(135deg, #f5f7fa 0%, #eef2f7 50%, #ffffff 100%);">
        
        <!-- DECORATIONS (Z-0 / BELAKANG) -->
        <!-- Deskripsi: SVG wave pattern di background, opacity sangat rendah -->
        <div class="absolute inset-0 z-0 opacity-15 pointer-events-none">
            <div style="position: absolute; bottom: -100px; left: -50px; width: 400px; height: 400px; background: radial-gradient(circle, rgba(30, 144, 255, 0.25) 0%, transparent 70%); border-radius: 50%;"></div>
            <div style="position: absolute; top: 50px; right: -80px; width: 350px; height: 350px; background: radial-gradient(circle, rgba(59, 130, 246, 0.2) 0%, transparent 70%); border-radius: 50%;"></div>
        </div>

        <!-- CONTENT (Z-10 / DEPAN) -->
        <!-- Deskripsi: Contact heading, info cards, CTA -->
        <div class="max-w-7xl mx-auto relative z-10">
            <!-- Section Header -->
            <h2 class="section-title">Kontak</h2>
            <p class="section-subtitle">
                Hubungi kami untuk informasi lebih lanjut atau bantuan
            </p>

            <!-- Contact Cards Grid removed as requested -->

            <!-- CTA Section -->
            <div class="cta-section">
                <h3>Siap Memulai?</h3>
                <p>Bergabunglah dengan SiData untuk manajemen data yang lebih baik dan efisien</p>
                @guest
                    <a href="{{ route('register') }}" class="btn-primary">
                        Daftar Sekarang
                    </a>
                @else
                    <a href="{{ route('dashboard') }}" class="btn-primary">
                        Ke Dashboard
                    </a>
                @endguest
            </div>
        </div>
    </section>

    <!-- ===== SECTION 6: FOOTER ===== -->
    <!-- Deskripsi: Footer dengan copyright dan links -->
    <!-- Z-index: normal (tidak perlu z-index tinggi) -->
    <footer>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="footer-top">
                
                <!-- Column 1: Brand -->
                <div>
                    <h4>SiData</h4>
                    <p style="font-size: 13px; color: #9ca3af;">Sistem Informasi Data untuk SMK Wikrama Bogor</p>
                </div>

                <!-- Column 2: Product -->
                <div>
                    <h4>Produk</h4>
                    <ul>
                        <li><a href="#features">Fitur</a></li>
                        <li><a href="#">Dokumentasi</a></li>
                        <li><a href="#">Dukungan</a></li>
                    </ul>
                </div>

                <!-- Column 3: Company -->
                <div>
                    <h4>Perusahaan</h4>
                    <ul>
                        <li><a href="#about">Tentang</a></li>
                        <li><a href="#contact">Kontak</a></li>
                        <li><a href="#">Blog</a></li>
                    </ul>
                </div>

                <!-- Column 4: Legal -->
                <div>
                    <h4>Legal</h4>
                    <ul>
                        <li><a href="#">Kebijakan Privasi</a></li>
                        <li><a href="#">Syarat & Ketentuan</a></li>
                        <li><a href="#">Lisensi</a></li>
                    </ul>
                </div>
            </div>

            <!-- Footer Bottom -->
            <div class="footer-bottom">
                <p>&copy; <a href="#">GEN-19 PPLG</a>. All Rights Reserved</p>
            </div>
        </div>
    </footer>

</body>
</html>
