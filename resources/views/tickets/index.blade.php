<x-layout.app
    title="Mis Tickets - HelpdeskPro.dev"
    description="Listado de tickets de soporte técnico. Gestiona incidencias, solicitudes y seguimiento."
    ogTitle="Tickets - HelpdeskPro.dev"
    ogDescription="Panel de gestión de tickets de HelpdeskPro.dev"
>
    <div class="w-full lg:max-w-6xl mx-auto px-4 py-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-3xl font-bold">Tickets</h1>
                <p class="text-[#706f6c] dark:text-[#A1A09A]">Gestiona y da seguimiento a tus incidencias y solicitudes</p>
            </div>
            <a href="{{ route('tickets.create') }}"
                class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#1b1b18] dark:bg-white text-white dark:text-[#1b1b18] rounded-sm font-medium hover:opacity-90 transition-opacity whitespace-nowrap">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
                Nuevo Ticket
            </a>
        </div>

        {{-- Filtros --}}
        <form method="GET" class="mb-6 flex flex-col sm:flex-row gap-4">
            <div class="flex-1">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Buscar por título o descripción..."
                    class="w-full px-4 py-2 border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-sm bg-white dark:bg-[#161615] text-[#1b1b18] dark:text-[#EDEDEC] placeholder-[#706f6c] dark:placeholder-[#A1A09A] focus:outline-none focus:border-[#f53003] dark:focus:border-[#FF4433]">
            </div>
            <select name="status" class="px-4 py-2 border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-sm bg-white dark:bg-[#161615] text-[#1b1b18] dark:text-[#EDEDEC] focus:outline-none focus:border-[#f53003] dark:focus:border-[#FF4433]">
                <option value="">Todos los estados</option>
                <option value="open" {{ request('status') === 'open' ? 'selected' : '' }}>Abiertos</option>
                <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>En progreso</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pendientes</option>
                <option value="closed" {{ request('status') === 'closed' ? 'selected' : '' }}>Cerrados</option>
            </select>
            <select name="priority" class="px-4 py-2 border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-sm bg-white dark:bg-[#161615] text-[#1b1b18] dark:text-[#EDEDEC] focus:outline-none focus:border-[#f53003] dark:focus:border-[#FF4433]">
                <option value="">Todas las prioridades</option>
                <option value="critical" {{ request('priority') === 'critical' ? 'selected' : '' }}>Crítica</option>
                <option value="high" {{ request('priority') === 'high' ? 'selected' : '' }}>Alta</option>
                <option value="medium" {{ request('priority') === 'medium' ? 'selected' : '' }}>Media</option>
                <option value="low" {{ request('priority') === 'low' ? 'selected' : '' }}>Baja</option>
            </select>
            @php
                $hasFilter = request()->filled('search') || request()->filled('status') || request()->filled('priority');
            @endphp
            <button type="submit" class="px-4 py-2 bg-[#f53003] text-white rounded-sm hover:opacity-90 transition-opacity whitespace-nowrap">
                {{ $hasFilter ? 'Filtro aplicado' : 'Aplicar filtro' }}
            </button>
            <a href="{{ route('tickets.index') }}" class="px-4 py-2 border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-sm text-[#706f6c] dark:text-[#A1A09A] hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors whitespace-nowrap">
                Limpiar filtros
            </a>
        </form>

        {{-- Tabla de tickets --}}
        <div class="overflow-x-auto rounded-sm border border-[#e3e3e0] dark:border-[#3E3E3A] bg-white dark:bg-[#161615]">
            @if ($tickets->isEmpty())
                <div class="p-12 text-center text-[#706f6c] dark:text-[#A1A09A]">
                    <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="mx-auto mb-4 opacity-50">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                        <line x1="16" y1="13" x2="8" y2="13"></line>
                        <line x1="16" y1="17" x2="8" y2="17"></line>
                        <polyline points="10 9 9 9 8 9"></polyline>
                    </svg>
                    <p class="text-lg">No hay tickets</p>
                    <p class="mt-1">Empieza creando tu primer ticket de soporte.</p>
                    <a href="{{ route('tickets.create') }}" class="inline-flex items-center gap-2 mt-4 px-5 py-2.5 bg-[#1b1b18] dark:bg-white text-white dark:text-[#1b1b18] rounded-sm font-medium hover:opacity-90 transition-opacity">
                        Crear Ticket
                    </a>
                </div>
            @else
                <table class="w-full">
                    <thead class="bg-gray-50 dark:bg-gray-800">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Ticket</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Estado</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Prioridad</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Categoría</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Asignado</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Creado</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#e3e3e0] dark:divide-[#3E3E3A]">
                        @foreach ($tickets as $ticket)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
                                <td class="px-4 py-4">
                                    <a href="{{ route('tickets.show', $ticket) }}" class="font-medium text-[#f53003] dark:text-[#FF4433] hover:underline">
                                        #{{ $ticket->id }}
                                    </a>
                                    <p class="text-sm text-[#1b1b18] dark:text-[#EDEDEC] mt-1 max-w-xs truncate">{{ $ticket->title }}</p>
                                </td>
                                <td class="px-4 py-4">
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
                                <td class="px-4 py-4">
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
                                <td class="px-4 py-4 text-sm text-[#706f6c] dark:text-[#A1A09A]">
                                    {{ $ticket->category ?: '—' }}
                                </td>
                                <td class="px-4 py-4 text-sm">
                                    @if ($ticket->assignee)
                                        {{ $ticket->assignee->name }}
                                    @else
                                        <span class="text-[#706f6c] dark:text-[#A1A09A]">Sin asignar</span>
                                    @endif
                                </td>
                                <td class="px-4 py-4 text-sm text-[#706f6c] dark:text-[#A1A09A]">
                                    {{ $ticket->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-4 py-4 text-right">
                                    <a href="{{ route('tickets.show', $ticket) }}"
                                        class="inline-flex items-center gap-1 px-3 py-1.5 text-sm font-medium text-[#f53003] dark:text-[#FF4433] border border-[#f53003] dark:border-[#FF4433] rounded-sm hover:bg-[#f53003] hover:text-white dark:hover:bg-[#FF4433] dark:hover:text-white transition-colors">
                                        Ver
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                {{-- Paginación --}}
                <div class="px-4 py-3 border-t border-[#e3e3e0] dark:border-[#3E3E3A]">
                    {{ $tickets->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layout.app>