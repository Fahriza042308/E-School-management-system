<section class="max-w-xl">
    {{-- Header --}}
    <header class="mb-6">
        <h2 class="text-xl font-semibold text-gray-900">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ Auth::user()->role === 'admin'
                ? __("Update your account's profile information and email address.")
                : __("Your profile information (read-only).") }}
        </p>
    </header>

    {{-- Verification form --}}
    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    {{-- ADMIN VIEW --}}
    @if (Auth::user()->role === 'admin')
        <form method="post" action="{{ route('profile.update') }}" class="space-y-6">
            @csrf
            @method('patch')

            {{-- Name --}}
            <div>
                <x-input-label for="name" :value="__('Name')" />
                <x-text-input
                    id="name"
                    name="name"
                    type="text"
                    class="mt-1 block w-full"
                    :value="old('name', $user->name)"
                    required
                    autofocus
                />
                <x-input-error class="mt-2" :messages="$errors->get('name')" />
            </div>

            {{-- Email --}}
            <div>
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input
                    id="email"
                    name="email"
                    type="email"
                    class="mt-1 block w-full"
                    :value="old('email', $user->email)"
                    required
                />
                <x-input-error class="mt-2" :messages="$errors->get('email')" />

                {{-- Email Verification --}}
                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                    <div class="mt-3 rounded-md bg-yellow-50 p-3 text-sm text-yellow-800">
                        <p>
                            {{ __('Your email address is unverified.') }}
                            <button
                                form="send-verification"
                                class="ml-1 underline font-medium hover:text-yellow-900"
                            >
                                {{ __('Resend verification email') }}
                            </button>
                        </p>

                        @if (session('status') === 'verification-link-sent')
                            <p class="mt-2 text-green-700 font-medium">
                                {{ __('A new verification link has been sent.') }}
                            </p>
                        @endif
                    </div>
                @endif
            </div>

            {{-- Actions --}}
            <div class="flex items-center gap-4">
                <x-primary-button>
                    {{ __('Save Changes') }}
                </x-primary-button>

                @if (session('status') === 'profile-updated')
                    <span
                        x-data="{ show: true }"
                        x-show="show"
                        x-transition
                        x-init="setTimeout(() => show = false, 2000)"
                        class="text-sm text-green-600"
                    >
                        {{ __('Profile updated successfully.') }}
                    </span>
                @endif
            </div>
        </form>

    {{-- USER VIEW (READ ONLY) --}}
    @else
        <div class="space-y-4 rounded-xl border border-gray-200 bg-gray-50 p-5">
            <div>
                <x-input-label :value="__('Name')" />
                <div class="mt-1 rounded-md bg-white px-3 py-2 text-gray-800 shadow-sm">
                    {{ $user->name }}
                </div>
            </div>

            <div>
                <x-input-label :value="__('Email')" />
                <div class="mt-1 rounded-md bg-white px-3 py-2 text-gray-800 shadow-sm">
                    {{ $user->email }}
                </div>
            </div>

            <div class="rounded-md bg-blue-50 p-3 text-sm text-blue-700">
                {{ __('Only administrators can edit profile information.') }}
            </div>
        </div>
    @endif
</section>
