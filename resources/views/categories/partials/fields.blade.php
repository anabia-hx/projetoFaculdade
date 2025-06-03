@php
    $mode = $mode ?? 'edit';
    $readonly = $mode == 'show';
@endphp

<flux:input
    name="image"
    label="Image"
    type="file"
    :value="$category->image ?? null"
    :disabled="$readonly"
    :required="true"
    :mode="$mode"></flux:input>
<div class="flex flex-row sm:flex-row sm space-x-4">
    <div class="w-full">
        <flux:input name="image" label="Image" value="{{ old('image', $category->image) }}" :readonly="$readonly" />
    </div>
    
</div>