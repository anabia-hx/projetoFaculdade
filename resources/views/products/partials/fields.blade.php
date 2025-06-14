@php
    $mode = $mode ?? 'edit';
    $readonly = $mode == 'show';
@endphp

<div class="w-full sm:w-96">
    <div class="block font-medium text-sm text-gray-700 dark:text-gray-300 mt-6">
        Product Details
    </div>
    <flux:input name="name" label="Name" value="{{ old('name', $product->name) }}" :disabled="$readonly" />
    @if(isset($categories))
        <flux:select name="category_id" label="Category" :disabled="$readonly">
            @foreach($categories as $category)
                <flux:select.option value="{{ $category->id }}" :selected="old('category_id', $product->category_id) == $category->id">
                    {{ $category->name }}
                </flux:select.option>
            @endforeach
        </flux:select>
    @endif
</div>



<!-- <flux:input name="name_pt" label="Name (Portuguese)" value="{{ old('name_pt', $product->name_pt) }}" :disabled="$readonly" /> -->



<div class="flex flex-row sm:flex-row sm space-x-4">
    <flux:input name="price" label="Price" value="{{ old('price', $product->price) }}" :disabled="$readonly" />
    <flux:input name="stock" label="Stock" value="{{ old('stock', $product->stock) }}" :disabled="$readonly" />
    <flux:input name="discount" label="Discount" value="{{old('discount', $product->discount) }}%"
        :disabled="$readonly" />
    <flux:input name="discounted_price" label="Discounted Price"
        value="-{{ old('discounted_price', $product->discountedPrice()) }}" :disabled="$readonly" />
    <flux:input name="stock_upper_limit" label="Stock Upper Limit"
        value="{{ old('stock_upper_limit', $product->stock_upper_limit) }}" :disabled="$readonly" />
    <flux:input name="stock_lower_limit" label="Stock Lower Limit"
        value="{{ old('stock_lower_limit', $product->stock_lower_limit) }}" :disabled="$readonly" />
</div>

<input type="hidden" name="optional" value="0" />
<flux:checkbox name="optional" label="Optional" value="1" :checked="old('optional', $product->optional) == '1'"
    :disabled="$readonly" />
<flux:error name="optional" />
<flux:textarea name="description" label="Description" :disabled="$readonly">
    {{ old('description', $product->description) }}
</flux:textarea>
<flux:textarea name="description_pt" label="Description (Portuguese)" :disabled="$readonly">
    {{  $product->descriptionInPortuguese() }}
</flux:textarea>

<div class="pb-6 pe-12">
    <x-field.image name="photo_file" label="Photo" width="md" :readonly="$readonly" deleteTitle="Delete Photo"
        :deleteAllow="($mode == 'edit') && ($product->photo_url)" deleteForm="form_to_delete_photo"
        :imageUrl="$product->photoFullUrl" />
</div>