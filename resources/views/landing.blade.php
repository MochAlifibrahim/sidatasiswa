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
        @vite(['resources/css/app.css', 'resources/css/decorations-fix.css', 'resources/js/app.js'])
    @else
        <link href="https://cdn.tailwindcss.com" rel="stylesheet">
        <link rel="stylesheet" href="{{ asset('css/decorations-fix.css') }}">
    @endif
    <style>
        /* ===== CUSTOM STYLES ===== */
        html {
            scroll-behavior: smooth;
        }
        
        /* Gradient text untuk heading */
        .gradient-text {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        /* Gradient background untuk accent */
        .gradient-bg {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        }
        
        /* Feature card dengan hover effect */
        .feature-card {
            transition: all 0.3s ease;
            border: 2px solid #e5e7eb;
        }
        .feature-card:hover {
            border-color: #2563eb;
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(37, 99, 235, 0.1);
        }
    </style>
</head>
<body class="bg-white text-gray-900">
    
    <!-- ===== SECTION 1: NAVIGATION ===== -->
    <!-- Deskripsi: Navigation bar fixed di top, z-index tertinggi (z-50) -->
    <!-- Fitur: Logo, branding, menu links, auth buttons -->
    <nav class="fixed top-0 w-full bg-white shadow-md z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo & Branding -->
                <div class="flex items-center space-x-2">
                    <div class="w-10 h-10 gradient-bg rounded-lg flex items-center justify-center">
                        <span class="text-white font-bold text-lg">SD</span>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold gradient-text">SiData</h1>
                        <p class="text-xs text-gray-600">SMK Wikrama</p>
                    </div>
                </div>

                <!-- Navigation Links & Auth Buttons -->
                <div class="flex items-center space-x-4">
                    <a href="#hero" class="text-gray-700 hover:text-blue-600 transition">Beranda</a>
                    <a href="#features" class="text-gray-700 hover:text-blue-600 transition">Fitur</a>
                    <a href="#about" class="text-gray-700 hover:text-blue-600 transition">Tentang</a>
                    <a href="#contact" class="text-gray-700 hover:text-blue-600 transition">Kontak</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="gradient-bg text-white px-6 py-2 rounded-lg hover:shadow-lg transition">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="gradient-bg text-white px-6 py-2 rounded-lg hover:shadow-lg transition">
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
    <section id="hero" class="relative overflow-hidden pt-32 pb-20 bg-gradient-to-br from-blue-50 to-indigo-100 mt-16">
        
        <!-- DECORATIONS (Z-0 / BELAKANG) -->
        <!-- Deskripsi: Background decorative circles, opacity rendah agar tidak mengganggu teks -->
        <div class="absolute inset-0 z-0 opacity-5">
            <!-- Circle kiri atas -->
            <div class="absolute -top-40 -left-40 w-80 h-80 bg-blue-400 rounded-full blur-3xl"></div>
            <!-- Circle kanan bawah -->
            <div class="absolute -bottom-40 -right-40 w-80 h-80 bg-indigo-400 rounded-full blur-3xl"></div>
            <!-- Circle tengah -->
            <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-purple-400 rounded-full blur-3xl"></div>
        </div>

        <!-- CONTENT (Z-10 / DEPAN) -->
        <!-- Deskripsi: Hero text, heading, subtitle, CTA button -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center">
                <!-- Main Heading -->
                <h2 class="text-5xl sm:text-6xl font-bold mb-6 text-gray-900">
                    Selamat Datang di <span class="gradient-text">SiData</span>
                </h2>

                <!-- Subtitle -->
                <p class="text-xl text-gray-600 mb-8 max-w-2xl mx-auto">
                    Solusi terbaik untuk mengelola dan mengakses data di SMK Wikrama. Sistem informasi yang inovatif, efektif, dan mudah digunakan.
                </p>

                <!-- CTA Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 justify-center mb-8">
                    @auth
                        <a href="{{ route('dashboard') }}" class="gradient-bg text-white px-8 py-3 rounded-lg font-semibold hover:shadow-lg transition">
                            Ke Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="gradient-bg text-white px-8 py-3 rounded-lg font-semibold hover:shadow-lg transition">
                            Masuk Sekarang
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="border-2 border-blue-600 text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-blue-50 transition">
                                Daftar
                            </a>
                        @endif
                    @endauth
                </div>

                <!-- Trust Badges -->
                <div class="flex flex-col sm:flex-row justify-center gap-8">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        <span class="text-gray-700">Gratis & Aman</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        <span class="text-gray-700">Akses Mudah</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        <span class="text-gray-700">Responsif</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== SECTION 3: FEATURES SECTION ===== -->
    <!-- Deskripsi: Menampilkan fitur-fitur utama dalam card -->
    <!-- Fitur: 3 feature cards dengan icon dan deskripsi -->
    <!-- Z-index: decoration z-0, cards z-10 -->
    <section id="features" class="relative overflow-hidden py-20 px-4 sm:px-6 lg:px-8 bg-white">
        
        <!-- DECORATIONS (Z-0 / BELAKANG) -->
        <!-- Deskripsi: Background waves pattern, opacity sangat rendah agar tidak menutupi text -->
        <div class="absolute inset-0 z-0 opacity-5">
            <svg class="absolute inset-0 w-full h-full" preserveAspectRatio="none" viewBox="0 0 1200 120">
                <path d="M0,50 Q300,100 600,50 T1200,50 L1200,120 L0,120 Z" fill="currentColor" class="text-blue-400"/>
            </svg>
        </div>

        <!-- CONTENT (Z-10 / DEPAN) -->
        <!-- Deskripsi: Features heading dan 3 feature cards -->
        <div class="max-w-7xl mx-auto relative z-10">
            <!-- Section Header -->
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold mb-4 text-gray-900">Kenapa Pilih SiData?</h2>
                <p class="text-xl text-gray-600">
                    Kami berkomitmen untuk memberikan solusi yang inovatif dan efektif untuk kebutuhan pengelolaan data sekolah
                </p>
            </div>

            <!-- Feature Cards Grid -->
            <div class="grid md:grid-cols-3 gap-8">
                
                <!-- Card 1: Manajemen Siswa -->
                <div class="feature-card p-8 rounded-xl bg-gradient-to-br from-blue-50 to-blue-100">
                    <div class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-2a6 6 0 0112 0v2zm0 0h6v-2a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-2 text-gray-900">Manajemen Siswa</h3>
                    <p class="text-gray-700">Kelola data siswa dengan mudah, lengkap dengan filter berdasarkan jurusan dan kelas</p>
                </div>

                <!-- Card 2: Manajemen Guru -->
                <div class="feature-card p-8 rounded-xl bg-gradient-to-br from-indigo-50 to-indigo-100">
                    <div class="w-12 h-12 bg-indigo-600 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-2 text-gray-900">Manajemen Guru</h3>
                    <p class="text-gray-700">Kelola data guru dengan informasi lengkap seperti NIP, mata pelajaran, dan kontak</p>
                </div>

                <!-- Card 3: Manajemen Kelas & Jurusan -->
                <div class="feature-card p-8 rounded-xl bg-gradient-to-br from-purple-50 to-purple-100">
                    <div class="w-12 h-12 bg-purple-600 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-2 text-gray-900">Kelas & Jurusan</h3>
                    <p class="text-gray-700">Organisir struktur sekolah dengan mengelola jurusan dan kelas secara efisien</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== SECTION 4: ABOUT SECTION ===== -->
    <!-- Deskripsi: Tentang SiData, visi & misi -->
    <!-- Fitur: Informasi perusahaan dengan statistics -->
    <!-- Z-index: decoration z-0, content z-10 -->
    <section id="about" class="relative overflow-hidden py-20 px-4 sm:px-6 lg:px-8 bg-gradient-to-r from-gray-50 to-gray-100">
        
        <!-- DECORATIONS (Z-0 / BELAKANG) -->
        <!-- Deskripsi: Decorative gradient blob, opacity rendah -->
        <div class="absolute inset-0 z-0 opacity-5">
            <div class="absolute top-0 left-0 w-96 h-96 bg-blue-300 rounded-full blur-3xl mix-blend-multiply"></div>
            <div class="absolute bottom-0 right-0 w-96 h-96 bg-pink-300 rounded-full blur-3xl mix-blend-multiply"></div>
        </div>

        <!-- CONTENT (Z-10 / DEPAN) -->
        <!-- Deskripsi: About text, visi misi, statistics -->
        <div class="max-w-7xl mx-auto relative z-10">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <!-- Left: Text Content -->
                <div>
                    <h2 class="text-4xl font-bold mb-6 text-gray-900">Tentang SiData</h2>
                    <p class="text-gray-700 mb-4 text-lg">
                        SiData adalah platform manajemen data terintegrasi untuk SMK Wikrama yang membantu mengelola informasi siswa, guru, kelas, dan jurusan dengan lebih efisien.
                    </p>
                    <p class="text-gray-700 mb-6 text-lg">
                        Dengan interface yang user-friendly dan fitur-fitur lengkap, SiData memudahkan administrator untuk mengorganisir dan mengakses data sekolah kapan saja.
                    </p>
                    <div class="flex gap-8">
                        <div>
                            <h3 class="text-2xl font-bold gradient-text">100+</h3>
                            <p class="text-gray-600">Pengguna Aktif</p>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold gradient-text">1K+</h3>
                            <p class="text-gray-600">Data Tersimpan</p>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold gradient-text">99%</h3>
                            <p class="text-gray-600">Uptime</p>
                        </div>
                    </div>
                </div>

                <!-- Right: Icon/Illustration -->
                <div class="bg-white rounded-2xl p-12 shadow-lg">
                    <svg class="w-full h-auto" viewBox="0 0 200 200" fill="none">
                        <rect x="20" y="20" width="160" height="160" rx="20" class="stroke-blue-600" stroke-width="2"/>
                        <circle cx="100" cy="60" r="20" class="fill-blue-600"/>
                        <path d="M 70 100 L 130 100 M 70 130 L 130 130" class="stroke-blue-600" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== SECTION 5: CONTACT SECTION ===== -->
    <!-- Deskripsi: Hubungi kami section dengan contact info -->
    <!-- Fitur: Contact cards dan CTA button -->
    <!-- Z-index: decoration z-0, content z-10 -->
    <section id="contact" class="relative overflow-hidden py-20 px-4 sm:px-6 lg:px-8 bg-white">
        
        <!-- DECORATIONS (Z-0 / BELAKANG) -->
        <!-- Deskripsi: SVG wave pattern di background, opacity sangat rendah -->
        <div class="absolute inset-0 z-0 opacity-5">
            <svg class="absolute inset-0 w-full h-full" preserveAspectRatio="none" viewBox="0 0 1200 120">
                <path d="M0,30 Q300,0 600,30 T1200,30 L1200,120 L0,120 Z" fill="currentColor" class="text-indigo-400"/>
            </svg>
        </div>

        <!-- CONTENT (Z-10 / DEPAN) -->
        <!-- Deskripsi: Contact heading, info cards, CTA -->
        <div class="max-w-7xl mx-auto relative z-10">
            <!-- Section Header -->
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold mb-4 text-gray-900">Hubungi Kami</h2>
                <p class="text-xl text-gray-600">Punya pertanyaan? Kami siap membantu Anda</p>
            </div>

            <!-- Contact Cards Grid -->
            <div class="grid md:grid-cols-3 gap-8 mb-12">
                
                <!-- Card 1: Email -->
                <div class="bg-blue-50 p-8 rounded-xl text-center">
                    <div class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold mb-2 text-gray-900">Email</h3>
                    <p class="text-gray-700">info@smkwikrama.sch.id</p>
                </div>

                <!-- Card 2: Phone -->
                <div class="bg-indigo-50 p-8 rounded-xl text-center">
                    <div class="w-12 h-12 bg-indigo-600 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 00.948.684l1.498 7.492a1 1 0 00.502.756l4.618 2.311a1 1 0 001.497-1.035l-1.293-7.758A1 1 0 0015.28 2H12a2 2 0 00-2 2v10a2 2 0 002 2h3m-6 0a2 2 0 012-2h.01a2 2 0 012 2m-6 0a2 2 0 01-2-2m0 0V5a2 2 0 012-2h.01a2 2 0 012 2m0 0a2 2 0 012 2v10a2 2 0 002 2"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold mb-2 text-gray-900">Telepon</h3>
                    <p class="text-gray-700">(021) 123-4567</p>
                </div>

                <!-- Card 3: Address -->
                <div class="bg-purple-50 p-8 rounded-xl text-center">
                    <div class="w-12 h-12 bg-purple-600 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold mb-2 text-gray-900">Lokasi</h3>
                    <p class="text-gray-700">Jakarta, Indonesia</p>
                </div>
            </div>

            <!-- CTA Section -->
            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 rounded-2xl p-12 text-center text-white">
                <h3 class="text-2xl font-bold mb-4">Siap Memulai?</h3>
                <p class="text-xl mb-6 opacity-90">Bergabunglah dengan SiData untuk manajemen data yang lebih baik</p>
                @guest
                    <a href="{{ route('register') }}" class="inline-block bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition">
                        Daftar Sekarang
                    </a>
                @else
                    <a href="{{ route('dashboard') }}" class="inline-block bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition">
                        Ke Dashboard
                    </a>
                @endguest
            </div>
        </div>
    </section>

    <!-- ===== SECTION 6: FOOTER ===== -->
    <!-- Deskripsi: Footer dengan copyright dan links -->
    <!-- Z-index: normal (tidak perlu z-index tinggi) -->
    <footer class="bg-gray-900 text-gray-300 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-4 gap-8 mb-8">
                
                <!-- Column 1: Brand -->
                <div>
                    <h4 class="font-bold text-white mb-4">SiData</h4>
                    <p class="text-sm">Sistem Informasi Data untuk SMK Wikrama</p>
                </div>

                <!-- Column 2: Product -->
                <div>
                    <h4 class="font-bold text-white mb-4">Produk</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#features" class="hover:text-white transition">Fitur</a></li>
                        <li><a href="#" class="hover:text-white transition">Pricing</a></li>
                        <li><a href="#" class="hover:text-white transition">Dokumentasi</a></li>
                    </ul>
                </div>

                <!-- Column 3: Company -->
                <div>
                    <h4 class="font-bold text-white mb-4">Perusahaan</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#about" class="hover:text-white transition">Tentang</a></li>
                        <li><a href="#contact" class="hover:text-white transition">Kontak</a></li>
                        <li><a href="#" class="hover:text-white transition">Blog</a></li>
                    </ul>
                </div>

                <!-- Column 4: Legal -->
                <div>
                    <h4 class="font-bold text-white mb-4">Legal</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="hover:text-white transition">Privacy</a></li>
                        <li><a href="#" class="hover:text-white transition">Terms</a></li>
                        <li><a href="#" class="hover:text-white transition">License</a></li>
                    </ul>
                </div>
            </div>

            <!-- Footer Bottom -->
            <div class="border-t border-gray-700 pt-8 mt-8 text-center text-sm">
                <p>&copy; 2025 SiData. Semua hak dilindungi. | Dibuat dengan ❤️ untuk SMK Wikrama</p>
            </div>
        </div>
    </footer>

</body>
</html>
