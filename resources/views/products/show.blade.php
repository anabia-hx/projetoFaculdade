<x-layouts.main-content :title="$product->name"
                        heading="View Product"
                        :subheading="$product->name">
    <div class="flex flex-col space-y-6">
        <div class="max-full">
            <section>
                <div class="static sm:absolute -top-2 right-0 flex flex-wrap justify-start sm:justify-end items-center gap-4">
                    @can('create', App\Models\Product::class)
                        <flux:button variant="primary" href="{{ route('products.create') }}">New</flux:button>
                    @endcan
                    @can('update', $product)
                        <flux:button href="{{ route('products.edit', ['product' => $product]) }}">Edit</flux:button>
                    @endcan
                    @can('delete', $product)
                        <form method="POST" action="{{ route('products.destroy', ['product' => $product]) }}">
                            @csrf
                            @method('DELETE')
                            <flux:button variant="danger" type="submit">Delete</flux:button>
                        </form>
                    @endcan

                    @can('use-cart')
                        <form method="POST" action="{{ route('cart.add', ['product' => $product]) }}">
                            @csrf
                            <flux:button variant="primary" type="submit">Add to cart</flux:button>
                        </form>
                    @endcan

                </div>
                <div class="mt-6 space-y-4">
                    @include('products.partials.fields', ['mode' => 'show'])
                </div>
                @can('viewAny', App\Models\Category::class)
                    <h3 class="pt-16 pb-4 text-2xl font-medium text-gray-900 dark:text-gray-100">
                        Categories
                    </h3>
                    <x-categories.table :categories="$product->categories"
                                    :showView="true"
                                    :showEdit="false"
                                    :showDelete="false"
                                    class="pt-4"
                    />
                @endcan
            </section>
        </div>
    </div>
</x-layouts.main-content>
