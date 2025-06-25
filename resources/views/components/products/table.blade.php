<div {{ $attributes }}>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach ($products as $product)
            @php
                $bgClass = 'bg-white dark:bg-zinc-800'; // Default

                if ($product->stock <= $product->stock_lower_limit) {
                    $bgClass = 'bg-red-100 dark:bg-red-900';
                } elseif ($product->stock >= $product->stock_upper_limit) {
                    $bgClass = 'bg-green-100 dark:bg-green-900';
                }
            @endphp

            <div class="{{ $bgClass }} rounded-lg shadow p-4 flex flex-col items-center">
                <img src="{{ $product->photo_full_url }}" alt="{{ $product->name }}"
                    class="w-24 h-24 object-cover rounded mb-2">
                <div class="font-semibold text-lg mb-1">{{ $product->name }}</div>
                @if($showCategory)
                    <div class="text-xs text-gray-500 mb-1">{{ $product->category->name }}</div>
                @endif
                <div class="text-sm text-gray-700 dark:text-gray-300 mb-2">{{ $product->description }}</div>
                <div class="flex items-center gap-2 mb-2">
                    <span class="font-bold text-green-600">{{ number_format($product->price, 2) }}€</span>
                    @if($product->discount)
                        <flux:badge variant="danger" class="ml-2">-{{ $product->discountedPrice() }}€</flux:badge>
                    @endif
                </div>
                <div class="text-xs text-gray-500 mb-2">
                    @can('updateStock', $product)
                        <span class="text-sm text-gray-600 mb-2">Stock atual: <strong>{{ $product->stock }}</strong></span>
                        <form action="{{ route('products.stock.update', $product) }}" method="POST" class="space-y-4">
                            @csrf
                            @method('PATCH')
                            <div>
                                <label for="quantity" class="block text-sm font-medium text-gray-700">Quantidade (+/-)</label>
                                <flux:input name="quantity_changed" id="quantity" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                                    placeholder="Ex: 10 ou -5" />
                            </div>
                            <div class="flex justify-end mt-2">
                                <flux:button type="submit" variant="primary" size="sm">Atualizar</flux:button>
                            </div>
                        </form>
                    @endcan
                </div>
                <form action="{{ route('cart.add', $product) }}" method="POST" class="w-full mt-2">
                    @csrf
                    <div class="flex items-center gap-2">
                        <flux:input name="quantity" type="number" min="1" max="{{ $product->stock }}" value="1"
                            class="w-16 text-center" />
                        <flux:button type="submit" variant="primary" size="sm" class="w-full"
                            :disabled="$product->stock <= 0">
                            <flux:icon.shopping-cart class="size-4 mr-1" />
                            Adicionar
                        </flux:button>
                    </div>
                </form>

                <div class="flex gap-2 mt-auto">
                    @can('admin')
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
                    @endcan
                </div>
            </div>
        @endforeach
    </div>

</div>