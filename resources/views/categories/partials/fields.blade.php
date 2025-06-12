@php
    $mode = $mode ?? 'edit';
    $readonly = $mode == 'show';
@endphp

<x-field.image
    name="image_file"
    label="Image"
    width="md"
    :readonly="$readonly"
    deleteTitle="Delete Image"
    :deleteAllow="($mode == 'edit') && ($category->image_full_url)"
    deleteForm="form_to_delete_image"
    :imageUrl="$category->image_full_url"
/>
<div class="flex flex-row sm:flex-row sm:space-x-4">
    <div class="w-full">
        <flux:input name="name" label="Category" value="{{ old('name', $category->name) }}" :readonly="$readonly" />
    </div>
</div>