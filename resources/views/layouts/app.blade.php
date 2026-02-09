<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Carta Astral - Horóscopo')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Estilos compartidos --}}
    @include('partials.styles')

    {{-- Estilos adicionales por página --}}
    @stack('styles')
</head>
<body>
    {{-- Header opcional --}}
    @include('partials.header')

    {{-- Contenido principal --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer opcional --}}
    @include('partials.footer')

    {{-- Scripts adicionales por página --}}
    @stack('scripts')
</body>
</html>
