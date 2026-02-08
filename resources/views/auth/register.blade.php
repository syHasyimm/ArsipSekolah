<x-guest-layout>
    <div class="mb-6 text-center lg:text-left">
        <h2 class="text-3xl font-bold text-gray-900 dark:text-white">Buat Akun Baru</h2>
        <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Bergabunglah bersama kami untuk manajemen arsip yang lebih baik.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Nama Lengkap')" class="font-medium" />
            <x-text-input id="name" class="placeholder-gray-300 block mt-1 w-full rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-800 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm py-3" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="John Doe" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Username -->
        <div>
            <x-input-label for="username" :value="__('Username')" class="font-medium" />
            <x-text-input id="username" class="placeholder-gray-300 block mt-1 w-full rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-800 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm py-3" type="text" name="username" :value="old('username')" required autocomplete="username" placeholder="johndoe" />
            <x-input-error :messages="$errors->get('username')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" class="font-medium" />
            <x-text-input id="email" class="placeholder-gray-300 block mt-1 w-full rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-800 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm py-3" type="email" name="email" :value="old('email')" required autocomplete="email" placeholder="nama@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Password')" class="font-medium" />

            <x-text-input id="password" class="placeholder-gray-300 block mt-1 w-full rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-800 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm py-3"
                            type="password"
                            name="password"
                            required autocomplete="new-password"
                            placeholder="********" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div>
            <x-input-label for="password_confirmation" :value="__('Konfirmasi Password')" class="font-medium" />

            <x-text-input id="password_confirmation" class="placeholder-gray-300 block mt-1 w-full rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-800 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm py-3"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password"
                            placeholder="********" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="pt-2">
            <x-primary-button class="w-full justify-center py-3 text-base font-bold rounded-xl bg-indigo-600 hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 transition ease-in-out duration-150 shadow-lg shadow-indigo-500/30">
                {{ __('Daftar') }}
            </x-primary-button>
        </div>

        <div class="text-center mt-6 text-sm text-gray-600 dark:text-gray-400">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-bold text-indigo-600 hover:text-indigo-500 dark:text-indigo-400 dark:hover:text-indigo-300 transition duration-150 ease-in-out">Masuk di sini</a>
        </div>
    </form>
</x-guest-layout>
