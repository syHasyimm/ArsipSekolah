<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-gray-900 bg-white dark:bg-gray-900">
        <div class="flex min-h-screen">
            <!-- Left Side: Aesthetic Image -->
            <div class="hidden lg:block lg:w-1/2 relative">
                <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ asset('images/auth-bg.png') }}');"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-purple-900/40 to-transparent"></div>
                <div class="absolute bottom-20 left-12 right-12 text-white z-10 p-8 rounded-2xl backdrop-blur-md bg-white/10 border border-white/20 shadow-2xl">
                     <h2 class="text-3xl font-bold mb-3 drop-shadow-md">Arsip Digital</h2>
                     <p class="text-lg text-gray-100 drop-shadow-sm">Kelola dokumen dan arsip sekolah dengan lebih mudah, aman, dan efisien.</p>
                </div>
            </div>

            <!-- Right Side: Form -->
            <div class="w-full lg:w-1/2 flex items-center justify-center p-8 sm:p-12 lg:p-24">
                <div class="w-full max-w-md space-y-6">
                    <div class="flex justify-center mb-8">
                        <a href="/">
                            <x-application-logo class="w-20 h-20 fill-current text-indigo-600 dark:text-indigo-400" />
                        </a>
                    </div>
                    
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
