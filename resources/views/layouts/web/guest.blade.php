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
    <body class="font-sans antialiased bg-slate-950 text-slate-100">
        <div class="min-h-screen flex flex-col">
            @include('layouts.web.navigation')

            <div class="flex-1 flex items-center justify-center py-16 px-4 sm:px-6 lg:px-8">
                <div class="w-full max-w-md space-y-8">
                    <div class="text-center">
                        <a href="{{ url('/') }}" class="inline-flex items-center justify-center gap-3 text-2xl font-semibold text-white">
                            <span class="w-10 h-10 bg-orange-500 rounded-xl flex items-center justify-center">RS</span>
                            RS Orange Tech
                        </a>
                        <p class="mt-4 text-sm text-slate-400">Access your account and manage your Adobe Commerce performance tools.</p>
                    </div>

                    <div class="rounded-3xl border border-slate-800 bg-slate-900/95 p-8 shadow-2xl backdrop-blur-xl">
                        {{ $slot }}
                    </div>
                </div>
            </div>

            @include('layouts.web.footer')
        </div>
    </body>
</html>
