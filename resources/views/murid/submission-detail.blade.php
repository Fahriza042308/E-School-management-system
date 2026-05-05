<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Pengumpulan Tugas
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <!-- Assignment Info -->
                    <div class="mb-6 pb-6 border-b">
                        <h1 class="text-2xl font-bold text-gray-800">{{ $assignment->judul }}</h1>
                        <p class="text-gray-600 mt-2">{{ $assignment->deskripsi }}</p>
                        
                        <div class="grid grid-cols-2 gap-4 mt-4">
                            <div>
                                <p class="text-sm text-gray-500">Kelas</p>
                                <p class="font-semibold">{{ $assignment->kelas->nama_kelas }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Deadline</p>
                                <p class="font-semibold">{{ $assignment->tanggal_deadline->format('d M Y H:i') }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Submission Info -->
                    <div class="mb-6">
                        <h2 class="text-lg font-semibold mb-4">Pengumpulan Anda</h2>
                        
                        <div class="bg-gray-50 rounded-lg p-4 mb-4">
                            <div class="flex items-center justify-between mb-4">
                                <span class="text-sm text-gray-600">Status Pengumpulan:</span>
                                @if($submission->is_submitted)
                                    <span class="inline-block bg-green-100 text-green-700 px-3 py-1 rounded font-semibold">
                                        ✓ Sudah Dikumpulkan
                                    </span>
                                @else
                                    <span class="inline-block bg-red-100 text-red-700 px-3 py-1 rounded font-semibold">
                                        Belum Dikumpulkan
                                    </span>
                                @endif
                            </div>
                            
                            @if($submission->submitted_at)
                                <p class="text-sm text-gray-600">
                                    <strong>Waktu Pengumpulan:</strong> {{ $submission->submitted_at->format('d M Y H:i') }}
                                </p>
                            @endif
                        </div>

                        <!-- Jawaban -->
                        <div class="mb-4">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Jawaban Anda (Read Only)</label>
                            <div class="border rounded-lg p-4 bg-gray-50 min-h-32">
                                <p class="text-gray-800 whitespace-pre-wrap">{{ $submission->jawaban }}</p>
                            </div>
                        </div>

                        <!-- File -->
                        @if($submission->file_path)
                            <div class="mb-4">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">File Lampiran</label>
                                <div class="border rounded-lg p-4 bg-gray-50">
                                    <a href="{{ asset('storage/' . $submission->file_path) }}" target="_blank" class="text-blue-600 hover:text-blue-700 underline">
                                        📎 {{ basename($submission->file_path) }}
                                    </a>
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Back Button -->
                    <div class="flex justify-end gap-4">
                        <a href="{{ route('dashboard') }}" class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400">
                            Kembali ke Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
