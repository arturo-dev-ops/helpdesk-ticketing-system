<x-layout.app
    title="Ticket #{{ $ticket->id }} - {{ $ticket->title }} - HelpdeskPro.dev"
    description="Detalle del ticket #{{ $ticket->id }}: {{ $ticket->title }}. Estado: {{ $ticket->status }}, Prioridad: {{ $ticket->priority }}"
    ogTitle="Ticket #{{ $ticket->id }} - {{ $ticket->title }}"
    ogDescription="Detalle del ticket de soporte en HelpdeskPro.dev"
>
    <div class="w-full lg:max-w-4xl mx-auto px-4 py-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div class="flex items-center gap-4">
                <a href="{{ route('tickets.index') }}" class="text-sm text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-white transition-colors">
                    ← Volver a tickets
                </a>
                <div>
                    <h1 class="text-2xl font-bold flex items-center gap-2">
                        Ticket #{{ $ticket->id }}
                        <span class="text-lg font-normal text-[#706f6c] dark:text-[#A1A09A]">{{ $ticket->title }}</span>
                    </h1>
                    <p class="text-sm text-[#706f6c] dark:text-[#A1A09A]">Creado el {{ $ticket->created_at->format('d/m/Y H:i') }} por {{ $ticket->user->name }}</p>
                </div>
            </div>
            <div class="flex gap-2">
                @can('update', $ticket)
                <a href="{{ route('tickets.edit', $ticket) }}"
                    class="px-4 py-2 border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-sm text-[#706f6c] dark:text-[#A1A09A] hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors text-sm">
                    Editar
                </a>
                @endcan
            </div>
        </div>

        <div class="grid lg:grid-cols-3 gap-6">
            {{-- Panel principal --}}
            <div class="lg:col-span-2 space-y-6">
                {{-- Info del ticket --}}
                <div class="bg-white dark:bg-[#161615] rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A] p-6">
                    <div class="flex flex-wrap gap-3 mb-4">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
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
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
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
                        @if ($ticket->category)
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200">
                                {{ $ticket->category }}
                            </span>
                        @endif
                    </div>

                    <div class="prose dark:prose-invert max-w-none">
                        <h3 class="font-semibold mb-2">Descripción</h3>
                        <div class="whitespace-pre-wrap text-[#1b1b18] dark:text-[#EDEDEC]">{{ $ticket->description }}</div>
                    </div>
                </div>

                {{-- Comentarios / Historial --}}
                <div class="bg-white dark:bg-[#161615] rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A] p-6">
                    <h3 class="font-semibold mb-4">Actividad y Comentarios</h3>

                    {{-- Lista de comentarios --}}
                    @php
                        $comments = $ticket->comments()->with('user')->latest()->get();
                        $publicComments = $comments->where('is_internal', false);
                        $internalComments = $comments->where('is_internal', true);
                    @endphp

                    @if ($publicComments->isEmpty() && $internalComments->isEmpty())
                        <div class="text-center py-8 text-[#706f6c] dark:text-[#A1A09A]">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="mx-auto mb-2 opacity-50">
                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                            </svg>
                            <p>No hay comentarios aún. Sé el primero en responder.</p>
                        </div>
                    @else
                        <div class="space-y-4 mb-6">
                            @foreach ($publicComments as $comment)
                                <div class="flex gap-3 p-4 bg-neutral-50 dark:bg-neutral-800/50 rounded-lg border border-neutral-200 dark:border-neutral-700">
                                    <div class="w-10 h-10 rounded-full bg-primary-100 dark:bg-primary-900/30 flex items-center justify-center flex-shrink-0">
                                        <span class="text-primary-600 dark:text-primary-400 font-medium text-sm">
                                            {{ Str::upper($comment->user->name[0]) }}
                                        </span>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center gap-2 mb-1">
                                            <span class="font-medium text-neutral-900 dark:text-white">{{ $comment->user->name }}</span>
                                            <span class="text-xs text-neutral-500 dark:text-neutral-400">{{ $comment->created_at->diffForHumans() }}</span>
                                        </div>
                                        <div class="prose prose-sm dark:prose-invert max-w-none text-neutral-700 dark:text-neutral-300 whitespace-pre-wrap">{{ $comment->body }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    {{-- Formulario de comentario --}}
                    <form class="mt-6" method="POST" action="{{ route('tickets.comments.store', $ticket) }}">
                        @csrf
                        <div class="mb-3">
                            <textarea name="body" rows="3" placeholder="Añade un comentario o actualización..."
                                class="w-full px-4 py-2 border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-lg bg-white dark:bg-[#161615] text-[#1b1b18] dark:text-[#EDEDEC] placeholder-[#706f6c] dark:placeholder-[#A1A09A] focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent resize-y"></textarea>
                        </div>
                        @if (Auth::user()->isAgent())
                            <div class="mb-3 flex items-center gap-2">
                                <input type="checkbox" name="is_internal" id="is_internal" value="1"
                                    class="w-4 h-4 text-primary-600 border-neutral-300 rounded focus:ring-primary-500">
                                <label for="is_internal" class="text-sm text-neutral-700 dark:text-neutral-300">
                                    Nota interna (solo visible para agentes)
                                </label>
                            </div>
                        @endif
                        <div class="flex justify-end">
                            <button type="submit" class="btn-primary">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h16M8 12l-5.5-5.5M8 12l-5.5 5.5"></path>
                                </svg>
                                Comentar
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Panel lateral --}}
            <div class="space-y-6">
                {{-- Información --}}
                <div class="bg-white dark:bg-[#161615] rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A] p-6">
                    <h3 class="font-semibold mb-4">Información</h3>
                    <dl class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <dt class="text-[#706f6c] dark:text-[#A1A09A]">ID</dt>
                            <dd class="font-mono font-medium">#{{ $ticket->id }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-[#706f6c] dark:text-[#A1A09A]">Creado</dt>
                            <dd>{{ $ticket->created_at->format('d/m/Y H:i') }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-[#706f6c] dark:text-[#A1A09A]">Actualizado</dt>
                            <dd>{{ $ticket->updated_at->format('d/m/Y H:i') }}</dd>
                        </div>
                        @if ($ticket->resolved_at)
                            <div class="flex justify-between">
                                <dt class="text-[#706f6c] dark:text-[#A1A09A]">Resuelto</dt>
                                <dd class="text-green-600 dark:text-green-400">{{ $ticket->resolved_at->format('d/m/Y H:i') }}</dd>
                            </div>
                        @endif
                        @if ($ticket->closed_at)
                            <div class="flex justify-between">
                                <dt class="text-[#706f6c] dark:text-[#A1A09A]">Cerrado</dt>
                                <dd class="text-gray-600 dark:text-gray-400">{{ $ticket->closed_at->format('d/m/Y H:i') }}</dd>
                            </div>
                        @endif
                        <div class="flex justify-between">
                            <dt class="text-[#706f6c] dark:text-[#A1A09A]">Origen</dt>
                            <dd>{{ ucfirst($ticket->source) }}</dd>
                        </div>
                    </dl>
                </div>

                {{-- Asignación --}}
                <div class="bg-white dark:bg-[#161615] rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A] p-6">
                    <h3 class="font-semibold mb-4">Asignación</h3>
                    <dl class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <dt class="text-[#706f6c] dark:text-[#A1A09A]">Reportado por</dt>
                            <dd class="font-medium">{{ $ticket->user->name }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-[#706f6c] dark:text-[#A1A09A]">Email</dt>
                            <dd><a href="mailto:{{ $ticket->user->email }}" class="text-[#f53003] dark:text-[#FF4433] hover:underline">{{ $ticket->user->email }}</a></dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-[#706f6c] dark:text-[#A1A09A]">Asignado a</dt>
                            @if ($ticket->assignee)
                                <dd class="font-medium">{{ $ticket->assignee->name }}</dd>
                            @else
                                <dd class="text-[#706f6c] dark:text-[#A1A09A]">Sin asignar</dd>
                            @endif
                        </div>
                    </dl>

                    @can('update', $ticket)
                    <form method="POST" action="{{ route('tickets.update', $ticket) }}" class="mt-4">
                        @csrf
                        @method('PUT')
                        <div>
                            <label for="assigned_to" class="block text-sm font-medium text-[#706f6c] dark:text-[#A1A09A] mb-1">Reasignar</label>
                            <select name="assigned_to" id="assigned_to"
                                class="w-full px-4 py-2 border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-sm bg-white dark:bg-[#161615] text-[#1b1b18] dark:text-[#EDEDEC] focus:outline-none focus:border-[#f53003] dark:focus:border-[#FF4433]">
                                <option value="">Sin asignar</option>
                                @foreach (\App\Models\User::where('id', '!=', $ticket->user_id)->get() as $user)
                                    <option value="{{ $user->id }}" {{ $ticket->assigned_to == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }} ({{ $user->email }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="mt-3 w-full px-4 py-2 bg-[#1b1b18] dark:bg-white text-white dark:text-[#1b1b18] rounded-sm text-sm font-medium hover:opacity-90 transition-opacity">
                            Guardar asignación
                        </button>
                    </form>
                    @endcan
                </div>

                {{-- Acciones rápidas --}}
                @can('update', $ticket)
                <div class="bg-white dark:bg-[#161615] rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A] p-6">
                    <h3 class="font-semibold mb-4">Cambiar Estado</h3>
                    <div class="space-y-2">
                        @foreach(['open' => 'Abrir', 'in_progress' => 'En Progreso', 'pending' => 'Pendiente', 'closed' => 'Cerrar'] as $status => $label)
                            <form method="POST" action="{{ route('tickets.update', $ticket) }}">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="{{ $status }}">
                                <input type="hidden" name="title" value="{{ $ticket->title }}">
                                <input type="hidden" name="description" value="{{ $ticket->description }}">
                                <input type="hidden" name="priority" value="{{ $ticket->priority }}">
                                <input type="hidden" name="category" value="{{ $ticket->category }}">
                                <input type="hidden" name="assigned_to" value="{{ $ticket->assigned_to }}">
                                <button type="submit"
                                    class="w-full text-left px-4 py-2 rounded-sm text-sm font-medium transition-colors
                                        @if($ticket->status === $status)
                                            bg-[#1b1b18] text-white dark:bg-white dark:text-[#1b1b18]
                                        @else
                                            bg-gray-100 dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-700
                                        @endif
                                    ">
                                    {{ $label }}
                                </button>
                            </form>
                        @endforeach
                    </div>
                </div>
                @endcan
            </div>
        </div>
    </div>
</x-layout.app>