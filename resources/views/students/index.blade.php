@extends('layouts.app')

@section('content')
<div class="max-w-6xl">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">👥 Daftar Siswa</h1>
            <p class="text-gray-600 mt-1">Kelola semua data siswa di SMK Wikrama</p>
        </div>
        <div class="flex gap-3 items-center">
            <a href="{{ route('students.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg shadow-md transition">
                ➕ Tambah Siswa
            </a>
            <a href="{{ route('students.trash') }}" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-6 rounded-lg shadow-md transition">
                🗑️ Trash
            </a>
        </div>
    </div>

    {{-- flashes shown in layout --}}

    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <div class="p-4 border-b">
            <form method="GET" class="flex gap-3 items-center">
                <select name="major_id" class="border px-3 py-2 rounded">
                    <option value="">Semua Jurusan</option>
                    @foreach($majors as $major)
                        <option value="{{ $major->id }}" {{ request('major_id') == $major->id ? 'selected' : '' }}>{{ $major->name }}</option>
                    @endforeach
                </select>

                <select name="class_id" class="border px-3 py-2 rounded">
                    <option value="">Semua Kelas</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>{{ $class->name }} ({{ optional($class->major)->name }})</option>
                    @endforeach
                </select>

                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Filter</button>
                <a href="{{ route('students.index') }}" class="text-sm text-gray-600 underline ml-2">Reset</a>
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gradient-to-r from-yellow-500 to-orange-600 text-white">
                    <tr>
                        <th class="px-4 py-4 text-left text-sm font-semibold">Foto</th>
                        <th class="px-4 py-4 text-left text-sm font-semibold">NIS</th>
                        <th class="px-4 py-4 text-left text-sm font-semibold">NISN</th>
                        <th class="px-4 py-4 text-left text-sm font-semibold">Nama</th>
                        <th class="px-4 py-4 text-left text-sm font-semibold">Kelas</th>
                        <th class="px-4 py-4 text-left text-sm font-semibold">Jurusan</th>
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
                            <td class="px-4 py-4 text-sm text-gray-700">{{ $student->nisn }}</td>
                            <td class="px-4 py-4 text-sm text-gray-700">{{ $student->name }}</td>
                            <td class="px-4 py-4 text-sm text-gray-700">{{ optional($student->class)->name }}</td>
                            <td class="px-4 py-4 text-sm text-gray-600">{{ optional(optional($student->class)->major)->name }}</td>
                            <td class="px-4 py-4 text-sm text-center">
                                <a href="{{ route('students.edit', $student) }}" class="text-blue-600 hover:text-blue-800 font-medium mr-3">✏️ Edit</a>
                                <form action="{{ route('students.destroy', $student) }}" method="POST" class="inline" onsubmit="return confirm('Hapus siswa ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 font-medium">🗑️ Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-gray-500">
                                <p class="text-lg">📭 Belum ada data siswa</p>
                                <a href="{{ route('students.create') }}" class="text-blue-600 hover:underline mt-2 inline-block">Tambah yang pertama</a>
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
