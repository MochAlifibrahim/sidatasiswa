<!-- LANDING PAGE - VERSI PERBAIKAN OVERLAP -->
<!-- Ganti isi resources/views/landing.blade.php dengan struktur di bawah -->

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
        html {
            scroll-behavior: smooth;
        }
        .gradient-text {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .gradient-bg {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        }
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
    <!-- Navigation -->
    <nav class="fixed top-0 w-full bg-white shadow-md z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-2">
                    <div class="w-10 h-10 gradient-bg rounded-lg flex items-center justify-center">
                        <span class="text-white font-bold text-lg">SD</span>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold gradient-text">SiData</h1>
                        <p class="text-xs text-gray-600">SMK Wikrama</p>
                    </div>
                </div>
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

    <!-- Hero Section - PERBAIKAN: Z-index dan positioning benar -->
    <section id="hero" class="pt-32 pb-20 px-4 sm:px-6 lg:px-8 bg-gradient-to-br from-blue-50 to-indigo-50 mt-16 relative overflow-hidden min-h-screen flex items-center">
        
        <!-- DECORATIONS - z-index: 1, opacity rendah, pointer-events: none -->
        <div class="absolute inset-0 z-0 overflow-hidden">
            <div class="absolute top-0 right-0 w-96 h-96 rounded-full bg-blue-400 opacity-5 -top-20 -right-20"></div>
            <div class="absolute bottom-0 left-0 w-72 h-72 rounded-full bg-blue-300 opacity-5 -bottom-10 -left-10"></div>
        </div>

        <!-- CONTENT - z-index: 10, relative positioning -->
        <div class="max-w-7xl mx-auto text-center relative z-10 w-full">
            <h2 class="text-5xl sm:text-6xl font-bold mb-6 text-gray-900">
                Selamat Datang di <span class="gradient-text">SiData</span>
            </h2>
            <p class="text-xl text-gray-600 mb-8 max-w-2xl mx-auto">
                Solusi terbaik untuk mengelola dan mengakses data di SMK Wikrama. Sistem informasi yang inovatif, efektif, dan mudah digunakan.
            </p>
            <div class="flex justify-center gap-4 flex-wrap">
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
        </div>
    </section>

    <!-- Why Choose SiData - PERBAIKAN: Content di depan, decorations di belakang -->
    <section id="features" class="py-20 px-4 sm:px-6 lg:px-8 relative overflow-hidden">
        
        <!-- DECORATIONS - z-index: 0 -->
        <div class="absolute inset-0 z-0 pointer-events-none">
            <div class="absolute top-10 right-10 w-40 h-40 rounded-full bg-blue-400 opacity-5"></div>
        </div>

        <!-- CONTENT - z-index: 10 -->
        <div class="max-w-7xl mx-auto relative z-10">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold mb-4 text-gray-900">Kenapa Pilih SiData?</h2>
                <p class="text-xl text-gray-600">
                    Kami berkomitmen untuk memberikan solusi yang inovatif dan efektif untuk kebutuhan pengelolaan data sekolah
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Card 1: Akses Mudah -->
                <div class="feature-card p-8 rounded-xl bg-white">
                    <div class="w-16 h-16 gradient-bg rounded-lg flex items-center justify-center mb-4 mx-auto">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold mb-3 text-center">Akses Mudah</h3>
                    <p class="text-gray-600 text-center">
                        Memberikan kesempatan untuk mendapatkan data dengan cepat dan tanpa hambatan. Interface yang user-friendly membuat navigasi menjadi lebih mudah.
                    </p>
                </div>

                <!-- Card 2: Kolaborasi -->
                <div class="feature-card p-8 rounded-xl bg-white">
                    <div class="w-16 h-16 gradient-bg rounded-lg flex items-center justify-center mb-4 mx-auto">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 19H9a6 6 0 016-6h.01"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold mb-3 text-center">Kolaborasi</h3>
                    <p class="text-gray-600 text-center">
                        Memberikan fasilitas kolaborasi yang lancar antara berbagai siswa, guru, dan administrasi. Komunikasi data yang efisien meningkatkan produktivitas.
                    </p>
                </div>

                <!-- Card 3: Efisien -->
                <div class="feature-card p-8 rounded-xl bg-white">
                    <div class="w-16 h-16 gradient-bg rounded-lg flex items-center justify-center mb-4 mx-auto">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold mb-3 text-center">Efisien</h3>
                    <p class="text-gray-600 text-center">
                        Menawarkan solusi yang dapat menghemat waktu dan upaya dengan pengelolaan informasi yang praktis. Otomasi proses bisnis meningkatkan efisiensi.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section - Lanjutkan pattern yang sama -->
    <section id="about" class="py-20 px-4 sm:px-6 lg:px-8 bg-gray-50 relative overflow-hidden">
        <div class="max-w-7xl mx-auto relative z-10">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold mb-4 text-gray-900">Tentang Kami</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Selamat datang di SIDATA, Sistem Informasi Data untuk SMK Wikrama Bogor. Website ini dirancang sebagai wadah komprehensif untuk mengelola data peserta didik, guru, dan staf.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white p-8 rounded-lg shadow-md hover:shadow-lg transition">
                    <div class="flex items-center justify-center w-12 h-12 gradient-bg rounded-lg mb-4">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Pengisian Data</h3>
                    <p class="text-gray-600">Melalui SIDATA, proses pengisian data menjadi lebih efisien dan mudah dengan form yang terstruktur dengan baik.</p>
                </div>

                <div class="bg-white p-8 rounded-lg shadow-md hover:shadow-lg transition">
                    <div class="flex items-center justify-center w-12 h-12 gradient-bg rounded-lg mb-4">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Kelola Data</h3>
                    <p class="text-gray-600">Dengan tujuan utama memfasilitasi kelola data yang optimal untuk semua entitas sekolah.</p>
                </div>

                <div class="bg-white p-8 rounded-lg shadow-md hover:shadow-lg transition">
                    <div class="flex items-center justify-center w-12 h-12 gradient-bg rounded-lg mb-4">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Solusi Terpadu</h3>
                    <p class="text-gray-600">Menjadi solusi yang menjembatani kebutuhan seluruh komunitas pendidikan di SMK Wikrama Bogor.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-20 px-4 sm:px-6 lg:px-8 relative overflow-hidden">
        <div class="absolute inset-0 z-0 pointer-events-none">
            <div class="absolute bottom-0 right-0 w-40 h-40 rounded-full bg-blue-300 opacity-5"></div>
        </div>

        <div class="max-w-7xl mx-auto relative z-10">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold mb-4 text-gray-900">Kontak Kami</h2>
                <p class="text-xl text-gray-600">Hubungi kami untuk informasi lebih lanjut</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="flex items-center justify-center w-16 h-16 gradient-bg rounded-full mx-auto mb-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Email</h3>
                    <p class="text-gray-600"><a href="mailto:prohumasi@smkwikrama.sch.id" class="hover:text-blue-600">prohumasi@smkwikrama.sch.id</a></p>
                </div>

                <div class="text-center">
                    <div class="flex items-center justify-center w-16 h-16 gradient-bg rounded-full mx-auto mb-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Lokasi</h3>
                    <p class="text-gray-600">Jl. Raya Wangun Kelurahan Sindangsari 16720</p>
                </div>

                <div class="text-center">
                    <div class="flex items-center justify-center w-16 h-16 gradient-bg rounded-full mx-auto mb-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 00.948.684l1.498 7.491a1 1 0 00.502.756l2.048 1.029a11.042 11.042 0 005.516 5.516l1.029 2.048a1 1 0 00.756.502l7.491 1.498a1 1 0 00.684.948V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-2">No. Telp</h3>
                    <p class="text-gray-600"><a href="tel:082221718035" class="hover:text-blue-600">082221718035</a></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-8 px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="max-w-7xl mx-auto">
            <div class="text-center">
                <p class="mb-2">© 2025 SiData SMK Wikrama. All Rights Reserved</p>
                <p class="text-sm text-gray-400">Dikembangkan oleh <a href="#" class="hover:text-blue-400">GEN-19 PPLG</a></p>
            </div>
        </div>
    </footer>
</body>
</html>
