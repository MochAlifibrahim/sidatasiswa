@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto bg-white shadow p-6 rounded">
        <h2 class="text-2xl font-semibold mb-4">Lengkapi Profil</h2>

        {{-- flashes shown globally in layout --}}

        <form method="POST" action="{{ route('profile.complete.post') }}">
            @csrf

            <input type="hidden" name="_role" value="{{ $role }}">

            @if($role === 'teacher')
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">NIP</label>
                    <input name="nip" value="{{ old('nip', $teacher->nip ?? '') }}" class="mt-1 block w-full border-gray-300 rounded p-2" />
                    @error('nip') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Mata Pelajaran</label>
                    <input name="subject" value="{{ old('subject', $teacher->subject ?? '') }}" class="mt-1 block w-full border-gray-300 rounded p-2" />
                    @error('subject') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Telepon</label>
                    <input name="phone" value="{{ old('phone', $teacher->phone ?? '') }}" class="mt-1 block w-full border-gray-300 rounded p-2" />
                    @error('phone') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                </div>

            @else
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">NIS</label>
                    <input name="nis" value="{{ old('nis', $student->nis ?? '') }}" class="mt-1 block w-full border-gray-300 rounded p-2" />
                    @error('nis') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">NISN</label>
                    <input name="nisn" value="{{ old('nisn', $student->nisn ?? '') }}" class="mt-1 block w-full border-gray-300 rounded p-2" />
                    @error('nisn') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Kelas</label>
                    <select name="class_id" class="mt-1 block w-full border-gray-300 rounded p-2">
                        <option value="">Pilih Kelas</option>
                        @foreach($classes as $c)
                            <option value="{{ $c->id }}" @if(old('class_id', $student->class_id ?? '') == $c->id) selected @endif>{{ $c->name }} - {{ $c->major->name ?? '' }}</option>
                        @endforeach
                    </select>
                    @error('class_id') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Tanggal Lahir</label>
                        <input type="date" name="birth_date" value="{{ old('birth_date', $student->birth_date ?? '') }}" class="mt-1 block w-full border-gray-300 rounded p-2" />
                        @error('birth_date') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Jenis Kelamin</label>
                        <select name="gender" class="mt-1 block w-full border-gray-300 rounded p-2">
                            <option value="">Pilih</option>
                            <option value="male" @if(old('gender', $student->gender ?? '')=='male') selected @endif>Laki-laki</option>
                            <option value="female" @if(old('gender', $student->gender ?? '')=='female') selected @endif>Perempuan</option>
                        </select>
                        @error('gender') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="mb-4 mt-4">
                    <label class="block text-sm font-medium text-gray-700">Alamat</label>
                    <textarea name="address" class="mt-1 block w-full border-gray-300 rounded p-2">{{ old('address', $student->address ?? '') }}</textarea>
                    @error('address') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Telepon</label>
                    <input name="phone" value="{{ old('phone', $student->phone ?? '') }}" class="mt-1 block w-full border-gray-300 rounded p-2" />
                    @error('phone') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                </div>

            @endif

            <div class="flex justify-end">
                <a href="{{ route('dashboard') }}" class="mr-3 text-gray-600">Lewati</a>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
