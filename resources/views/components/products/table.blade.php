<div {{ $attributes }}>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach ($products as $product)
            <div class="bg-white dark:bg-zinc-800 rounded-lg shadow p-4 flex flex-col items-center">
                <img src="{{ $product->photo_full_url }}" alt="{{ $product->name }}" class="w-24 h-24 object-cover rounded mb-2">
                <div class="font-semibold text-lg mb-1">{{ $product->name }}</div>
                @if($showCategory)
                    <div class="text-xs text-gray-500 mb-1">{{ $product->category->name }}</div>
                @endif
                <div class="text-sm text-gray-700 dark:text-gray-300 mb-2">{{ $product->description }}</div>
                <div class="flex items-center gap-2 mb-2">
                    <span class="font-bold text-green-600">{{ number_format($product->price, 2) }}€</span>
                    @if($product->discount)
                        <flux:badge variant="danger" class="ml-2">-{{ $product->discount }}€</flux:badge>
                    @endif
                </div>
                <div class="text-xs text-gray-500 mb-2">Stock: {{ $product->stock }}</div>
                <div class="flex gap-2 mt-auto">
                    @if($showView)
                        <flux:button size="sm" variant="ghost" :href="route('products.show', ['product' => $product])">
                            <flux:icon.eye class="size-5" />
                        </flux:button>
                    @endif
                    
                    @if($showEdit)
                        <flux:button size="sm" variant="ghost" :href="route('products.edit', ['product' => $product])">
                            <flux:icon.pencil-square class="size-5" />
                        </flux:button>
                    @endif
                    @if($showDelete)
                        <form method="POST" action="{{ route('products.destroy', ['product' => $product]) }}">
                            @csrf
                            @method('DELETE')
                            <flux:button size="sm" variant="ghost" type="submit">
                                <flux:icon.trash class="size-5" />
                            </flux:button>
                        </form>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</div>
