@extends('layouts.app')

@section('content')
<div class="max-w-2xl">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">✏️ Edit Siswa</h1>

    <div class="bg-white rounded-lg shadow-lg p-8">
        @if($errors->any())
            <div class="mb-6 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded">
                <p class="font-semibold mb-2">❌ Terjadi kesalahan:</p>
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('students.update', $student) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="nis" class="block text-sm font-semibold text-gray-700 mb-2">NIS</label>
                    <input type="text" id="nis" name="nis" value="{{ old('nis', $student->nis) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                </div>
                <div>
                    <label for="nisn" class="block text-sm font-semibold text-gray-700 mb-2">NISN</label>
                    <input type="text" id="nisn" name="nisn" value="{{ old('nisn', $student->nisn) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                </div>
            </div>

            <div>
                <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap</label>
                <input type="text" id="name" name="name" value="{{ old('name', $student->name) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="birth_date" class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Lahir</label>
                    <input type="date" id="birth_date" name="birth_date" value="{{ old('birth_date', optional($student->birth_date)->format('Y-m-d')) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                <div>
                    <label for="gender" class="block text-sm font-semibold text-gray-700 mb-2">Jenis Kelamin</label>
                    <select id="gender" name="gender" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">-- Pilih --</option>
                        <option value="male" {{ old('gender', $student->gender)=='male'?'selected':'' }}>Laki-laki</option>
                        <option value="female" {{ old('gender', $student->gender)=='female'?'selected':'' }}>Perempuan</option>
                    </select>
                </div>
            </div>

            <div>
                <label for="address" class="block text-sm font-semibold text-gray-700 mb-2">Alamat</label>
                <textarea id="address" name="address" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ old('address', $student->address) }}</textarea>
            </div>

            <div>
                <label for="phone" class="block text-sm font-semibold text-gray-700 mb-2">No. Telepon</label>
                <input type="text" id="phone" name="phone" value="{{ old('phone', $student->phone) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>

            <div>
                <label for="class_id" class="block text-sm font-semibold text-gray-700 mb-2">Kelas</label>
                <select id="class_id" name="class_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                    <option value="">-- Pilih Kelas --</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}" {{ old('class_id', $student->class_id) == $class->id ? 'selected' : '' }}>{{ $class->name }} ({{ optional($class->major)->name }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="photo" class="block text-sm font-semibold text-gray-700 mb-2">Foto Profil</label>
                @if($student->photo)
                    <div class="mb-3">
                        <img src="{{ asset('storage/'.$student->photo) }}" alt="photo" class="w-24 h-24 rounded-lg object-cover border-2 border-gray-300">
                        <p class="text-xs text-gray-500 mt-2">Foto saat ini</p>
                    </div>
                @endif
                <input type="file" id="photo" name="photo" accept="image/*" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                <p class="text-xs text-gray-500 mt-1">Biarkan kosong jika tidak ingin mengubah. Max 2MB</p>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-6 rounded-lg transition">
                    💾 Perbarui
                </button>
                <a href="{{ route('students.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-6 rounded-lg transition">
                    ❌ Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
