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

        <!-- Styles -->
        @livewireStyles
    </head>
    <body class="font-sans antialiased">
        <x-banner />

        <div class="min-h-screen bg-gray-100">
            @livewire('navigation-menu')

            <!-- Page Heading -->
            @if (isset($header))
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <!-- Page Content -->
            <main>
                <div 
                x-data="{ show: false, message: '' }"
                x-on:banner-message.window="
                    message = $event.detail.message;
                    show = true;
                    setTimeout(() => show = false, 3000);
                "
                x-show="show"
                x-transition
                class="bg-green-500 text-white px-4 py-2 rounded shadow mb-4"
                >
                    <span x-text="message"></span>
                </div>
                {{ $slot }}
            </main>
        </div>
        @livewire('confirmation-modal')
        @stack('modals')
        
        @livewireScripts
    </body>
</html>
