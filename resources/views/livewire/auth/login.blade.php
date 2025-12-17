<x-layouts.auth>
    <div class="max-w-md w-full mx-auto p-6">
        <!-- Header -->
        <div class="text-center mb-6">
            <h1 class="text-3xl font-bold text-pink-600">
                {{ __('Log in to your account') }}
            </h1>

            <p class="text-zinc-600 dark:text-zinc-300 mt-1">
                {{ __('Enter your email and password below to log in') }}
            </p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="text-center mb-4" :status="session('status')" />

        <!-- Card -->
        <div class="rounded-xl border border-pink-200 shadow-lg bg-white dark:bg-zinc-800 p-6">
            <form method="POST" action="{{ route('login') }}" class="flex flex-col gap-6">
                @csrf

                <!-- Email Address -->
                <flux:input
                    name="email"
                    :label="__('Email address')"
                    :value="old('email')"
                    type="email"
                    required
                    autofocus
                    autocomplete="email"
                    placeholder="email@example.com"
                />

                <!-- Password + Forgot Password -->
                <div class="flex flex-col gap-1">
                    <flux:input
                        name="password"
                        :label="__('Password')"
                        type="password"
                        required
                        autocomplete="current-password"
                        :placeholder="__('Password')"
                        viewable
                    />

                    @if (Route::has('password.request'))
                        <div class="text-right mt-1">
                            <flux:link 
                                class="text-sm text-pink-600 hover:text-pink-700"
                                :href="route('password.request')" 
                                wire:navigate
                            >
                                {{ __('Forgot your password?') }}
                            </flux:link>
                        </div>
                    @endif
                </div>

                <!-- Removed Remember Me -->

                <div class="flex items-center justify-end">
                    <flux:button 
                        variant="primary" 
                        type="submit" 
                        class="w-full bg-pink-500 hover:bg-ppink-600 text-white font-semibold"
                        data-test="login-button"
                    >
                        {{ __('Log in') }}
                    </flux:button>
                </div>
            </form>
        </div>

        @if (Route::has('register'))
            <div class="text-sm text-center mt-4 text-zinc-600 dark:text-zinc-400">
                <span>{{ __('Don\'t have an account?') }}</span>
                <flux:link class="text-pink-600 hover:text-pink-700" 
                           :href="route('register')" 
                           wire:navigate>
                    {{ __('Sign up') }}
                </flux:link>
            </div>
        @endif

    </div>
</x-layouts.auth>