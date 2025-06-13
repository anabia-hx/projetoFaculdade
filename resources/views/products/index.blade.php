<x-layouts.main-content title="Products" heading="List of products"
    subheading="Manage the products offered by the institution">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl ">
        <div class="flex justify-start ">
            <div class="my-4 p-6 ">
                <x-products.filter-card :categories="$categories" :filter-action="route('products.index')"
                    :reset-url="route('products.index')" :category="request('category_id')" :name="request('name')"
                    :price-min="request('priceMin')" :price-max="request('priceMax')" :stock-min="request('stockMin')"
                    :stock-max="request('stockMax')" />
                @can('create', App\Models\Product::class)
                    <div class="flex items-center gap-4 mb-4">
                        <flux:button variant="primary" href="{{ route('products.create') }}">Create a new product
                        </flux:button>
                    </div>
                @endcan
                <div class="my-4 font-base text-sm text-gray-700 dark:text-gray-300">
                    <x-products.table :products="$products" :showCategory="true" :showView="true"
                        :showEdit="auth()->user()?->type === 'board'" :showDelete="auth()->user()?->type === 'board'" />
                </div>
                <div class="mt-4">
                    {{ $products->links() }}
                </div>
            </div>
        </div>
    </div>
</x-layouts.main-content>
<!-- :showAddToCart="true" :showRemoveFromCart="false" -->