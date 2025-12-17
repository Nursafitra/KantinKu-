<x-layouts.auth>
    <div class="max-w-md w-full mx-auto p-6">

        <!-- Header -->
        <div class="text-center mb-6">
            <h1 class="text-3xl font-bold text-pink-600">
                {{ __('Create an account') }}
            </h1>

            <p class="text-zinc-600 dark:text-zinc-300 mt-1">
                {{ __('Enter your details to create your account') }}
            </p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="text-center mb-4" :status="session('status')" />

        <!-- Card -->
        <div class="rounded-xl border border-pink-200 shadow-lg bg-white dark:bg-zinc-800 p-6">
            <form method="POST" action="{{ route('register') }}" class="flex flex-col gap-6">
                @csrf

                <!-- Name -->
                <flux:input
                    name="name"
                    :label="__('Name')"
                    :value="old('name')"
                    type="text"
                    required
                    autofocus
                    autocomplete="name"
                    :placeholder="__('Full name')"
                />

                <!-- Email Address -->
                <flux:input
                    name="email"
                    :label="__('Email address')"
                    :value="old('email')"
                    type="email"
                    required
                    autocomplete="email"
                    placeholder="email@example.com"
                />

                <!-- Password -->
                <flux:input
                    name="password"
                    :label="__('Password')"
                    type="password"
                    required
                    autocomplete="new-password"
                    :placeholder="__('Password')"
                    viewable
                />

                <!-- Confirm Password -->
                <flux:input
                    name="password_confirmation"
                    :label="__('Confirm password')"
                    type="password"
                    required
                    autocomplete="new-password"
                    :placeholder="__('Confirm password')"
                    viewable
                />

                <!-- Submit -->
                <div class="flex items-center justify-end">
                    <flux:button
                        variant="primary"
                        type="submit"
                        class="w-full bg-pink-500 hover:bg-pink-600 text-white font-semibold"
                        data-test="register-user-button"
                    >
                        {{ __('Create account') }}
                    </flux:button>
                </div>
            </form>
        </div>

        <!-- Footer -->
        <div class="text-sm text-center mt-4 text-zinc-600 dark:text-zinc-400">
            <span>{{ __('Already have an account?') }}</span>
            <flux:link
                class="text-pink-600 hover:text-pink-700"
                :href="route('login')"
                wire:navigate
            >
                {{ __('Log in') }}
            </flux:link>
        </div>

    </div>
</x-layouts.auth>