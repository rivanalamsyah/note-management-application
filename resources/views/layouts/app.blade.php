<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-gray-50 dark:bg-gray-900">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'MyNotes') }} — @yield('title')</title>

    <!-- Primary Meta Tags -->
    <meta name="title" content="MyNotes — Smart & Simple Note App">
    <meta name="description" content="Create, manage, and organize your notes easily with MyNotes.">

    <!-- Favicon (ICO, PNG, SVG, Apple Touch Icon) -->
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    <meta name="theme-color" content="#2563eb" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />

    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Scripts -->
    @stack('scripts')
</head>

<body class="h-full font-sans antialiased text-gray-900 dark:text-white" x-data="{
    sidebarOpen: false,
    darkMode: $persist(false).as('darkMode'),
    notificationOpen: false,
    profileOpen: false
}"
    :class="{ 'dark': darkMode }">

    <div class="min-h-full bg-gray-50 dark:bg-gray-900 transition-colors duration-300">
        <!-- Mobile Sidebar -->
        <div x-show="sidebarOpen" class="fixed inset-0 z-40 lg:hidden" x-transition>
            <div class="fixed inset-0 bg-black/40 backdrop-blur-sm" @click="sidebarOpen = false"></div>
            <div class="fixed inset-y-0 left-0 flex w-72 max-w-xs">
                @include('layouts.partials.sidebar')
            </div>
        </div>

        <!-- Desktop Sidebar -->
        <div class="hidden lg:fixed lg:inset-y-0 lg:flex lg:w-72 lg:flex-col">
            @include('layouts.partials.sidebar')
        </div>

        <!-- Main Content -->
        <div class="lg:pl-72">
            @include('layouts.partials.header')

            <main class="py-10">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>
</body>

</html>
