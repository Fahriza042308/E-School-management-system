<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Pengumpulan Tugas: {{ $assignment->judul }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Assignment Info -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-2">{{ $assignment->judul }}</h3>
                    <p class="text-gray-600 mb-4">{{ $assignment->deskripsi }}</p>
                    <div class="grid grid-cols-3 gap-4 text-sm">
                        <div>
                            <p class="text-gray-500">Kelas</p>
                            <p class="font-semibold">{{ $assignment->kelas->nama_kelas }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500">Deadline</p>
                            <p class="font-semibold">{{ $assignment->tanggal_deadline->format('d M Y H:i') }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500">Total Submission</p>
                            <p class="font-semibold">{{ $submissions->count() }} / {{ $assignment->kelas->murid()->count() }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submissions Table -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if($submissions->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead class="bg-gray-100 border-b">
                                    <tr>
                                        <th class="px-4 py-3 text-left">Nama Murid</th>
                                        <th class="px-4 py-3 text-center">Status</th>
                                        <th class="px-4 py-3 text-left">Waktu Pengumpulan</th>
                                        <th class="px-4 py-3 text-center">File</th>
                                        <th class="px-4 py-3 text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($submissions as $submission)
                                        <tr class="border-b hover:bg-gray-50">
                                            <td class="px-4 py-3">{{ $submission->murid->name }}</td>
                                            <td class="px-4 py-3 text-center">
                                                @if($submission->is_submitted)
                                                    <span class="inline-block bg-green-100 text-green-700 px-3 py-1 rounded text-xs font-semibold">
                                                        ✓ Dikumpulkan
                                                    </span>
                                                @else
                                                    <span class="inline-block bg-yellow-100 text-yellow-700 px-3 py-1 rounded text-xs font-semibold">
                                                        Draft
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-3">
                                                @if($submission->submitted_at)
                                                    {{ $submission->submitted_at->format('d M Y H:i') }}
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td class="px-4 py-3 text-center">
                                                @if($submission->file_path)
                                                    <a href="{{ asset('storage/' . $submission->file_path) }}" target="_blank" class="text-blue-600 hover:text-blue-700 underline text-xs">
                                                        📎 Download
                                                    </a>
                                                @else
                                                    <span class="text-gray-400">-</span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-3 text-center">
                                                <a href="{{ route('guru.assignments.view-submission', [$assignment->id, $submission->id]) }}" class="px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white rounded text-xs">
                                                    Lihat
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-8">
                            <p class="text-gray-500 mb-4">Belum ada pengumpulan tugas</p>
                            <a href="{{ route('guru.assignments.index') }}" class="text-blue-600 hover:text-blue-700">
                                Kembali ke Daftar Tugas
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Back Button -->
            <div class="mt-6">
                <a href="{{ route('guru.assignments.index') }}" class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400">
                    Kembali ke Daftar Tugas
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
