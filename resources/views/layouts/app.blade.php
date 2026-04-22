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
        <style>
            /* Silhouette background: uses image at /images/sipdigi-silhouette.png */
            .app-bg::before {
                content: "";
                position: absolute;
                inset: 0; /* top:0; right:0; bottom:0; left:0 */
                width: 100%;
                height: 100%;
                background-image: url('/images/sipdigi-silhouette.png');
                background-repeat: no-repeat;
                background-position: center center;
                background-size: cover; /* make it fill the container */
                filter: grayscale(100%);
                opacity: 0.08;
                pointer-events: none;
                z-index: 0;
            }
            @media (max-width: 640px) {
                .app-bg::before { display: none; }
            }
        </style>
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen flex bg-gradient-to-br from-blue-200 via-blue-300 to-blue-400 relative overflow-hidden app-bg">
            @include('layouts.navigation')
            <main class="flex-1 w-full min-h-screen p-8 ml-80 relative z-10">
                @isset($header)
                    <header class="bg-white shadow gold-border lux-shadow mb-6" style="border-bottom-width:4px;">
                        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                            <span class="gold-text text-2xl font-bold tracking-wide">{{ $header }}</span>
                        </div>
                    </header>
                @endisset
                <div class="w-full">
                    @if(isset($slot))
                        {{ $slot }}
                    @else
                        @yield('content')
                    @endif
                </div>
            </main>
        </div>
        @stack('scripts')
    </body>
</html>
