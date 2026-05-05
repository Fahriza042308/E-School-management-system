<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tugas Saya') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-6">
                <a href="{{ route('guru.assignments.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    + Buat Tugas
                </a>
            </div>

            @if ($message = Session::get('success'))
                <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                    {{ $message }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <table class="w-full">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-6 py-3 text-left">Judul</th>
                            <th class="px-6 py-3 text-left">Kelas</th>
                            <th class="px-6 py-3 text-left">Deadline</th>
                            <th class="px-6 py-3 text-center">Pengumpulan</th>
                            <th class="px-6 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($assignments as $assignment)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-6 py-3">{{ $assignment->judul }}</td>
                                <td class="px-6 py-3">{{ $assignment->kelas->nama_kelas ?? '-' }}</td>
                                <td class="px-6 py-3">{{ $assignment->tanggal_deadline->format('d/m/Y H:i') }}</td>
                                <td class="px-6 py-3 text-center">
                                    <a href="{{ route('guru.assignments.submissions', $assignment->id) }}" class="inline-block bg-green-100 text-green-700 px-3 py-1 rounded text-sm hover:bg-green-200">
                                        {{ $assignment->submissions->where('is_submitted', true)->count() }} / {{ $assignment->kelas->murid()->count() }}
                                    </a>
                                </td>
                                <td class="px-6 py-3 text-center space-x-2">
                                    <a href="{{ route('guru.assignments.edit', $assignment) }}" class="text-blue-600 hover:underline">Edit</a>
                                    <form action="{{ route('guru.assignments.destroy', $assignment) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus tugas ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
