<x-guest-layout>
    <div class="w-full max-w-md mx-auto">
        <!-- Card Container -->
        <div class="bg-white/95 backdrop-blur-sm shadow-2xl rounded-2xl p-8">
            <!-- Header -->
            <div class="text-center mb-6">
                <h2 class="text-3xl font-bold text-gray-800">Forgot Password?</h2>
                <p class="text-gray-600 mt-3 text-sm leading-relaxed">
                    {{ __('No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
                </p>
            </div>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <!-- Email Address -->
                <div class="mb-6">
                    <x-input-label for="email" :value="__('Email')" class="text-gray-700 font-medium" />
                    <x-text-input id="email" 
                        class="block mt-2 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition" 
                        type="email" 
                        name="email" 
                        :value="old('email')" 
                        required 
                        autofocus 
                        placeholder="Enter your email address" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <!-- Submit Button -->
                <div class="mb-6">
                    <x-primary-button class="w-full bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-semibold py-3 px-4 rounded-lg shadow-lg transition duration-300 transform hover:scale-105">
                        {{ __('Email Password Reset Link') }}
                    </x-primary-button>
                </div>

                <!-- Back to Login Link -->
                <div class="text-center">
                    <a class="text-purple-600 hover:text-purple-800 font-semibold text-sm transition inline-flex items-center" 
                       href="{{ route('login') }}">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        {{ __('Back to login') }}
                    </a>
                </div>
            </form>
        </div>

        <!-- Footer -->
        <p class="text-center text-white/80 mt-6 text-sm">
            &copy; 2025 E-School. All rights reserved.
        </p>
    </div>
</x-guest-layout>