{{-- <div {{ $attributes->merge(['class' => '']) }}> --}}
<div {{ $attributes }}>
    <form method="GET" action="{{ $filterAction }}">
        <div class="flex justify-between space-x-3">
            <div class="grow flex flex-col space-y-2">
                <div class="w-20">
                    <flux:input name="name" label="Name" class="grow" value="{{ $name }}"/>
                </div>
                <div class="w-20">
                    <flux:input name="priceMin" label="Min Price" class="grow" value="{{ $priceMin }}"/>
                </div>
                <div class="w-20">
                    <flux:input name="priceMax" label="Max Price" class="grow" value="{{ $priceMax }}"/>
                </div>
                <div class="w-20">
                    <flux:input name="stockMin" label="Min Stock" class="grow" value="{{ $stockMin }}"/>
                </div>
                <div class="w-20">
                    <flux:input name="stockMax" label="Max Stock" class="grow" value="{{ $stockMax }}"/>
                </div>
                <div class="w-20">
                    <flux:select name="category_id" label="Category" class="grow">
                        <flux:select.option value="" :selected="empty($category)">Todos</flux:select.option>
                        @foreach ($categories as $value => $description)
                        <flux:select.option value="{{ $value }}"  :selected="$category === $value">{{ $description }}</flux:select.option>
                        @endforeach
                    </flux:select>
                </div>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                    <flux:button variant="primary" type="submit">Filter</flux:button>
                    <flux:button :href="$resetUrl">Cancel</flux:button>
            </div>
        </div>
    </form>
</div>
