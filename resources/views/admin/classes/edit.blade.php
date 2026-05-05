<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Kelas') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-md mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form action="{{ route('admin.classes.update', $class) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="block text-gray-700 font-semibold mb-2">Nama Kelas</label>
                            <input type="text" name="nama_kelas" class="w-full border rounded px-3 py-2 @error('nama_kelas') border-red-500 @enderror" value="{{ old('nama_kelas', $class->nama_kelas) }}">
                            @error('nama_kelas') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-semibold mb-2">Guru</label>
                            <select name="guru_id" class="w-full border rounded px-3 py-2 @error('guru_id') border-red-500 @enderror">
                                @foreach ($gurus as $guru)
                                    <option value="{{ $guru->id }}" {{ old('guru_id', $class->guru_id) == $guru->id ? 'selected' : '' }}>{{ $guru->name }}</option>
                                @endforeach
                            </select>
                            @error('guru_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-semibold mb-2">Deskripsi</label>
                            <textarea name="deskripsi" class="w-full border rounded px-3 py-2 @error('deskripsi') border-red-500 @enderror" rows="4">{{ old('deskripsi', $class->deskripsi) }}</textarea>
                            @error('deskripsi') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <div class="flex gap-2">
                            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Update</button>
                            <a href="{{ route('admin.classes.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
