<div {{ $attributes }}>
    <table class="table-auto border-collapse">
        <thead>
        <tr class="border-b-2 border-b-gray-400 dark:border-b-gray-500 bg-gray-100 dark:bg-gray-800">
            <th class="px-2 py-2 text-left">Abbreviation</th>
            <th class="px-2 py-2 text-left">Name</th>
            @if($showCategory)
                <th class="px-2 py-2 text-left  hidden md:table-cell">Category</th>
            @endif
            
            @if($showView)
                <th></th>
            @endif
            @if($showEdit)
                <th></th>
            @endif
            @if($showDelete)
                <th></th>
            @endif
           <!--  @can('use-cart')
                @if($showAddToCart)
                    <th></th>
                @endif
                @if($showRemoveFromCart)
                    <th></th>
                @endif
            @endcan    --> 
        </tr>
        </thead>
        <tbody>
        @foreach ($products as $product)
            <tr class="border-b border-b-gray-400 dark:border-b-gray-500">
                <td class="px-2 py-2 text-left">{{ $product->abbreviation }}</td>
                <td class="px-2 py-2 text-left">{{ $product->name }}</td>
                @if($showCategory)
                    <td class="px-2 py-2 text-left hidden md:table-cell">{{ $product->category->name }}</td>
                @endif
                <td class="px-2 py-2 text-left hidden sm:table-cell">{{ $product->name }}</td>
                <td class="px-2 py-2 text-left hidden sm:table-cell">{{ $product->price }}</td>
                <td class="px-2 py-2 text-left hidden sm:table-cell">{{ $product->discount }}</td>
                <td class="px-2 py-2 text-left hidden md:table-cell">{{ $product->stock }}</td>
                @if($showView)
                    @can('view', $product)
                        <td class="ps-2 px-0.5">
                            <a href="{{ route('products.show', ['product' => $product]) }}">
                                <flux:icon.eye class="size-5 hover:text-green-600" />
                            </a>
                        </td>
                    @else
                        <td></td>
                    @endcan
                @endif
                @if($showEdit)
                    @can('update', $product)
                        <td class="px-0.5">
                            <a href="{{ route('products.edit', ['product' => $product]) }}">
                                <flux:icon.pencil-square class="size-5 hover:text-blue-600" />
                            </a>
                        </td>
                    @else
                        <td></td>
                    @endcan
                @endif
                @if($showDelete)
                    @can('delete', $product)
                        <td class="px-0.5">
                            <form method="POST" action="{{ route('products.destroy', ['product' => $product]) }}" class="flex items-center">
                                @csrf
                                @method('DELETE')
                                <button type="submit">
                                    <flux:icon.trash class="size-5 hover:text-red-600" />
                                </button>
                            </form>
                        </td>
                    @else
                        <td></td>
                    @endcan
                @endif

                <!-- @can('use-cart')
                    @if($showAddToCart)
                        <td class="pl-4">
                            <form method="POST" action="{{ route('cart.add', ['discipline' => $discipline]) }}" class="flex items-center">
                                @csrf
                                <button type="submit">
                                    <flux:icon.shopping-cart class="size-5 hover:text-green-600" />
                                </button>
                            </form>
                        </td>
                    @endif
                    @if($showRemoveFromCart)
                        <td class="pl-4">
                            <form method="POST" action="{{ route('cart.remove', ['discipline' => $discipline]) }}" class="flex items-center">
                                @csrf
                                @method('DELETE')
                                <button type="submit">
                                    <flux:icon.minus-circle class="size-5 hover:text-red-600" />
                                </button>
                            </form>
                        </td>
                    @endif
                @endcan    --> 

            </tr>
        @endforeach
        </tbody>
    </table>
</div>
