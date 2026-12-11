<x-layout.app
    title="{{ $title ?? config('app.name', 'HelpdeskPro.dev') }}"
    description="{{ $description ?? 'Sistema profesional de Helpdesk y Ticketing para gestionar incidencias y soporte técnico.' }}"
    ogTitle="{{ $ogTitle ?? config('app.name', 'HelpdeskPro.dev') }}"
    ogDescription="{{ $ogDescription ?? 'Sistema profesional de Helpdesk y Ticketing para gestionar incidencias y soporte técnico.' }}"
    ogImage="{{ $ogImage ?? asset('og-image.svg') }}"
    canonical="{{ $canonical ?? request()->fullUrl() }}"
>
    {{-- Header slot para compatibilidad con Breeze --}}
    @isset($header)
        <header class="bg-white dark:bg-neutral-900 border-b border-neutral-200 dark:border-neutral-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <div class="flex">
                            {{ $header }}
                        </div>
                    </div>
                </div>
            </div>
        </header>
    @endisset

    <main class="min-h-screen">
        {{ $slot }}
    </main>
</x-layout.app>