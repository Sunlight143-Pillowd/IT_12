<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ isset($heading) ? $heading.' | ' : '' }}{{ config('app.name', 'Computer Boss Davao') }}</title>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="app-shell">
            <main class="store-container auth-content">
                <a href="{{ route('home') }}" aria-label="Computer Boss Davao home"><x-application-logo /></a>

                <div class="auth-card">
                    @isset($heading)
                        <h1 class="store-page-title">{{ $heading }}</h1>
                    @endisset
                    {{ $slot }}
                </div>
            </main>
            @include('layouts.footer')
        </div>
    </body>
</html>
