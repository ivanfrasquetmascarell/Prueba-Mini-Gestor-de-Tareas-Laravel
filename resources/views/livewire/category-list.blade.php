<div x-data="{ expanded: false }">
    <h3 class="font-semibold text-gray-700 dark:text-white mb-4">Lista de categorías</h3>
    <div class="flex flex-col gap-2">
        @foreach($categories as $category)
            @php
                $colors = [
                    'bg-red-500', 'bg-blue-600', 'bg-yellow-500',
                    'bg-pink-500', 'bg-green-500', 'bg-purple-500'
                ];
                $color = $colors[$loop->index % count($colors)];
            @endphp
            <span
                x-show="expanded || {{ $loop->index }} < 5"
                class="inline-block {{ $color }} text-white text-sm font-medium px-4 py-1.5 rounded-full w-fit"
            >
                {{ $category->name }}
            </span>
        @endforeach
    </div>

    @if($categories->count() > 5)
        <button
            @click="expanded = !expanded"
            class="mt-4 text-sm text-gray-400 border border-gray-300 rounded-full px-4 py-1 hover:bg-gray-50 transition"
            x-text="expanded ? 'ver menos' : 'ver más'"
        ></button>
    @endif
</div>