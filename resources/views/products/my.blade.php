<x-layouts.main-content title="Products"
                        heading="My products"
                        :subheading="match(auth()?->user()?->type) {
                                'T' => 'List of products I am buying.',
                                'S' => 'List of products I am interested in.',
                                default => 'List of products I am considering.',
                            }">
    @if($products->isNotEmpty())                        
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl ">
        <div class="flex justify-start ">
            <div class="my-4 p-6 ">
                <div class="my-4 font-base text-sm text-gray-700 dark:text-gray-300">
                    <x-products.table :products="$products"
                        :showCategory="true"
                        :showView="true"
                        :showEdit="false"
                        :showDelete="false"
                        />
                </div>
            </div>
        </div>
    </div>
    @endif 
</x-layouts.main-content>