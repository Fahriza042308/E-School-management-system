<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kelas Saya') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach ($classes as $class)
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h3 class="text-lg font-semibold mb-2">{{ $class->nama_kelas }}</h3>
                        <p class="text-gray-600 mb-2"><strong>Guru:</strong> {{ $class->guru->name ?? '-' }}</p>
                        <p class="text-gray-600 text-sm">{{ Str::limit($class->deskripsi, 100) }}</p>
                    </div>
                @endforeach
            </div>

            @if (count($classes) === 0)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <p class="text-gray-500 text-center">Anda belum terdaftar di kelas manapun</p>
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
