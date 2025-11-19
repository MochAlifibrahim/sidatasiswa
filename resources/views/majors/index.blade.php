@extends('layouts.app')

@section('content')
<div class="max-w-6xl">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">🎓 Daftar Jurusan</h1>
            <p class="text-gray-600 mt-1">Kelola semua jurusan di SMK Wikrama</p>
        </div>
        <a href="{{ route('majors.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg shadow-md transition">
            ➕ Tambah Jurusan
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded">
            <p class="font-semibold">{{ session('success') }}</p>
        </div>
    @endif

    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gradient-to-r from-blue-500 to-blue-700 text-white">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-semibold">ID</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold">Nama Jurusan</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold">Deskripsi</th>
                        <th class="px-6 py-4 text-center text-sm font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($majors as $major)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $major->id }}</td>
                            <td class="px-6 py-4 text-sm text-gray-700">{{ $major->name }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ Str::limit($major->description, 50) }}</td>
                            <td class="px-6 py-4 text-sm text-center">
                                <a href="{{ route('majors.edit', $major) }}" class="text-blue-600 hover:text-blue-800 font-medium mr-4">✏️ Edit</a>
                                <form method="POST" action="{{ route('majors.destroy', $major) }}" class="inline" onsubmit="return confirm('Hapus jurusan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 font-medium">🗑️ Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                                <p class="text-lg">📭 Belum ada data jurusan</p>
                                <a href="{{ route('majors.create') }}" class="text-blue-600 hover:underline mt-2 inline-block">Tambah yang pertama</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">
        {{ $majors->links() }}
    </div>
</div>
@endsection
