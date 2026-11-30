<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@isset($title){{ $title }} · @endisset{{ config('app.name', 'AmigoChef OS') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=fraunces:500,600,700|manrope:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-ac-ink">
        <div
            class="ac-shell"
            x-data="{ sidebarOpen: false }"
            @keydown.escape.window="sidebarOpen = false"
        >
            {{-- Mobile overlay --}}
            <div
                x-show="sidebarOpen"
                x-transition.opacity
                class="fixed inset-0 z-30 bg-black/40 lg:hidden"
                @click="sidebarOpen = false"
                style="display: none;"
            ></div>

            <div class="flex min-h-screen">
                @include('layouts.partials.sidebar')

                <div class="flex min-w-0 flex-1 flex-col">
                    @include('layouts.partials.topbar')

                    @isset($header)
                        <header class="border-b border-ac-border bg-ac-raised/80 backdrop-blur">
                            <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
                                <div class="ac-fade-in">
                                    {{ $header }}
                                </div>
                            </div>
                        </header>
                    @endisset

                    @if (session('status'))
                        <div class="mx-auto w-full max-w-7xl px-4 pt-4 sm:px-6 lg:px-8">
                            <div class="ac-panel border-l-4 border-l-ac-accent px-4 py-3 text-sm text-ac-ink-soft ac-fade-in">
                                {{ session('status') }}
                            </div>
                        </div>
                    @endif

                    <main class="mx-auto w-full max-w-7xl flex-1 px-4 py-6 sm:px-6 lg:px-8">
                        <div class="ac-fade-in">
                            {{ $slot }}
                        </div>
                    </main>

                    <footer class="border-t border-ac-border px-4 py-3 text-center text-xs ac-muted sm:px-6 lg:px-8">
                        AmigoChef OS · {{ amigochef_date() }} · {{ config('amigochef.currency') }} · pt-PT
                    </footer>
                </div>
            </div>
        </div>
    </body>
</html>
