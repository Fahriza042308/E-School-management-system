<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kelola Nilai') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-6">
                <a href="{{ route('guru.grades.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    +  Nilai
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
                            <th class="px-6 py-3 text-left">Murid</th>
                            <th class="px-6 py-3 text-left">Tugas</th>
                            <th class="px-6 py-3 text-left">Nilai</th>
                            <th class="px-6 py-3 text-left">Komentar</th>
                            <th class="px-6 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($grades as $grade)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-6 py-3">{{ $grade->murid->name ?? '-' }}</td>
                                <td class="px-6 py-3">{{ $grade->assignment->judul ?? '-' }}</td>
                                <td class="px-6 py-3">{{ $grade->nilai }}</td>
                                <td class="px-6 py-3">{{ Str::limit($grade->komentar, 30) }}</td>
                                <td class="px-6 py-3 text-center space-x-2">
                                    <a href="{{ route('guru.grades.edit', $grade) }}" class="text-blue-600 hover:underline">Edit</a>
                                    <form action="{{ route('guru.grades.destroy', $grade) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus nilai ini?')">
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
