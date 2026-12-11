<x-layout.app
    title="HelpdeskPro.dev - Sistema de Helpdesk y Ticketing Profesional"
    description="Gestiona incidencias, tickets y soporte técnico con HelpdeskPro.dev. Sistema profesional para equipos de IT y atención al cliente."
    ogTitle="HelpdeskPro.dev - Helpdesk & Ticketing System"
    ogDescription="Sistema profesional de Helpdesk y Ticketing para gestionar incidencias y soporte técnico de forma eficiente."
    ogImage="og-image.svg"
    lcpImage="og-image.svg"
    canonical="{{ url('/') }}"
>
    {{-- Header / Nav --}}
    <header class="w-full lg:max-w-6xl mx-auto px-4 py-4 not-has-[nav]:hidden">
        @if (Route::has('login'))
            <nav class="flex items-center justify-end gap-3">
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn-primary btn-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn-ghost btn-sm">
                        Iniciar sesión
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn-primary btn-sm">
                            Registrarse
                        </a>
                    @endif
                @endauth
            </nav>
        @endif
    </header>

    {{-- Hero Section --}}
    <main class="w-full lg:max-w-6xl mx-auto px-4 py-12 lg:py-20">
        <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">
            {{-- Content Side --}}
            <div class="text-center lg:text-left animate-slide-up">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-300 text-sm font-medium mb-6 border border-primary-200 dark:border-primary-800">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-primary-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-primary-500"></span>
                    </span>
                    Nuevo: Sistema de Tickets v{{ app()->version() }}
                </div>

                <h1 class="text-4xl lg:text-5xl xl:text-6xl font-bold tracking-tight text-neutral-900 dark:text-white mb-6">
                    Helpdesk<span class="text-primary-500">Pro</span>.dev
                </h1>
                <p class="text-lg lg:text-xl text-neutral-600 dark:text-neutral-300 mb-8 max-w-xl">
                    Sistema profesional de <strong>Helpdesk y Ticketing</strong> para gestionar incidencias, solicitudes y soporte técnico de forma eficiente. Diseñado para equipos de IT modernos.
                </p>

                <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start mb-10">
                    <a href="{{ route('login') }}" class="btn-primary btn-lg w-full sm:w-auto">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                        </svg>
                        Acceder al Panel
                    </a>
                    <a href="{{ route('tickets.create') }}" class="btn-outline btn-lg w-full sm:w-auto">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        Crear Ticket Demo
                    </a>
                </div>

                {{-- Stats Bar --}}
                <div class="grid grid-cols-3 gap-6 pt-8 border-t border-neutral-200 dark:border-neutral-800">
                    <div>
                        <p class="text-3xl font-bold bg-gradient-to-r from-primary-500 to-accent-500 bg-clip-text text-transparent">99.9%</p>
                        <p class="text-sm text-neutral-500 dark:text-neutral-400 mt-1">Uptime SLA</p>
                    </div>
                    <div class="border-l border-neutral-200 dark:border-neutral-800 pl-6">
                        <p class="text-3xl font-bold bg-gradient-to-r from-secondary-500 to-info-500 bg-clip-text text-transparent">&lt; 2h</p>
                        <p class="text-sm text-neutral-500 dark:text-neutral-400 mt-1">Tiempo respuesta</p>
                    </div>
                    <div class="border-l border-neutral-200 dark:border-neutral-800 pl-6">
                        <p class="text-3xl font-bold bg-gradient-to-r from-warning-500 to-primary-500 bg-clip-text text-transparent">24/7</p>
                        <p class="text-sm text-neutral-500 dark:text-neutral-400 mt-1">Soporte activo</p>
                    </div>
                </div>
            </div>

            {{-- Visual Side --}}
            <div class="relative lg:order-first animate-fade-in">
                <div class="relative">
                    {{-- Floating gradient blobs --}}
                    <div class="absolute -top-20 -right-20 w-72 h-72 bg-gradient-to-br from-primary-200/50 to-accent-200/50 rounded-full blur-3xl animate-pulse-soft"></div>
                    <div class="absolute -bottom-20 -left-20 w-72 h-72 bg-gradient-to-br from-secondary-200/50 to-info-200/50 rounded-full blur-3xl animate-pulse-soft" style="animation-delay: 1s;"></div>

                    {{-- Main Card --}}
                    <div class="card relative overflow-hidden border-primary-200/50 dark:border-primary-800/50 shadow-elevated">
                        <div class="absolute inset-0 bg-gradient-to-br from-primary-500/5 via-transparent to-accent-500/5"></div>
                        <div class="relative p-8">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-primary-500 to-accent-500 flex items-center justify-center shadow-glow">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-neutral-500 dark:text-neutral-400">HelpdeskPro.dev</p>
                                    <p class="text-xs text-neutral-400 dark:text-neutral-500">Dashboard en vivo</p>
                                </div>
                            </div>

                            {{-- Mock Tickets --}}
                            <div class="space-y-3">
                                @foreach([
                                    ['id' => '#HDK-2024-001', 'title' => 'VPN no conecta desde remoto', 'priority' => 'critical', 'status' => 'open', 'assignee' => 'M. García'],
                                    ['id' => '#HDK-2024-002', 'title' => 'Impresora 3ª planta atascada', 'priority' => 'high', 'status' => 'in_progress', 'assignee' => 'J. López'],
                                    ['id' => '#HDK-2024-003', 'title' => 'Solicitud Adobe Creative Cloud', 'priority' => 'medium', 'status' => 'pending', 'assignee' => 'A. Ruiz'],
                                    ['id' => '#HDK-2024-004', 'title' => 'Actualización Windows 11', 'priority' => 'low', 'status' => 'closed', 'assignee' => 'Sistema'],
                                ] as $ticket)
                                    <div class="flex items-center justify-between p-3 bg-neutral-50 dark:bg-neutral-800/50 rounded-lg border border-neutral-200 dark:border-neutral-700 hover:border-primary-300 dark:hover:border-primary-700 transition-colors">
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center gap-2 mb-1">
                                                <span class="font-mono text-sm font-semibold text-primary-600 dark:text-primary-400">{{ $ticket['id'] }}</span>
                                                @php
                                                    $priorityClass = match($ticket['priority']) {
                                                        'critical' => 'priority-critical',
                                                        'high' => 'priority-high',
                                                        'medium' => 'priority-medium',
                                                        'low' => 'priority-low',
                                                    };
                                                    $statusClass = match($ticket['status']) {
                                                        'open' => 'status-open',
                                                        'in_progress' => 'status-in_progress',
                                                        'pending' => 'status-pending',
                                                        'closed' => 'status-closed',
                                                    };
                                                @endphp
                                                <span class="{{ $priorityClass }}">{{ ucfirst($ticket['priority']) }}</span>
                                                <span class="{{ $statusClass }}">{{ ucfirst(str_replace('_', ' ', $ticket['status'])) }}</span>
                                            </div>
                                            <p class="text-sm text-neutral-700 dark:text-neutral-300 truncate">{{ $ticket['title'] }}</p>
                                        </div>
                                        <div class="text-right ml-4">
                                            <p class="text-xs text-neutral-500 dark:text-neutral-400">{{ $ticket['assignee'] }}</p>
                                            <div class="w-2 h-2 rounded-full mt-1 ml-auto
                                                @if($ticket['status'] === 'open') bg-primary-500 @elseif($ticket['status'] === 'in_progress') bg-info-500 @elseif($ticket['status'] === 'pending') bg-warning-500 @else bg-neutral-400 @endif
                                            "></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            {{-- Footer stats --}}
                            <div class="mt-6 pt-4 border-t border-neutral-200 dark:border-neutral-800 flex items-center justify-between text-sm">
                                <span class="text-neutral-500 dark:text-neutral-400">12 tickets hoy</span>
                                <a href="{{ route('tickets.index') }}" class="text-primary-600 dark:text-primary-400 hover:underline font-medium flex items-center gap-1">
                                    Ver todos
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Features Grid --}}
        <section class="mt-20 lg:mt-28 animate-slide-up">
            <div class="text-center mb-12">
                <h2 class="text-3xl lg:text-4xl font-bold text-neutral-900 dark:text-white mb-4">
                    Todo lo que necesitas para <span class="text-primary-500">soporte excelente</span>
                </h2>
                <p class="text-lg text-neutral-600 dark:text-neutral-300 max-w-2xl mx-auto">
                    Funcionalidades diseñadas para resolver incidencias rápido y mantener a tu equipo productivo.
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach([
                    ['icon' => 'ticket', 'title' => 'Gestión de Tickets', 'desc' => 'Crea, asigna, prioriza y da seguimiento a cada incidencia con flujo de trabajo personalizable.', 'color' => 'primary'],
                    ['icon' => 'users', 'title' => 'Portal Cliente', 'desc' => 'Tus usuarios envían y consultan tickets sin salir de su email. Experiencia sin fricción.', 'color' => 'secondary'],
                    ['icon' => 'clock', 'title' => 'SLA y Métricas', 'desc' => 'Define acuerdos de nivel de servicio, alertas automáticas y reportes en tiempo real.', 'color' => 'accent'],
                    ['icon' => 'shield', 'title' => 'Seguridad Total', 'desc' => 'Autenticación 2FA, roles granulares, auditoría completa y cifrado en reposo y tránsito.', 'color' => 'info'],
                ] as $feature)
                    <div class="card p-6 hover:shadow-elevated transition-all duration-300 border-{{ $feature['color'] }}-200/50 dark:border-{{ $feature['color'] }}-800/50 group">
                        <div class="w-12 h-12 rounded-xl bg-{{ $feature['color'] }}-100 dark:bg-{{ $feature['color'] }}-900/30 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                            @switch($feature['icon'])
                                @case('ticket')
                                    <svg class="w-6 h-6 text-{{ $feature['color'] }}-600 dark:text-{{ $feature['color'] }}-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                                    </svg>
                                    @break
                                @case('users')
                                    <svg class="w-6 h-6 text-{{ $feature['color'] }}-600 dark:text-{{ $feature['color'] }}-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                    </svg>
                                    @break
                                @case('clock')
                                    <svg class="w-6 h-6 text-{{ $feature['color'] }}-600 dark:text-{{ $feature['color'] }}-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    @break
                                @case('shield')
                                    <svg class="w-6 h-6 text-{{ $feature['color'] }}-600 dark:text-{{ $feature['color'] }}-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                    </svg>
                                    @break
                            @endswitch
                        </div>
                        <h3 class="text-lg font-semibold text-neutral-900 dark:text-white mb-2">{{ $feature['title'] }}</h3>
                        <p class="text-neutral-600 dark:text-neutral-300">{{ $feature['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- CTA Section --}}
        <section class="mt-20 lg:mt-28 animate-slide-up">
            <div class="card relative overflow-hidden bg-gradient-to-r from-primary-600 via-primary-700 to-accent-700 text-white border-0 shadow-glow">
                <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width%3D%2260%22 height%3D%2260%22 viewBox%3D%220 0 60 60%22 xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3Cpath d%3D%22M30 0L60 30L30 60L0 30Z%22 fill%3D%22%23ffffff%22 fill-opacity%3D%220.03%22%2F%3E%3C%2Fsvg%3E')] opacity-50"></div>
                <div class="relative p-8 lg:p-12 text-center lg:text-left max-w-3xl mx-auto">
                    <h2 class="text-3xl lg:text-4xl font-bold mb-4">¿Listo para transformar tu soporte?</h2>
                    <p class="text-lg text-primary-100 mb-8">Únete a equipos que ya resolvieron más de 10,000 tickets con HelpdeskPro.dev. Gratis para empezar.</p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                        <a href="{{ route('register') }}" class="btn bg-white text-primary-600 hover:bg-primary-50 px-8 py-3 text-lg font-semibold shadow-lg hover:shadow-xl transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                            </svg>
                            Crear cuenta gratis
                        </a>
                        <a href="{{ route('login') }}" class="btn btn-outline border-white text-white hover:bg-white/10 px-8 py-3 text-lg font-semibold">
                            Ver demo en vivo
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    {{-- Footer --}}
    <footer class="w-full lg:max-w-6xl mx-auto px-4 py-12 mt-20 border-t border-neutral-200 dark:border-neutral-800">
        <div class="grid md:grid-cols-4 gap-8 mb-8">
            <div class="md:col-span-2">
                <div class="flex items-center gap-2 mb-4">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-primary-500 to-accent-500 flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                        </svg>
                    </div>
                    <span class="text-xl font-bold text-neutral-900 dark:text-white">Helpdesk<span class="text-primary-500">Pro</span>.dev</span>
                </div>
                <p class="text-neutral-600 dark:text-neutral-400 max-w-md">
                    Sistema profesional de Helpdesk y Ticketing para equipos de IT modernos. Simplifica la gestión de incidencias y mejora la experiencia de soporte.
                </p>
            </div>
            <div>
                <h4 class="font-semibold text-neutral-900 dark:text-white mb-4">Legal</h4>
                <nav class="space-y-2">
                    <a href="{{ route('legal.aviso') }}" class="text-sm text-neutral-600 dark:text-neutral-400 hover:text-primary-600 dark:hover:text-primary-400 transition-colors">Aviso Legal</a>
                    <a href="{{ route('legal.privacidad') }}" class="text-sm text-neutral-600 dark:text-neutral-400 hover:text-primary-600 dark:hover:text-primary-400 transition-colors">Política de Privacidad</a>
                    <a href="{{ route('legal.cookies') }}" class="text-sm text-neutral-600 dark:text-neutral-400 hover:text-primary-600 dark:hover:text-primary-400 transition-colors">Política de Cookies</a>
                </nav>
            </div>
            <div>
                <h4 class="font-semibold text-neutral-900 dark:text-white mb-4">Contacto</h4>
                <address class="text-sm text-neutral-600 dark:text-neutral-400 not-italic space-y-2">
                    <p>📞 +34 674 99 86 17</p>
                    <p>✉️ <a href="mailto:arturojimenezaparicio@gmail.com" class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors">arturojimenezaparicio@gmail.com</a></p>
                    <p>🌐 <a href="https://github.com/arturo-dev-ops" target="_blank" rel="noopener" class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors">GitHub</a></p>
                </address>
            </div>
        </div>
        <div class="pt-8 border-t border-neutral-200 dark:border-neutral-800 flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-sm text-neutral-500 dark:text-neutral-400">
                &copy; {{ date('Y') }} HelpdeskPro.dev. Todos los derechos reservados.
            </p>
            <p class="text-sm text-neutral-500 dark:text-neutral-400">
                Desarrollado por <a href="https://github.com/arturo-dev-ops" target="_blank" rel="noopener" class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors font-medium">Arturo Jiménez Aparicio</a>
            </p>
        </div>
    </footer>
</x-layout.app>