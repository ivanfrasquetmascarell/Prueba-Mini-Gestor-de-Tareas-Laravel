<div x-data="{ name: '' }">
    <div class="flex items-center gap-2">
        <span class="text-gray-400">☰</span>
        <input
            type="text"
            wire:model="name"
            x-model="name"
            wire:keydown.enter="save"
            placeholder="Añadir una categoría"
            class="flex-1 bg-transparent border-b border-gray-300 dark:border-gray-600 px-2 py-1 text-gray-800 dark:text-white focus:outline-none focus:border-blue-500"
        />
        <button
            wire:click="save"
            x-bind:disabled="name.trim() === ''"
            x-bind:class="name.trim() === '' ? 'opacity-40 cursor-not-allowed' : 'hover:bg-blue-700'"
            class="bg-blue-600 text-white px-4 py-1.5 rounded-lg text-sm font-medium transition"
        >
            + Añadir
        </button>
    </div>
    @error('name')
        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
    @enderror
</div>