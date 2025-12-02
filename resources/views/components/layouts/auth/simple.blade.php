<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ $title ?? 'Panel de Stock' }}</title>
        
        <!-- Favicon -->
        <link rel="icon" type="image/png" href="{{ asset('images/logo-removebg-preview.png') }}">
        
        <!-- Tailwind CSS -->
        <script src="https://cdn.tailwindcss.com"></script>
        
        <!-- Vite Assets -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <!-- Livewire Styles -->
        @livewireStyles
    </head>
    <body class="min-h-screen bg-white">
        <div class="min-h-screen flex flex-col items-center justify-center p-4">
            <!-- Logo Section -->
            <div class="mb-6 text-center">
                <img src="{{ asset('images/logo-removebg-preview.png') }}" alt="SIGC Logo" class="mx-auto mb-2" style="width: 200px; height: 100px;">
            </div>

            <!-- Auth Card -->
            <div class="w-full max-w-sm">
                <div class="bg-white rounded-lg shadow-2xl drop-shadow-xl overflow-hidden" style="box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25), 0 0 0 1px rgba(0, 0, 0, 0.05);">
                    <div class="p-6">
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>
        @fluxScripts
        @livewireScripts
    </body>
</html>
