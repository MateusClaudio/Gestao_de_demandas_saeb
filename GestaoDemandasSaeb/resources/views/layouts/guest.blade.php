<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'RegistraAI') }}</title>

        <!-- Scripts -->
        @vite(['resources/css/app.scss', 'resources/js/app.js'])
    </head>
    <body class="bg-light">
        <div class="auth-split">
            <div class="auth-split__brand">
                <a href="/" class="auth-split__logo">
                    <x-application-logo class="application-logo" />
                </a>
            </div>

            <div class="auth-split__form">
                <div class="card shadow-sm border-0 w-100" style="max-width: 26rem;">
                    <div class="card-body p-4">
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
