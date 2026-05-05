<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __(' Nilai') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-md mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form action="{{ route('guru.grades.store') }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label class="block text-gray-700 font-semibold mb-2">Murid</label>
                            <select name="murid_id" class="w-full border rounded px-3 py-2 @error('murid_id') border-red-500 @enderror">
                                <option value="">Pilih Murid</option>
                            </select>
                            @error('murid_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-semibold mb-2">Tugas</label>
                            <select name="assignment_id" class="w-full border rounded px-3 py-2 @error('assignment_id') border-red-500 @enderror">
                                <option value="">Pilih Tugas</option>
                            </select>
                            @error('assignment_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-semibold mb-2">Nilai (0-100)</label>
                            <input type="number" name="nilai" min="0" max="100" class="w-full border rounded px-3 py-2 @error('nilai') border-red-500 @enderror" value="{{ old('nilai') }}">
                            @error('nilai') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-semibold mb-2">Komentar</label>
                            <textarea name="komentar" class="w-full border rounded px-3 py-2 @error('komentar') border-red-500 @enderror" rows="4">{{ old('komentar') }}</textarea>
                            @error('komentar') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <div class="flex gap-2">
                            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Simpan</button>
                            <a href="{{ route('guru.grades.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
