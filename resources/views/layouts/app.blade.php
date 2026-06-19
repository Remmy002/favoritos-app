<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{-- Mensajes flash --}}
                @if (session('success'))
                    <div style="max-width: 600px; margin: 20px auto; padding: 14px 20px; background-color: #d1fae5; border: 1px solid #34d399; color: #065f46; border-radius: 8px; text-align: center; font-weight: 600; font-size: 15px;">
                        ✅ {{ session('success') }}
                    </div>
                @endif

                @if (session('warning'))
                    <div style="max-width: 600px; margin: 20px auto; padding: 14px 20px; background-color: #fef3c7; border: 1px solid #f59e0b; color: #92400e; border-radius: 8px; text-align: center; font-weight: 600; font-size: 15px;">
                        ⚠️ {{ session('warning') }}
                    </div>
                @endif

                @if (session('danger'))
                    <div style="max-width: 600px; margin: 20px auto; padding: 14px 20px; background-color: #fee2e2; border: 1px solid #f87171; color: #991b1b; border-radius: 8px; text-align: center; font-weight: 600; font-size: 15px;">
                        🗑️ {{ session('danger') }}
                    </div>
                @endif
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
