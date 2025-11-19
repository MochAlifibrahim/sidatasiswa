<x-app-layout>
    <div class="max-w-7xl mx-auto">
        <!-- Welcome Section -->
        <div class="bg-gradient-to-r from-blue-500 to-blue-700 text-white rounded-lg p-8 mb-8 shadow-lg">
            <h1 class="text-4xl font-bold mb-2">Selamat Datang, {{ Auth::user()->name }}! 👋</h1>
            <p class="text-blue-100">Sistem Informasi Data Siswa - SMK Wikrama Bogor</p>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Majors Card -->
            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-indigo-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Jurusan</p>
                        <p class="text-3xl font-bold text-gray-800 mt-2">{{ $majorsCount ?? 0 }}</p>
                    </div>
                    <div class="text-4xl">🎓</div>
                </div>
                <a href="{{ route('majors.index') }}" class="text-indigo-600 text-sm mt-4 inline-block hover:underline">Kelola Jurusan →</a>
            </div>

            <!-- Classes Card -->
            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Kelas</p>
                        <p class="text-3xl font-bold text-gray-800 mt-2">{{ $classesCount ?? 0 }}</p>
                    </div>
                    <div class="text-4xl">📚</div>
                </div>
                <p class="text-gray-400 text-sm mt-4">Kelas Aktif</p>
            </div>

            <!-- Students Card -->
            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-yellow-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Siswa</p>
                        <p class="text-3xl font-bold text-gray-800 mt-2">{{ $studentsCount ?? 0 }}</p>
                    </div>
                    <div class="text-4xl">👥</div>
                </div>
                <a href="{{ route('students.index') }}" class="text-yellow-600 text-sm mt-4 inline-block hover:underline">Kelola Siswa →</a>
            </div>

            <!-- Teachers Card -->
            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-red-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Guru</p>
                        <p class="text-3xl font-bold text-gray-800 mt-2">{{ $teachersCount ?? 0 }}</p>
                    </div>
                    <div class="text-4xl">👨‍🏫</div>
                </div>
                <p class="text-gray-400 text-sm mt-4">Pendidik Aktif</p>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-lg shadow-md p-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Akses Cepat</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <a href="{{ route('majors.create') }}" class="bg-indigo-50 hover:bg-indigo-100 border border-indigo-200 rounded-lg p-4 transition">
                    <p class="font-semibold text-indigo-700">➕ Tambah Jurusan</p>
                </a>
                <a href="{{ route('students.create') }}" class="bg-yellow-50 hover:bg-yellow-100 border border-yellow-200 rounded-lg p-4 transition">
                    <p class="font-semibold text-yellow-700">➕ Tambah Siswa</p>
                </a>
                <a href="{{ route('students.trash') }}" class="bg-gray-50 hover:bg-gray-100 border border-gray-200 rounded-lg p-4 transition">
                    <p class="font-semibold text-gray-700">🗑️ Lihat Trash</p>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
