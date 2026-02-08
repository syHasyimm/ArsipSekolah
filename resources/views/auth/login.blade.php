<x-guest-layout>
    <div class="mb-6 text-center lg:text-left">
        <h2 class="text-3xl font-bold text-gray-900 dark:text-white">Selamat Datang</h2>
        <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Silakan masuk ke akun Anda untuk melanjutkan.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf

        <!-- Email or Username -->
        <div>
            <x-input-label for="login" :value="__('Email atau Username')" class="font-medium" />
            <x-text-input id="login" class="placeholder-gray-300 block mt-1 w-full rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-800 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm py-3" type="text" name="login" :value="old('login')" required autofocus autocomplete="username" placeholder="email@example.com atau username" />
            <x-input-error :messages="$errors->get('login')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Password')" class="font-medium" />

            <x-text-input id="password" class="placeholder-gray-300 block mt-1 w-full rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-800 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm py-3"
                            type="password"
                            name="password"
                            required autocomplete="current-password"
                            placeholder="" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me and Forgot Password -->
        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600" name="remember">
                <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">{{ __('Ingat saya') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm text-indigo-600 dark:text-indigo-400 hover:text-indigo-900 dark:hover:text-indigo-300 font-medium rounded-md focus:outline-none" href="{{ route('password.request') }}">
                    {{ __('Lupa password?') }}
                </a>
            @endif
        </div>

        <div class="pt-2">
            <x-primary-button class="w-full justify-center py-3 text-base font-bold rounded-xl bg-indigo-600 hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 transition ease-in-out duration-150 shadow-lg shadow-indigo-500/30">
                {{ __('Masuk') }}
            </x-primary-button>
        </div>

        <div class="text-center mt-6 text-sm text-gray-600 dark:text-gray-400">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-bold text-indigo-600 hover:text-indigo-500 dark:text-indigo-400 dark:hover:text-indigo-300 transition duration-150 ease-in-out">Daftar sekarang</a>
        </div>
    </form>
</x-guest-layout>
