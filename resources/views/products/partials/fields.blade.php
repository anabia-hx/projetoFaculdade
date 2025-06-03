@php
    $mode = $mode ?? 'edit';
    $readonly = $mode == 'show';
@endphp

<div class="w-full sm:w-96">
    <flux:input name="abbreviation" label="Abbreviation" value="{{ old('abbreviation', $product->abbreviation) }}"
        :disabled="$readonly" :readonly="$mode == 'edit'"/>
</div>

<flux:input name="name" label="Name" value="{{ old('name', $product->name) }}" :disabled="$readonly" />

<!-- <flux:input name="name_pt" label="Name (Portuguese)" value="{{ old('name_pt', $product->name_pt) }}" :disabled="$readonly" /> -->



<div class="flex flex-row sm:flex-row sm space-x-4">
   
    <flux:input name="image" label="Image" value="{{ old('image', $product->image) }}" :disabled="$readonly" />
    <flux:input name="price" label="Price" value="{{ old('price', $product->price) }}" :disabled="$readonly" />
    <flux:input name="stock" label="Stock" value="{{ old('stock', $product->stock) }}" :disabled="$readonly" />
    <flux:input name="discount" label="Discount" value="{{ old('discount', $product->discount) }}" :disabled="$readonly" />
    <flux:input name="discounted_price" label="Discounted Price" value="{{ old('discounted_price', $product->discounted_price) }}" :disabled="$readonly" />
</div>

<input type="hidden" name="optional" value="0"/>
<flux:checkbox name="optional" label="Optional" value="1" :checked="old('optional', $product->optional) == '1'" :disabled="$readonly" />
<flux:error name="optional" />
<flux:textarea name="description" label="Description" value="{{ old('description', $product->description) }}" :disabled="$readonly" />
<flux:textarea name="description_pt" label="Description (Portuguese)" value="{{ old('description_pt', $product->description_pt) }}" :disabled="$readonly" />