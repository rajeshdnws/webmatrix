<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', $systemSettings['site_name'] ?? config('app.name', 'Laravel'))</title>
        <meta name="description" content="@yield('meta_description', $systemSettings['meta_description'] ?? '')">
        <meta name="keywords" content="@yield('meta_keywords', $systemSettings['meta_keywords'] ?? '')">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-slate-950 text-slate-100">
        <div class="min-h-screen flex flex-col bg-slate-950 text-slate-100">
            @include('layouts.web.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-slate-900 shadow-sm border-b border-slate-800">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main class="flex-1">
                @yield('content')
            </main>

            @include('layouts.web.footer')
        </div>
    </body>
</html>