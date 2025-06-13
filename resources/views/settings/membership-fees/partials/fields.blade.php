@php
    $mode = $mode ?? 'edit';
    $readonly = $mode == 'show';
@endphp

<div class="w-full sm:w-96">
    <div class="block font-medium text-sm text-gray-700 dark:text-gray-300 mt-6">
        Membership Fees Details
    </div>
    <flux:input name="membership_fee" label="Membership Fee"
        value="{{ old('membership_fee', $setting->membership_fee) }}" :disabled="$readonly" />
</div>