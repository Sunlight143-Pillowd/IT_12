<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? config('app.name', 'Computer Boss Davao') }}</title>

        <style>
            [x-cloak] {
                display: none !important;
            }
        </style>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="app-shell">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="app-page-heading">
                    <div class="store-container">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main id="main-content" class="flex-1" tabindex="-1">
                {{ $slot }}
            </main>
            @include('layouts.footer')
        </div>
        @if (request()->routeIs('home', 'store.*', 'cart.*', 'checkout.*', 'buildpc.customer', 'buildpc.customer.*'))
            <x-store.image-viewer />
            <x-store.buying-assistant />
        @endif
    </body>
</html>
