<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="index, follow">

    {{-- 1. FAVICON & APP ICONS --}}
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="icon" type="image/svg+xml" sizes="16x16" href="{{ asset('favicon-16.svg') }}">
    <link rel="icon" type="image/svg+xml" sizes="32x32" href="{{ asset('favicon-32.svg') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.svg') }}">
    <link rel="icon" type="image/svg+xml" sizes="192x192" href="{{ asset('android-chrome-192.svg') }}">
    <link rel="icon" type="image/svg+xml" sizes="512x512" href="{{ asset('android-chrome-512.svg') }}">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <meta name="theme-color" content="#1b1b18">

    {{-- 2. OPEN GRAPH --}}
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $ogTitle ?? config('app.name', 'HelpdeskPro.dev') }}">
    <meta property="og:description" content="{{ $ogDescription ?? 'Sistema profesional de Helpdesk y Ticketing para gestionar incidencias y soporte técnico.' }}">
    <meta property="og:url" content="{{ $ogUrl ?? request()->fullUrl() }}">
    <meta property="og:image" content="{{ $ogImage ?? asset('og-image.svg') }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $ogTitle ?? config('app.name', 'HelpdeskPro.dev') }}">
    <meta name="twitter:description" content="{{ $ogDescription ?? 'Sistema profesional de Helpdesk y Ticketing para gestionar incidencias y soporte técnico.' }}">
    <meta name="twitter:image" content="{{ $ogImage ?? asset('og-image.svg') }}">

    {{-- 7. CANONICAL URL --}}
    <link rel="canonical" href="{{ $canonical ?? request()->fullUrl() }}">

    {{-- 8. TITLE & META DESCRIPTION --}}
    <title>{{ $title ?? config('app.name', 'HelpdeskPro.dev') }}</title>
    <meta name="description" content="{{ $description ?? 'Sistema profesional de Helpdesk y Ticketing para gestionar incidencias y soporte técnico.' }}">

    {{-- Fonts & Styles --}}
    @fonts
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <style>
            /* Tailwind CSS v4 - se inyecta vía @vite en producción */
        </style>
    @endif

    {{-- Preload LCP image (hero) --}}
    @if(isset($lcpImage))
        <link rel="preload" as="image" href="{{ asset($lcpImage) }}" type="image/svg+xml">
    @endif
</head>
<body class="bg-surface-light dark:bg-surface-dark text-neutral-900 dark:text-neutral-100 antialiased min-h-screen">
    {{-- 11. BOTÓN CONTACTO / WHATSAPP FLOTANTE --}}
    <a href="https://wa.me/34674998617" target="_blank" rel="noopener noreferrer"
       class="fixed bottom-6 right-6 z-50 flex items-center justify-center w-14 h-14 rounded-2xl bg-gradient-to-br from-secondary-500 to-secondary-600 text-white shadow-glow-green hover:from-secondary-600 hover:to-secondary-700 transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-secondary-500 focus:ring-offset-2 animate-bounce-subtle"
       aria-label="Contactar por WhatsApp: +34 674 99 86 17"
       title="Contactar por WhatsApp">
        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
        </svg>
    </a>

    {{-- NAVEGACIÓN SUPERIOR (con logout) --}}
    @auth
    <header class="bg-white dark:bg-neutral-900 border-b border-neutral-200 dark:border-neutral-800 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-primary-500 to-accent-500 flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                            </svg>
                        </div>
                        <span class="text-xl font-bold text-neutral-900 dark:text-white">Helpdesk<span class="text-primary-500">Pro</span>.dev</span>
                    </a>
                </div>

                <div class="flex items-center gap-4">
                    <nav class="hidden md:flex items-center gap-6">
                        <a href="{{ route('tickets.index') }}" class="text-sm font-medium text-neutral-600 dark:text-neutral-300 hover:text-primary-600 dark:hover:text-primary-400 transition-colors">Tickets</a>
                        <a href="{{ route('tickets.create') }}" class="btn-primary btn-sm">Nuevo Ticket</a>
                    </nav>

                    <div class="flex items-center gap-3">
                        <span class="hidden sm:block text-sm text-neutral-600 dark:text-neutral-300">{{ Auth::user()->name }}</span>
                        
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn-ghost btn-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                </svg>
                                <span class="hidden sm:inline">Cerrar sesión</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </header>
    @endauth

    {{-- CONTENIDO PRINCIPAL --}}
    <main class="min-h-screen">
        {{ $slot }}
    </main>

    {{-- Scripts --}}
    @vite('resources/js/app.js')
</body>
</html>