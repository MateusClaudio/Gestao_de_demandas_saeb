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
        <div class="d-flex flex-column align-items-center justify-content-center min-vh-100 py-4 px-3">
            <div class="mb-3">
                <a href="/">
                    <x-application-logo style="width: 4rem; height: 4rem;" class="text-secondary" />
                </a>
            </div>

            <div class="card shadow-sm border-0" style="width: 100%; max-width: 26rem;">
                <div class="card-body p-4">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
