{{-- <div {{ $attributes->merge(['class' => '']) }}> --}}
    <div {{ $attributes }}>
        <form method="GET" action="{{ $filterAction }}" class="flex flex-wrap gap-4 items-end bg-gray-50 p-4 rounded-lg shadow-sm">
            <div class="flex flex-col">
                <flux:input name="name" label="Name"
                    class="px-3 py-2"
                    value="{{ $name }}" placeholder="Enter product name" />
            </div>
            <div class="flex flex-col">
                <flux:input name="priceMin" label="Min Price"
                    class="px-3 py-2"
                    value="{{ $priceMin }}"
                    placeholder="Enter minimum price" />
            </div>
            <div class="flex flex-col">
                <flux:input name="priceMax" label="Max Price"
                    class="px-3 py-2"
                    value="{{ $priceMax }}"
                    placeholder="Enter maximum price" />
            </div>
            <div class="flex flex-col">
                <flux:input name="stockMin" label="Min Stock"
                    class="px-3 py-2"
                    value="{{ $stockMin }}"
                    placeholder="Enter minimum stock" />
            </div>
            <div class="flex flex-col">
                <flux:input name="stockMax" label="Max Stock"
                    class="px-3 py-2"
                    value="{{ $stockMax }}"
                    placeholder="Enter maximum stock" />
            </div>
            <div class="flex flex-col">
                <flux:select name="category_id" label="Category"
                    class="px-3 py-2">
                    <flux:select.option value="" :selected="empty($category)">All</flux:select.option>
                    @foreach ($categories as $value => $description)
                        <flux:select.option value="{{ $value }}" :selected="$category === $value">{{ $description }}
                        </flux:select.option>
                    @endforeach
                </flux:select>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <flux:button variant="primary" type="submit">Filter</flux:button>
                <flux:button :href="$resetUrl">Reset</flux:button>
            </div>
        </form>
    </div>