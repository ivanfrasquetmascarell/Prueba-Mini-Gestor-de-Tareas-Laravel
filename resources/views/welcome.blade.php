<x-layouts.app>
    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- Columna izquierda: Tareas --}}
            <div class="lg:col-span-1 bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6">
                <livewire:create-task />
                <livewire:task-list />
            </div>

            {{-- Columna central --}}
            <div class="lg:col-span-1 flex flex-col gap-6">

                {{-- Añadir categoría --}}
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6">
                    <livewire:create-category />
                </div>

                {{-- Exportar --}}
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6">
                    <div class="grid grid-cols-2 gap-4">
                        <button class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-6 rounded-xl transition">
                            Exportar<br>PDF
                        </button>
                        <button class="border-2 border-blue-600 text-blue-600 hover:bg-blue-50 font-bold py-6 rounded-xl transition">
                            Exportar<br>CSV
                        </button>
                    </div>
                </div>

                {{-- Detalles de la tarea --}}
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 flex-1">
                    <h3 class="font-semibold text-gray-700 dark:text-white border-b pb-2 mb-4">Detalles de la tarea</h3>
                    <livewire:task-detail />
                </div>
            </div>

            {{-- Columna derecha: Categorías --}}
            <div class="lg:col-span-1 bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6">
                <livewire:category-list />
            </div>

        </div>
    </div>
</x-layouts.app>