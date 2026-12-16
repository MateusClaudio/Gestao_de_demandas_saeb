<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" integrity="sha512-QeR2VH+lsBE5LSAe1Q5EnTBbe7XTBubt8dG93Y7gidSgdMCr8nVqKcfKAMyN96SV8KDbZVTDXChatu5G2KQGzg==" crossorigin="anonymous" referrerpolicy="no-referrer">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Guia de estudo - CTI') }}</title>

        <!-- Scripts -->
        @vite(['resources/css/app.scss','resources/js/app.js',])
    </head>
    <body class="bg-light">

        <div class="min-vh-100">
            {{-- Inclui o cabeçalho da página --}}
            {{-- @include('layouts.navigation') --}}

            <!-- Shell: moldura compartilhada por todas as paginas -->
            <div class="container_app py-0 d-flex">
                <x-sideBar />

                <main class="dashboard_content p-5">
                    @isset($header)
                        {{ $header }}
                    @endisset

                    {{ $slot }}
                </main>
            </div>
        </div>

        @stack('scripts')
    </body>
</html>
