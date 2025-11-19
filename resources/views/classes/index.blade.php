<x-app-layout>
    <div class="max-w-7xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold">Daftar Kelas</h1>
            <a href="{{ route('classes.create') }}" class="bg-green-600 text-white px-4 py-2 rounded">Tambah Kelas</a>
        </div>

        @if(session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
        @endif

        <div class="bg-white rounded shadow overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jurusan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tahun Ajar</th>
                        <th class="px-6 py-3"></th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($classes as $class)
                    <tr>
                        <td class="px-6 py-4">{{ $class->name }}</td>
                        <td class="px-6 py-4">{{ $class->major->name ?? '-' }}</td>
                        <td class="px-6 py-4">{{ $class->academic_year }}</td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('classes.edit', $class) }}" class="text-blue-600 mr-3">Edit</a>
                            <form action="{{ route('classes.destroy', $class) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-600" onclick="return confirm('Hapus kelas?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-4">Belum ada data kelas.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $classes->links() }}</div>
    </div>
</x-app-layout>
