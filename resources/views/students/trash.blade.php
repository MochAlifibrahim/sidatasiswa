@extends('layouts.app')

@section('content')
<div class="max-w-6xl">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">🗑️ Trash Siswa</h1>
            <p class="text-gray-600 mt-1">Data siswa yang telah dihapus</p>
        </div>
        <a href="{{ route('students.index') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg shadow-md transition">
            ← Kembali ke Daftar
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gradient-to-r from-red-500 to-orange-600 text-white">
                    <tr>
                        <th class="px-4 py-4 text-left text-sm font-semibold">Foto</th>
                        <th class="px-4 py-4 text-left text-sm font-semibold">NIS</th>
                        <th class="px-4 py-4 text-left text-sm font-semibold">Nama</th>
                        <th class="px-4 py-4 text-left text-sm font-semibold">Dihapus Pada</th>
                        <th class="px-4 py-4 text-center text-sm font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($students as $student)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-4">
                                @if($student->photo)
                                    <img src="{{ asset('storage/'.$student->photo) }}" alt="photo" class="w-12 h-12 rounded-full object-cover">
                                @else
                                    <div class="w-12 h-12 rounded-full bg-gray-300 flex items-center justify-center text-gray-500">-</div>
                                @endif
                            </td>
                            <td class="px-4 py-4 text-sm font-medium text-gray-900">{{ $student->nis }}</td>
                            <td class="px-4 py-4 text-sm text-gray-700">{{ $student->name }}</td>
                            <td class="px-4 py-4 text-sm text-gray-600">{{ $student->deleted_at->format('d M Y H:i') }}</td>
                            <td class="px-4 py-4 text-sm text-center">
                                <form action="{{ route('students.restore', $student->id) }}" method="POST" class="inline" onsubmit="return confirm('Restore siswa ini?')">
                                    @csrf
                                    <button class="text-green-600 hover:text-green-800 font-medium mr-3">♻️ Restore</button>
                                </form>
                                <form action="{{ route('students.forceDelete', $student->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus permanen? Aksi ini tidak dapat dibatalkan!')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-600 hover:text-red-800 font-medium">🗑️ Hapus Permanen</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-gray-500">
                                <p class="text-lg">✅ Tidak ada data di trash</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">
        {{ $students->links() }}
    </div>
</div>
@endsection
