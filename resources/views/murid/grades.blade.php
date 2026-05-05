<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Nilai Saya') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <table class="w-full">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-6 py-3 text-left">Tugas</th>
                            <th class="px-6 py-3 text-left">Nilai</th>
                            <th class="px-6 py-3 text-left">Komentar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($grades as $grade)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-6 py-3">{{ $grade->assignment->judul ?? '-' }}</td>
                                <td class="px-6 py-3">
                                    <span class="px-3 py-1 rounded-full text-sm font-semibold
                                        @if($grade->nilai >= 80) bg-green-100 text-green-800
                                        @elseif($grade->nilai >= 60) bg-yellow-100 text-yellow-800
                                        @else bg-red-100 text-red-800
                                        @endif
                                    ">
                                        {{ $grade->nilai }}
                                    </span>
                                </td>
                                <td class="px-6 py-3">{{ $grade->komentar ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if (count($grades) === 0)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <p class="text-gray-500 text-center">Anda belum menerima nilai</p>
                </div>
            @endif

            <div class="mt-6">
                <a href="{{ route('murid.dashboard') }}" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
                    ← Kembali
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
