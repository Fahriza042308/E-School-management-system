<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-2xl text-gray-800 tracking-tight">
                {{ __('Profile Settings') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-100">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            <!-- Update Profile -->
            <div class="bg-white shadow-sm rounded-2xl border border-gray-200">
                <div class="p-6 sm:p-8">
                    <h3 class="text-lg font-semibold text-gray-900 mb-1">
                        Informasi Profil
                    </h3>
                    <p class="text-sm text-gray-500 mb-6">
                        Perbarui nama, email, dan informasi akun lainnya.
                    </p>

                    <div class="max-w-xl">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>
            </div>
            <!-- Delete Account -->
            <div class="bg-white shadow-sm rounded-2xl border border-red-200">
                <div class="p-6 sm:p-8">
                    <h3 class="text-lg font-semibold text-red-600 mb-1">
                        Hapus Akun
                    </h3>
                    <p class="text-sm text-gray-500 mb-6">
                        Tindakan ini bersifat permanen dan tidak dapat dibatalkan.
                    </p>

                    <div class="max-w-xl">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
