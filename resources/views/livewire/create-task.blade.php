<div x-data="{ title: '' }">
    <div class="flex items-center gap-2 mb-4">
        <span class="text-gray-500">☰</span>
        <input
            type="text"
            wire:model="title"
            x-model="title"
            placeholder="Añadir una Tarea"
            class="flex-1 bg-transparent border-b border-gray-300 dark:border-gray-600 px-2 py-1 text-gray-800 dark:text-white focus:outline-none focus:border-blue-500"
        />
        <button
            wire:click="save"
            x-bind:disabled="title.trim() === ''"
            x-bind:class="title.trim() === '' ? 'opacity-40 cursor-not-allowed' : 'hover:bg-blue-700'"
            class="bg-blue-600 text-white px-4 py-1.5 rounded-lg text-sm font-medium transition"
        >
            + Añadir
        </button>
    </div>

    <div class="flex items-center gap-3 mb-2">
        <select
            wire:model="category_id"
            class="border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-1.5 text-sm text-gray-700 dark:text-white dark:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
        >
            <option value="">Sin categoría</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>
    </div>

    @error('title')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>