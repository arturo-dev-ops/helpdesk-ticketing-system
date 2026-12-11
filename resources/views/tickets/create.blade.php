<x-layout.app
    title="Crear Ticket - HelpdeskPro.dev"
    description="Crea un nuevo ticket de soporte técnico en HelpdeskPro.dev"
    ogTitle="Nuevo Ticket - HelpdeskPro.dev"
    ogDescription="Crear una nueva incidencia o solicitud de soporte"
>
    <div class="w-full lg:max-w-2xl mx-auto px-4 py-8">
        <div class="mb-6">
            <a href="{{ route('tickets.index') }}" class="inline-flex items-center gap-2 text-sm text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-white transition-colors mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="19" y1="12" x2="5" y2="12"></line>
                    <polyline points="12 19 5 12 12 5"></polyline>
                </svg>
                Volver a tickets
            </a>
            <h1 class="text-3xl font-bold">Nuevo Ticket</h1>
            <p class="text-[#706f6c] dark:text-[#A1A09A] mt-1">Reporta una incidencia o solicita soporte técnico</p>
        </div>

        <form method="POST" action="{{ route('tickets.store') }}" class="space-y-6 bg-white dark:bg-[#161615] p-6 rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A]">
            @csrf

            <div>
                <label for="title" class="block text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC] mb-1">Título <span class="text-red-500">*</span></label>
                <input type="text" name="title" id="title" required
                    value="{{ old('title') }}"
                    class="w-full px-4 py-2 border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-sm bg-white dark:bg-[#161615] text-[#1b1b18] dark:text-[#EDEDEC] placeholder-[#706f6c] dark:placeholder-[#A1A09A] focus:outline-none focus:border-[#f53003] dark:focus:border-[#FF4433]"
                    placeholder="Describe brevemente el problema (ej: 'No puedo acceder al VPN')">
                @error('title')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC] mb-1">Descripción <span class="text-red-500">*</span></label>
                <textarea name="description" id="description" rows="6" required
                    class="w-full px-4 py-2 border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-sm bg-white dark:bg-[#161615] text-[#1b1b18] dark:text-[#EDEDEC] placeholder-[#706f6c] dark:placeholder-[#A1A09A] focus:outline-none focus:border-[#f53003] dark:focus:border-[#FF4433] resize-y font-mono text-sm"
                    placeholder="Describe el problema con detalle:
- Qué estabas haciendo cuando ocurrió
- Qué error aparece (copia el mensaje exacto)
- Qué has intentado para solucionarlo
- Capturas de pantalla si es posible">{{ old('description') }}</textarea>
                @error('description')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-xs text-[#706f6c] dark:text-[#A1A09A]">Incluye pasos para reproducir, mensajes de error exactos y qué has probado.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="priority" class="block text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC] mb-1">Prioridad <span class="text-red-500">*</span></label>
                    <select name="priority" id="priority" required
                        class="w-full px-4 py-2 border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-sm bg-white dark:bg-[#161615] text-[#1b1b18] dark:text-[#EDEDEC] focus:outline-none focus:border-[#f53003] dark:focus:border-[#FF4433]">
                        <option value="low" {{ old('priority') === 'low' ? 'selected' : '' }}>Baja - Consulta general, sin urgencia</option>
                        <option value="medium" {{ old('priority') !== 'low' && old('priority') !== 'high' && old('priority') !== 'critical' ? 'selected' : '' }}>Media - Afecta trabajo normal (por defecto)</option>
                        <option value="high" {{ old('priority') === 'high' ? 'selected' : '' }}>Alta - Bloquea tarea importante</option>
                        <option value="critical" {{ old('priority') === 'critical' ? 'selected' : '' }}>Crítica - Sistema caído, afecta a muchos usuarios</option>
                    </select>
                    @error('priority')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="category" class="block text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC] mb-1">Categoría</label>
                    <select name="category" id="category"
                        class="w-full px-4 py-2 border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-sm bg-white dark:bg-[#161615] text-[#1b1b18] dark:text-[#EDEDEC] focus:outline-none focus:border-[#f53003] dark:focus:border-[#FF4433]">
                        <option value="">Selecciona categoría</option>
                        <option value="hardware" {{ old('category') === 'hardware' ? 'selected' : '' }}>Hardware (PC, impresora, periféricos)</option>
                        <option value="software" {{ old('category') === 'software' ? 'selected' : '' }}>Software (apps, licencias, errores)</option>
                        <option value="network" {{ old('category') === 'network' ? 'selected' : '' }}>Red / VPN / Conectividad</option>
                        <option value="access" {{ old('category') === 'access' ? 'selected' : '' }}>Accesos / Permisos / Cuentas</option>
                        <option value="email" {{ old('category') === 'email' ? 'selected' : '' }}>Correo electrónico</option>
                        <option value="security" {{ old('category') === 'security' ? 'selected' : '' }}>Seguridad / Phishing / Antivirus</option>
                        <option value="other" {{ old('category') === 'other' ? 'selected' : '' }}>Otro</option>
                    </select>
                </div>
            </div>

            <div class="pt-4 border-t border-[#e3e3e0] dark:border-[#3E3E3A] flex flex-col sm:flex-row gap-4 justify-end">
                <a href="{{ route('tickets.index') }}"
                    class="px-5 py-2.5 border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-sm text-[#706f6c] dark:text-[#A1A09A] hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">
                    Cancelar
                </a>
                <button type="submit"
                    class="px-5 py-2.5 bg-[#1b1b18] dark:bg-white text-white dark:text-[#1b1b18] rounded-sm font-medium hover:opacity-90 transition-opacity">
                    Crear Ticket
                </button>
            </div>
        </form>
    </div>
</x-layout.app>