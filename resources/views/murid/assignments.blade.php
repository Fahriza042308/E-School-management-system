<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tugas Saya') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <table class="w-full">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-6 py-3 text-left">Judul</th>
                            <th class="px-6 py-3 text-left">Kelas</th>
                            <th class="px-6 py-3 text-left">Deadline</th>
                            <th class="px-6 py-3 text-left">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($assignments as $assignment)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-6 py-3">{{ $assignment->judul }}</td>
                                <td class="px-6 py-3">{{ $assignment->kelas->nama_kelas ?? '-' }}</td>
                                <td class="px-6 py-3">{{ $assignment->tanggal_deadline->format('d/m/Y H:i') }}</td>
                                <td class="px-6 py-3">
                                    @if ($assignment->tanggal_deadline > now())
                                        <span class="px-3 py-1 rounded-full text-sm font-semibold bg-green-100 text-green-800">Aktif</span>
                                    @else
                                        <span class="px-3 py-1 rounded-full text-sm font-semibold bg-red-100 text-red-800">Terlewat</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if (count($assignments) === 0)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <p class="text-gray-500 text-center">Tidak ada tugas</p>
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
