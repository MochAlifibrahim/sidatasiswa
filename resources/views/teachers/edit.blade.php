<x-app-layout>
    <div class="max-w-3xl mx-auto">
        <h1 class="text-2xl font-bold mb-4">Edit Guru</h1>

        <form action="{{ route('teachers.update', $teacher) }}" method="POST" class="bg-white p-6 rounded shadow">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Nama</label>
                <input type="text" name="name" value="{{ old('name', $teacher->name) }}" class="mt-1 block w-full border-gray-300 rounded" required>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">NIP</label>
                <input type="text" name="nip" value="{{ old('nip', $teacher->nip) }}" class="mt-1 block w-full border-gray-300 rounded">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Mata Pelajaran</label>
                <input type="text" name="subject" value="{{ old('subject', $teacher->subject) }}" class="mt-1 block w-full border-gray-300 rounded">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Telepon</label>
                <input type="text" name="phone" value="{{ old('phone', $teacher->phone) }}" class="mt-1 block w-full border-gray-300 rounded">
            </div>

            <div class="flex items-center justify-end">
                <a href="{{ route('teachers.index') }}" class="mr-4">Batal</a>
                <button class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
            </div>
        </form>
    </div>
</x-app-layout>
