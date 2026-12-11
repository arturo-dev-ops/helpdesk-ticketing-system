<x-layout.app
    title="Dashboard - HelpdeskPro.dev"
    description="Panel de control de HelpdeskPro.dev. Resumen de tickets, estadísticas y accesos rápidos."
    ogTitle="Dashboard - HelpdeskPro.dev"
    ogDescription="Panel de control del sistema de Helpdesk y Ticketing"
>
    <div class="w-full lg:max-w-6xl mx-auto px-4 py-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold">Dashboard</h1>
            <p class="text-[#706f6c] dark:text-[#A1A09A] mt-1">Bienvenido, {{ Auth::user()->name }}. Resumen de tu actividad.</p>
        </div>

        {{-- Stats cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <div class="bg-white dark:bg-[#161615] rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A] p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-[#706f6c] dark:text-[#A1A09A]">Mis tickets abiertos</p>
                        <p class="text-3xl font-bold text-[#1b1b18] dark:text-[#EDEDEC] mt-1">
                            {{ Auth::user()->tickets()->where('status', 'open')->count() }}
                        </p>
                    </div>
                    <div class="w-12 h-12 rounded-full bg-green-100 dark:bg-green-900 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-green-600 dark:text-green-400">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <polyline points="14 2 14 8 20 8"></polyline>
                            <line x1="16" y1="13" x2="8" y2="13"></line>
                            <line x1="16" y1="17" x2="8" y2="17"></line>
                            <polyline points="10 9 9 9 8 9"></polyline>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-[#161615] rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A] p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-[#706f6c] dark:text-[#A1A09A]">En progreso</p>
                        <p class="text-3xl font-bold text-[#1b1b18] dark:text-[#EDEDEC] mt-1">
                            {{ Auth::user()->tickets()->where('status', 'in_progress')->count() }}
                        </p>
                    </div>
                    <div class="w-12 h-12 rounded-full bg-blue-100 dark:bg-blue-900 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-blue-600 dark:text-blue-400">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16 14"></polyline>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-[#161615] rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A] p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-[#706f6c] dark:text-[#A1A09A]">Pendientes</p>
                        <p class="text-3xl font-bold text-[#1b1b18] dark:text-[#EDEDEC] mt-1">
                            {{ Auth::user()->tickets()->where('status', 'pending')->count() }}
                        </p>
                    </div>
                    <div class="w-12 h-12 rounded-full bg-yellow-100 dark:bg-yellow-900 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-yellow-600 dark:text-yellow-400">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16 14"></polyline>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-[#161615] rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A] p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-[#706f6c] dark:text-[#A1A09A]">Cerrados este mes</p>
                        <p class="text-3xl font-bold text-[#1b1b18] dark:text-[#EDEDEC] mt-1">
                            {{ Auth::user()->tickets()->where('status', 'closed')->whereMonth('closed_at', now()->month)->count() }}
                        </p>
                    </div>
                    <div class="w-12 h-12 rounded-full bg-gray-100 dark:bg-gray-700 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gray-600 dark:text-gray-400">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        {{-- Accesos rápidos --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
            <a href="{{ route('tickets.create') }}" class="bg-white dark:bg-[#161615] rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A] p-6 hover:border-[#f53003] dark:hover:border-[#FF4433] transition-colors">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-red-100 dark:bg-red-900 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-red-600 dark:text-red-400">
                            <line x1="12" y1="5" x2="12" y2="19"></line>
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-[#1b1b18] dark:text-[#EDEDEC]">Crear Ticket</h3>
                        <p class="text-sm text-[#706f6c] dark:text-[#A1A09A]">Reporta una nueva incidencia</p>
                    </div>
                </div>
            </a>

            <a href="{{ route('tickets.index', ['status' => 'open']) }}" class="bg-white dark:bg-[#161615] rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A] p-6 hover:border-[#f53003] dark:hover:border-[#FF4433] transition-colors">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-green-100 dark:bg-green-900 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-green-600 dark:text-green-400">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <polyline points="14 2 14 8 20 8"></polyline>
                            <line x1="16" y1="13" x2="8" y2="13"></line>
                            <line x1="16" y1="17" x2="8" y2="17"></line>
                            <polyline points="10 9 9 9 8 9"></polyline>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-[#1b1b18] dark:text-[#EDEDEC]">Mis Tickets Abiertos</h3>
                        <p class="text-sm text-[#706f6c] dark:text-[#A1A09A]">Ver y gestionar incidencias activas</p>
                    </div>
                </div>
            </a>

            <a href="{{ route('profile.edit') }}" class="bg-white dark:bg-[#161615] rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A] p-6 hover:border-[#f53003] dark:hover:border-[#FF4433] transition-colors">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-blue-100 dark:bg-blue-900 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-blue-600 dark:text-blue-400">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-[#1b1b18] dark:text-[#EDEDEC]">Mi Perfil</h3>
                        <p class="text-sm text-[#706f6c] dark:text-[#A1A09A]">Actualiza tus datos y contraseña</p>
                    </div>
                </div>
            </a>
        </div>

        {{-- Tickets recientes --}}
        <div class="bg-white dark:bg-[#161615] rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A] overflow-hidden">
            <div class="px-6 py-4 border-b border-[#e3e3e0] dark:border-[#3E3E3A] flex items-center justify-between">
                <h2 class="font-semibold text-[#1b1b18] dark:text-[#EDEDEC]">Mis últimos tickets</h2>
                <a href="{{ route('tickets.index') }}" class="text-sm text-[#f53003] dark:text-[#FF4433] hover:underline">Ver todos →</a>
            </div>
            @if (Auth::user()->tickets()->count() === 0)
                <div class="p-12 text-center text-[#706f6c] dark:text-[#A1A09A]">
                    <p>No tienes tickets aún.</p>
                    <a href="{{ route('tickets.create') }}" class="inline-flex items-center gap-2 mt-4 px-5 py-2.5 bg-[#1b1b18] dark:bg-white text-white dark:text-[#1b1b18] rounded-sm font-medium hover:opacity-90 transition-opacity">
                        Crear mi primer ticket
                    </a>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 dark:bg-gray-800">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Ticket</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Estado</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Prioridad</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Actualizado</th>
                                <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Acción</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#e3e3e0] dark:divide-[#3E3E3A]">
                            @foreach (Auth::user()->tickets()->latest()->take(5)->get() as $ticket)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-800">
                                    <td class="px-6 py-4">
                                        <a href="{{ route('tickets.show', $ticket) }}" class="font-medium text-[#f53003] dark:text-[#FF4433] hover:underline">#{{ $ticket->id }}</a>
                                        <p class="text-sm text-[#1b1b18] dark:text-[#EDEDEC] truncate max-w-xs">{{ $ticket->title }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                            @php
                                                switch($ticket->status) {
                                                    case 'open': echo 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200'; break;
                                                    case 'in_progress': echo 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200'; break;
                                                    case 'pending': echo 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200'; break;
                                                    case 'closed': echo 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200'; break;
                                                }
                                            @endphp
                                        ">
                                            {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                            @php
                                                switch($ticket->priority) {
                                                    case 'critical': echo 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200'; break;
                                                    case 'high': echo 'bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-200'; break;
                                                    case 'medium': echo 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200'; break;
                                                    case 'low': echo 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200'; break;
                                                }
                                            @endphp
                                        ">
                                            {{ ucfirst($ticket->priority) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-[#706f6c] dark:text-[#A1A09A]">{{ $ticket->updated_at->diffForHumans() }}</td>
                                    <td class="px-6 py-4 text-right">
                                        <a href="{{ route('tickets.show', $ticket) }}" class="text-sm text-[#f53003] dark:text-[#FF4433] hover:underline">Ver</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</x-layout.app>