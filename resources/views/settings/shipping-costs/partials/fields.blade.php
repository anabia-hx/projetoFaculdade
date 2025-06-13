@php
    $mode = $mode ?? 'edit';
    $readonly = $mode == 'show';
@endphp

<div class="w-full sm:w-96">
    <div class="block font-medium text-sm text-gray-700 dark:text-gray-300 mt-6">
        Shipping Costs Details
    </div>
    <flux:input name="min_value_threshold" label="Min Value Threshold"
        value="{{ old('min_value_threshold', $shippingCost->min_value_threshold) }}" :disabled="$readonly" />
    <flux:input name="max_value_threshold" label="Max Value Threshold"
        value="{{ old('max_value_threshold', $shippingCost->max_value_threshold) }}" :disabled="$readonly" />
    <flux:input name="shipping_cost" label="Shipping Cost" value="{{ old('shipping_cost', $shippingCost->shipping_cost) }}"
        :disabled="$readonly" />
</div>