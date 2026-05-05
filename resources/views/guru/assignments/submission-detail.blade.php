<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Pengumpulan: {{ $submission->murid->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Assignment Info -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 border-b">
                    <h3 class="text-lg font-semibold mb-2">{{ $assignment->judul }}</h3>
                    <p class="text-gray-600">{{ $assignment->deskripsi }}</p>
                    <div class="grid grid-cols-2 gap-4 mt-4 text-sm">
                        <div>
                            <p class="text-gray-500">Kelas</p>
                            <p class="font-semibold">{{ $assignment->kelas->nama_kelas }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500">Deadline</p>
                            <p class="font-semibold">{{ $assignment->tanggal_deadline->format('d M Y H:i') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Student & Submission Info -->
                <div class="p-6">
                    <div class="grid grid-cols-3 gap-4 mb-4">
                        <div>
                            <p class="text-gray-500 text-sm">Nama Murid</p>
                            <p class="font-semibold">{{ $submission->murid->name }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500 text-sm">Status Submission</p>
                            @if($submission->is_submitted)
                                <span class="inline-block bg-green-100 text-green-700 px-3 py-1 rounded text-sm font-semibold">
                                    ✓ Dikumpulkan
                                </span>
                            @else
                                <span class="inline-block bg-yellow-100 text-yellow-700 px-3 py-1 rounded text-sm font-semibold">
                                    Draft
                                </span>
                            @endif
                        </div>
                        <div>
                            <p class="text-gray-500 text-sm">Waktu Pengumpulan</p>
                            <p class="font-semibold">
                                @if($submission->submitted_at)
                                    {{ $submission->submitted_at->format('d M Y H:i') }}
                                @else
                                    -
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submission Content -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 border-b">
                    <h4 class="font-semibold mb-3">Jawaban Murid (Read Only)</h4>
                    <div class="bg-gray-50 rounded-lg p-4 min-h-32 max-h-96 overflow-y-auto">
                        <p class="text-gray-800 whitespace-pre-wrap text-sm">{{ $submission->jawaban }}</p>
                    </div>
                </div>

                @if($submission->file_path)
                    <div class="p-6 border-b">
                        <h4 class="font-semibold mb-3">File Lampiran</h4>
                        <div class="bg-gray-50 rounded-lg p-4">
                            <a href="{{ asset('storage/' . $submission->file_path) }}" target="_blank" class="text-blue-600 hover:text-blue-700 underline">
                                📎 {{ basename($submission->file_path) }}
                            </a>
                        </div>
                    </div>
                @endif

                <!-- Grading Section -->
                <div class="p-6">
                    <h4 class="font-semibold mb-4">Nilai & Komentar</h4>
                    <form method="POST" action="{{ route('guru.grades.store') }}" class="space-y-4">
                        @csrf

                        <input type="hidden" name="assignment_id" value="{{ $assignment->id }}">
                        <input type="hidden" name="murid_id" value="{{ $submission->murid->id }}">

                        <div>
                            <label for="nilai" class="block text-sm font-semibold text-gray-700 mb-2">
                                Nilai (0-100)
                            </label>
                            <input 
                                type="number" 
                                id="nilai" 
                                name="nilai" 
                                min="0" 
                                max="100" 
                                required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                placeholder="Masukkan nilai"
                            >
                            @error('nilai')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="komentar" class="block text-sm font-semibold text-gray-700 mb-2">
                                Komentar (Opsional)
                            </label>
                            <textarea 
                                id="komentar" 
                                name="komentar" 
                                rows="4"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                placeholder="Berikan feedback atau komentar untuk murid"
                            ></textarea>
                        </div>

                        <div class="flex gap-4 justify-end">
                            <a href="{{ route('guru.assignments.submissions', $assignment->id) }}" class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400">
                                Batal
                            </a>
                            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                                Simpan Nilai & Komentar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
