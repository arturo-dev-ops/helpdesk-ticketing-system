<x-layout.app
    title="{{ config('app.name', 'HelpdeskPro.dev') }}"
    description="{{ 'Sistema profesional de Helpdesk y Ticketing para gestionar incidencias y soporte técnico.' }}"
    ogTitle="{{ config('app.name', 'HelpdeskPro.dev') }}"
    ogDescription="{{ 'Sistema profesional de Helpdesk y Ticketing para gestionar incidencias y soporte técnico.' }}"
    ogImage="{{ asset('og-image.svg') }}"
    canonical="{{ request()->fullUrl() }}"
>
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-neutral-100 dark:bg-neutral-900">
        <div>
            <a href="/" class="block mx-auto">
                <svg class="w-20 h-20 fill-current text-primary-500 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                </svg>
            </a>
        </div>

        <div class="w-full sm:max-w-md mt-6 px-6 py-8 bg-white dark:bg-neutral-800 shadow-xl rounded-xl">
            {{ $slot }}
        </div>
    </div>
</x-layout.app>