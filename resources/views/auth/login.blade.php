<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center
                bg-gradient-to-br from-fuchsia-600 via-purple-600 to-indigo-700 px-4">
        <div class="w-full max-w-sm">

            <!-- Header -->
            <div class="text-center mb-8">
                <div class="mx-auto w-16 h-16 flex items-center justify-center rounded-2xl
                            bg-gradient-to-tr from-cyan-400 to-emerald-400
                            text-slate-900 shadow-xl shadow-cyan-500/40">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </div>

                <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-white">
                    E-School
                </h1>
                <p class="mt-1 text-sm text-indigo-100">
                    Masuk ke akun Anda
                </p>
            </div>

            <!-- Card -->
            <div class="bg-white/95 backdrop-blur rounded-2xl
                        shadow-2xl shadow-indigo-900/30 p-8 space-y-6">

                @if (session('status'))
                    <div class="rounded-lg bg-emerald-100 border border-emerald-300
                                p-3 text-sm text-emerald-800">
                        <x-auth-session-status :status="session('status')" />
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-semibold text-slate-700 mb-1">
                            Email
                        </label>
                        <div class="relative group">
                            <input id="email" name="email" type="email" required autofocus
                                value="{{ old('email') }}"
                                class="w-full rounded-xl border border-slate-300 pl-10 pr-3 py-2.5 text-sm
                                       transition
                                       focus:border-cyan-400 focus:ring-4 focus:ring-cyan-300/40
                                       hover:border-fuchsia-400"
                                placeholder="nama@email.com">

                            <svg class="absolute left-3 top-3 w-5 h-5 text-slate-400
                                        group-focus-within:text-cyan-500"
                                 fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                            </svg>
                        </div>
                        @error('email')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-sm font-semibold text-slate-700 mb-1">
                            Password
                        </label>
                        <div class="relative group">
                            <input id="password" name="password" type="password" required
                                class="w-full rounded-xl border border-slate-300 pl-10 pr-11 py-2.5 text-sm
                                       transition
                                       focus:border-cyan-400 focus:ring-4 focus:ring-cyan-300/40
                                       hover:border-fuchsia-400"
                                placeholder="••••••••">

                            <svg class="absolute left-3 top-3 w-5 h-5 text-slate-400
                                        group-focus-within:text-cyan-500"
                                 fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2z"/>
                            </svg>

                            <button type="button"
                                onclick="togglePassword()"
                                class="absolute right-3 top-3 text-slate-400
                                       hover:text-fuchsia-500 transition">
                                <svg id="eyeOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5s8.268 2.943 9.542 7
                                           c-1.274 4.057-5.064 7-9.542 7S3.732 16.057 2.458 12z"/>
                                </svg>
                                <svg id="eyeClosed" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 3l18 18"/>
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Remember -->
                    <div class="flex items-center justify-between text-sm">
                        <label class="flex items-center gap-2 text-slate-600">
                            <input type="checkbox" name="remember"
                                class="rounded border-slate-300 text-fuchsia-500
                                       focus:ring-fuchsia-400">
                            Ingat saya
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}"
                               class="text-fuchsia-600 hover:underline">
                                Lupa password?
                            </a>
                        @endif
                    </div>

                    <!-- Button -->
                    <button type="submit"
                        class="w-full rounded-xl
                               bg-gradient-to-r from-fuchsia-500 to-indigo-500
                               hover:from-fuchsia-600 hover:to-indigo-600
                               py-2.5 text-white font-bold
                               shadow-lg shadow-fuchsia-500/40
                               transition active:scale-[0.97]">
                        Masuk
                    </button>
                </form>

            <p class="mt-6 text-center text-xs text-indigo-100">
                © 2026 E-School
            </p>
        </div>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const open = document.getElementById('eyeOpen');
            const closed = document.getElementById('eyeClosed');

            if (input.type === 'password') {
                input.type = 'text';
                open.classList.add('hidden');
                closed.classList.remove('hidden');
            } else {
                input.type = 'password';
                open.classList.remove('hidden');
                closed.classList.add('hidden');
            }
        }
    </script>
</x-guest-layout>
