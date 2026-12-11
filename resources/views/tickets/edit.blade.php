<x-layout.app
    title="Editar Ticket #{{ $ticket->id }} - HelpdeskPro.dev"
    description="Edita el ticket #{{ $ticket->id }}: {{ $ticket->title }} en HelpdeskPro.dev"
    ogTitle="Editar Ticket #{{ $ticket->id }}"
    ogDescription="Modificar incidencia o solicitud de soporte"
>
    <div class="w-full lg:max-w-2xl mx-auto px-4 py-8">
        <div class="mb-6">
            <a href="{{ route('tickets.show', $ticket) }}" class="inline-flex items-center gap-2 text-sm text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-white transition-colors mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="19" y1="12" x2="5" y2="12"></line>
                    <polyline points="12 19 5 12 12 5"></polyline>
                </svg>
                Volver al ticket
            </a>
            <h1 class="text-3xl font-bold">Editar Ticket #{{ $ticket->id }}</h1>
            <p class="text-[#706f6c] dark:text-[#A1A09A] mt-1">Modifica los detalles de la incidencia</p>
        </div>

        <form method="POST" action="{{ route('tickets.update', $ticket) }}" class="space-y-6 bg-white dark:bg-[#161615] p-6 rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A]">
            @csrf
            @method('PUT')

            <div>
                <label for="title" class="block text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC] mb-1">Título <span class="text-red-500">*</span></label>
                <input type="text" name="title" id="title" required
                    value="{{ old('title', $ticket->title) }}"
                    class="w-full px-4 py-2 border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-sm bg-white dark:bg-[#161615] text-[#1b1b18] dark:text-[#EDEDEC] placeholder-[#706f6c] dark:placeholder-[#A1A09A] focus:outline-none focus:border-[#f53003] dark:focus:border-[#FF4433]">
                @error('title')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC] mb-1">Descripción <span class="text-red-500">*</span></label>
                <textarea name="description" id="description" rows="6" required
                    class="w-full px-4 py-2 border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-sm bg-white dark:bg-[#161615] text-[#1b1b18] dark:text-[#EDEDEC] placeholder-[#706f6c] dark:placeholder-[#A1A09A] focus:outline-none focus:border-[#f53003] dark:focus:border-[#FF4433] resize-y font-mono text-sm">{{ old('description', $ticket->description) }}</textarea>
                @error('description')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="status" class="block text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC] mb-1">Estado <span class="text-red-500">*</span></label>
                    <select name="status" id="status" required
                        class="w-full px-4 py-2 border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-sm bg-white dark:bg-[#161615] text-[#1b1b18] dark:text-[#EDEDEC] focus:outline-none focus:border-[#f53003] dark:focus:border-[#FF4433]">
                        <option value="open" {{ old('status', $ticket->status) === 'open' ? 'selected' : '' }}>Abierto</option>
                        <option value="in_progress" {{ old('status', $ticket->status) === 'in_progress' ? 'selected' : '' }}>En progreso</option>
                        <option value="pending" {{ old('status', $ticket->status) === 'pending' ? 'selected' : '' }}>Pendiente</option>
                        <option value="closed" {{ old('status', $ticket->status) === 'closed' ? 'selected' : '' }}>Cerrado</option>
                    </select>
                    @error('status')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="priority" class="block text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC] mb-1">Prioridad <span class="text-red-500">*</span></label>
                    <select name="priority" id="priority" required
                        class="w-full px-4 py-2 border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-sm bg-white dark:bg-[#161615] text-[#1b1b18] dark:text-[#EDEDEC] focus:outline-none focus:border-[#f53003] dark:focus:border-[#FF4433]">
                        <option value="low" {{ old('priority', $ticket->priority) === 'low' ? 'selected' : '' }}>Baja</option>
                        <option value="medium" {{ old('priority', $ticket->priority) === 'medium' ? 'selected' : '' }}>Media</option>
                        <option value="high" {{ old('priority', $ticket->priority) === 'high' ? 'selected' : '' }}>Alta</option>
                        <option value="critical" {{ old('priority', $ticket->priority) === 'critical' ? 'selected' : '' }}>Crítica</option>
                    </select>
                    @error('priority')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="category" class="block text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC] mb-1">Categoría</label>
                    <select name="category" id="category"
                        class="w-full px-4 py-2 border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-sm bg-white dark:bg-[#161615] text-[#1b1b18] dark:text-[#EDEDEC] focus:outline-none focus:border-[#f53003] dark:focus:border-[#FF4433]">
                        <option value="">Selecciona categoría</option>
                        <option value="hardware" {{ old('category', $ticket->category) === 'hardware' ? 'selected' : '' }}>Hardware</option>
                        <option value="software" {{ old('category', $ticket->category) === 'software' ? 'selected' : '' }}>Software</option>
                        <option value="network" {{ old('category', $ticket->category) === 'network' ? 'selected' : '' }}>Red / VPN</option>
                        <option value="access" {{ old('category', $ticket->category) === 'access' ? 'selected' : '' }}>Accesos / Permisos</option>
                        <option value="email" {{ old('category', $ticket->category) === 'email' ? 'selected' : '' }}>Correo electrónico</option>
                        <option value="security" {{ old('category', $ticket->category) === 'security' ? 'selected' : '' }}>Seguridad</option>
                        <option value="other" {{ old('category', $ticket->category) === 'other' ? 'selected' : '' }}>Otro</option>
                    </select>
                </div>

                <div>
                    <label for="assigned_to" class="block text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC] mb-1">Asignado a</label>
                    <select name="assigned_to" id="assigned_to"
                        class="w-full px-4 py-2 border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-sm bg-white dark:bg-[#161615] text-[#1b1b18] dark:text-[#EDEDEC] focus:outline-none focus:border-[#f53003] dark:focus:border-[#FF4433]">
                        <option value="">Sin asignar</option>
                        @foreach (\App\Models\User::where('id', '!=', $ticket->user_id)->get() as $user)
                            <option value="{{ $user->id }}" {{ old('assigned_to', $ticket->assigned_to) == $user->id ? 'selected' : '' }}>
                                {{ $user->name }} ({{ $user->email }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="pt-4 border-t border-[#e3e3e0] dark:border-[#3E3E3A] flex flex-col sm:flex-row gap-4 justify-end">
                <a href="{{ route('tickets.show', $ticket) }}"
                    class="px-5 py-2.5 border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-sm text-[#706f6c] dark:text-[#A1A09A] hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">
                    Cancelar
                </a>
                <button type="submit"
                    class="px-5 py-2.5 bg-[#1b1b18] dark:bg-white text-white dark:text-[#1b1b18] rounded-sm font-medium hover:opacity-90 transition-opacity">
                    Guardar Cambios
                </button>
            </div>
        </form>
    </div>
</x-layout.app>