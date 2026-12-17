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
            @include('layouts.store-chatbot')
            @guest
                <x-modal name="sign-in-required" maxWidth="md" focusable>
                    <section class="p-6" role="dialog" aria-modal="true" aria-labelledby="sign-in-required-title">
                        <h2 id="sign-in-required-title" class="text-lg font-medium text-gray-900">
                            Sign in required
                        </h2>
                        <p class="mt-1 text-sm text-gray-600">
                            Please sign in first to add products to your cart.
                        </p>
                        <div class="mt-6 flex justify-end gap-3">
                            <button type="button"
                                    x-on:click="$dispatch('close')"
                                    class="store-button store-button-outline">
                                Continue browsing
                            </button>
                            <a href="{{ route('login') }}" class="store-button store-button-lime">
                                Sign in
                            </a>
                        </div>
                    </section>
                </x-modal>
            @endguest
        </div>
        @stack('scripts')
    </body>
</html>
