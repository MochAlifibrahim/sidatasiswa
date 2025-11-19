<x-app-layout>
    <div class="max-w-3xl mx-auto">
        <h1 class="text-2xl font-bold mb-4">Edit Kelas</h1>

        <form action="{{ route('classes.update', $class) }}" method="POST" class="bg-white p-6 rounded shadow">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Nama Kelas</label>
                <input type="text" name="name" value="{{ old('name', $class->name) }}" class="mt-1 block w-full border-gray-300 rounded" required>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Jurusan</label>
                <select name="major_id" class="mt-1 block w-full border-gray-300 rounded">
                    <option value="">-- Pilih Jurusan (opsional) --</option>
                    @foreach($majors as $major)
                        <option value="{{ $major->id }}" {{ old('major_id', $class->major_id) == $major->id ? 'selected' : '' }}>{{ $major->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Tahun Ajar</label>
                <input type="text" name="academic_year" value="{{ old('academic_year', $class->academic_year) }}" class="mt-1 block w-full border-gray-300 rounded">
            </div>

            <div class="flex items-center justify-end">
                <a href="{{ route('classes.index') }}" class="mr-4">Batal</a>
                <button class="bg-green-600 text-white px-4 py-2 rounded">Simpan</button>
            </div>
        </form>
    </div>
</x-app-layout>
