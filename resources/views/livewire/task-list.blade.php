<div x-data="{ showSearch: false, modalOpen: false, modalTask: null }">

    {{-- Modal --}}
    <div
        x-show="modalOpen"
        x-transition
        class="fixed inset-0 z-50 flex items-center justify-center"
        style="display: none"
    >
        {{-- Fondo oscuro --}}
        <div
            class="absolute inset-0 bg-black bg-opacity-50"
            @click="modalOpen = false"
        ></div>

        {{-- Contenido modal --}}
        <div class="relative bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-6 w-full max-w-md mx-4 z-10">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-semibold text-gray-800 dark:text-white text-lg" x-text="modalTask?.title"></h3>
                <button @click="modalOpen = false" class="text-gray-400 hover:text-gray-600 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="mb-3">
                <span
                    class="text-xs font-medium px-2 py-0.5 rounded-full"
                    :class="modalTask?.completed ? 'bg-green-100 text-green-600' : 'bg-yellow-100 text-yellow-600'"
                    x-text="modalTask?.completed ? '✓ Completada' : '⏳ Pendiente'"
                ></span>
            </div>

            <div x-show="modalTask?.category" class="mb-3">
                <span class="bg-red-500 text-white text-xs px-2 py-0.5 rounded-full" x-text="modalTask?.category"></span>
            </div>

            <div class="border-t border-gray-100 dark:border-gray-700 pt-3">
                <p class="text-sm text-gray-500 dark:text-gray-400" x-text="modalTask?.description || 'Sin descripción.'"></p>
            </div>
        </div>
    </div>

    {{-- Filtros y lupa --}}
    <div class="flex items-center justify-between mb-4">
        <div class="flex gap-3">
            <button
                wire:click="$set('filter', 'all')"
                class="text-sm font-medium transition {{ $filter === 'all' ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-500 hover:text-gray-700 dark:text-gray-400' }}"
            >
                Todas
            </button>
            <button
                wire:click="$set('filter', 'pending')"
                class="text-sm font-medium transition {{ $filter === 'pending' ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-500 hover:text-gray-700 dark:text-gray-400' }}"
            >
                Pendiente
            </button>
            <button
                wire:click="$set('filter', 'completed')"
                class="text-sm font-medium transition {{ $filter === 'completed' ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-500 hover:text-gray-700 dark:text-gray-400' }}"
            >
                Completadas
            </button>
        </div>
        <button @click="showSearch = !showSearch" class="text-gray-400 hover:text-gray-600 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z" />
            </svg>
        </button>
    </div>

    {{-- Búsqueda (oculta por defecto) --}}
    <div x-show="showSearch" x-transition class="mb-4">
        <div class="flex items-center border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-2 gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z" />
            </svg>
            <input
                type="text"
                wire:model.live="search"
                placeholder="Buscar tarea"
                class="flex-1 bg-transparent text-sm text-gray-800 dark:text-white focus:outline-none"
            />
        </div>
    </div>

    {{-- Lista de tareas --}}
    <div class="space-y-2">
        @forelse($tasks as $task)
            <div class="flex items-center justify-between py-3 border-b border-gray-100 dark:border-gray-700">
                <div class="flex items-center gap-3 flex-1">
                    <input
                        type="checkbox"
                        wire:click="toggleComplete({{ $task->id }})"
                        @if($task->completed) checked @endif
                        class="w-4 h-4 rounded cursor-pointer accent-blue-600"
                    />
                    <span
                        @click="modalOpen = true; modalTask = { title: '{{ addslashes($task->title) }}', description: '{{ addslashes($task->description ?? '') }}', completed: {{ $task->completed ? 'true' : 'false' }}, category: '{{ addslashes($task->category->name ?? '') }}' }"
                        class="cursor-pointer text-sm text-gray-800 dark:text-white {{ $task->completed ? 'line-through text-gray-400' : '' }}"
                    >
                        {{ $task->title }}
                    </span>
                    @if($task->category)
                        <span class="bg-red-500 text-white text-xs px-2 py-0.5 rounded-full">
                            {{ $task->category->name }}
                        </span>
                    @endif
                </div>
                <div class="flex items-center gap-2">
                    <button
                        wire:click="$dispatch('show-task-detail', { id: {{ $task->id }} })"
                        class="text-gray-400 hover:text-blue-500 transition"
                        title="Ver detalles"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </button>
                    <button
                        x-data
                        x-on:click="if(confirm('¿Seguro que deseas eliminar esta tarea?')) $wire.deleteTask({{ $task->id }})"
                        class="text-gray-400 hover:text-red-500 transition"
                        title="Eliminar"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                    </button>
                </div>
            </div>
        @empty
            <div class="text-center text-gray-400 py-10 text-sm">
                No hay tareas.
            </div>
        @endforelse
    </div>
</div>