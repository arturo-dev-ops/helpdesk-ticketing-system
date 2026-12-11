<x-layout.app
    title="Página no encontrada (404) - HelpdeskPro.dev"
    description="La página que buscas no existe o ha sido movida. HelpdeskPro.dev - Sistema de Helpdesk y Ticketing."
    ogTitle="404 - Página no encontrada"
    ogDescription="La página solicitada no existe. Vuelve al inicio de HelpdeskPro.dev."
>
    <main class="w-full lg:max-w-4xl max-w-[335px] mx-auto px-4 py-12 flex items-center justify-center min-h-[60vh]">
        <div class="text-center">
            <h1 class="text-9xl font-bold text-[#f53003] leading-none mb-4">404</h1>
            <h2 class="text-2xl font-semibold mb-4">Página no encontrada</h2>
            <p class="text-[#706f6c] mb-8 max-w-md mx-auto">
                Lo sentimos, la página que buscas no existe o ha sido movida. Puede que la URL sea incorrecta o el recurso haya sido eliminado.
            </p>

            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('home') }}" class="inline-block px-6 py-3 bg-[#1b1b18] text-white rounded-sm font-medium hover:opacity-90 transition-opacity">
                    Volver al inicio
                </a>
                @auth
                <a href="{{ route('tickets.index') }}" class="inline-block px-6 py-3 border border-[#1b1b18] text-[#1b1b18] rounded-sm font-medium hover:bg-gray-100 transition-colors">
                    Ver mis tickets
                </a>
                @else
                <a href="{{ route('login') }}" class="inline-block px-6 py-3 border border-[#1b1b18] text-[#1b1b18] rounded-sm font-medium hover:bg-gray-100 transition-colors">
                    Iniciar sesión
                </a>
                @endauth
            </div>

            <div class="mt-12 text-sm text-[#706f6c]">
                <p>¿Crees que esto es un error? <a href="mailto:arturojimenezaparicio@gmail.com" class="underline hover:text-[#1b1b18]">Contáctanos</a></p>
            </div>
        </div>
    </main>
</x-layout.app>