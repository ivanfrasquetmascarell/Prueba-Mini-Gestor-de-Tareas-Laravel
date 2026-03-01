<div>
    @if($task)
        <div class="space-y-3">
            <div class="flex items-center justify-between">
                <h4 class="font-semibold text-gray-800 dark:text-white">{{ $task->title }}</h4>
                <span class="text-xs {{ $task->completed ? 'text-green-500' : 'text-yellow-500' }} font-medium">
                    {{ $task->completed ? '✓ Completada' : '⏳ Pendiente' }}
                </span>
            </div>

            @if($task->category)
                <span class="bg-blue-500 text-white text-xs px-2 py-0.5 rounded-full">
                    {{ $task->category->name }}
                </span>
            @endif

            <div class="mt-3">
                <div class="flex items-center justify-between mb-1">
                    <span class="text-xs text-gray-400 font-medium uppercase tracking-wide">Descripción</span>
                    @if(!$editing)
                        <button
                            wire:click="$set('editing', true)"
                            class="text-xs text-blue-500 hover:text-blue-700 transition"
                        >
                            ✏️ Editar
                        </button>
                    @endif
                </div>

                @if($editing)
                    <textarea
                        wire:model="description"
                        rows="4"
                        placeholder="Escribe una descripción..."
                        class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-2 text-sm text-gray-800 dark:text-white dark:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none"
                    ></textarea>
                    <div class="flex gap-2 mt-2">
                        <button
                            wire:click="saveDescription"
                            class="bg-blue-600 hover:bg-blue-700 text-white text-xs px-4 py-1.5 rounded-lg transition"
                        >
                            Guardar
                        </button>
                        <button
                            wire:click="$set('editing', false)"
                            class="text-xs text-gray-400 hover:text-gray-600 px-4 py-1.5 rounded-lg border border-gray-300 transition"
                        >
                            Cancelar
                        </button>
                    </div>
                @else
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        {{ $task->description ?? 'Sin descripción. Haz clic en Editar para añadir una.' }}
                    </p>
                @endif
            </div>
        </div>
    @else
        <p class="text-sm text-gray-400">Selecciona una tarea para ver sus detalles.</p>
    @endif
</div>