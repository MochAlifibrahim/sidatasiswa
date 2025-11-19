<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'SiData') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    </head>
    <body class="font-sans antialiased bg-gray-50">
        <div class="min-h-screen">
            <!-- Header -->
            <header class="bg-gradient-to-r from-blue-600 to-blue-800 text-white shadow-lg">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex justify-between items-center">
                    <div class="flex items-center">
                        <a href="{{ route('dashboard') }}" class="text-2xl font-bold">SiData</a>
                        <span class="ml-2 text-blue-100">SMK Wikrama</span>
                    </div>
                    @auth
                        <div class="flex items-center space-x-4">
                            <span>{{ Auth::user()->name }}</span>
                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="bg-red-500 hover:bg-red-600 px-3 py-2 rounded text-sm">Logout</button>
                            </form>
                        </div>
                    @endauth
                </div>
            </header>

            <div class="flex">
                <!-- Sidebar -->
                @auth
                <aside class="w-64 bg-white shadow-lg min-h-screen">
                    <nav class="p-6 space-y-2">
                        <a href="{{ route('dashboard') }}" class="block px-4 py-3 rounded {{ request()->routeIs('dashboard') ? 'bg-blue-100 text-blue-700 font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">📊 Dashboard</a>
                        <a href="{{ route('majors.index') }}" class="block px-4 py-3 rounded {{ request()->routeIs('majors.*') ? 'bg-blue-100 text-blue-700 font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">🎓 Jurusan</a>
                        <a href="{{ route('students.index') }}" class="block px-4 py-3 rounded {{ request()->routeIs('students.*') ? 'bg-blue-100 text-blue-700 font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">👥 Siswa</a>
                        <a href="{{ route('classes.index') }}" class="block px-4 py-3 rounded {{ request()->routeIs('classes.*') ? 'bg-blue-100 text-blue-700 font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">📚 Kelas</a>
                        <a href="{{ route('teachers.index') }}" class="block px-4 py-3 rounded {{ request()->routeIs('teachers.*') ? 'bg-blue-100 text-blue-700 font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">👨‍🏫 Guru</a>
                    </nav>
                </aside>
                @endauth

                <!-- Main Content -->
                <main class="flex-1 p-6">
                    <x-flash />

                    @isset($slot)
                        {{ $slot }}
                    @else
                        @yield('content')
                    @endisset
                </main>
            </div>
        </div>
    </body>
</html>
