<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'AmigoChef OS') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=fraunces:500,600,700|manrope:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-ac-ink antialiased">
        <div class="ac-shell flex min-h-screen flex-col items-center justify-center px-4 py-10">
            <div class="mb-8 text-center ac-fade-in">
                <div class="ac-brand text-4xl text-ac-ink sm:text-5xl">AmigoChef</div>
                <div class="mt-2 text-xs font-semibold uppercase tracking-[0.22em] text-ac-accent">OS</div>
                <p class="mt-3 max-w-sm text-sm ac-muted">
                    Gestão operacional para catering e chef pessoal — Portugal, EUR, métrico.
                </p>
            </div>

            <div class="w-full max-w-md ac-panel px-6 py-5 ac-fade-in">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
