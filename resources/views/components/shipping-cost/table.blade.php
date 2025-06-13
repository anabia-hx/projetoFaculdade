<div {{ $attributes }}>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach ($shippingCosts as $cost)
            <div class="bg-white dark:bg-zinc-800 rounded-lg shadow p-4 flex flex-col items-center">
                <div class="font-semibold text-lg mb-1">{{ __('Shipping Cost') }}</div>
                <div class="text-sm text-gray-700 dark:text-gray-300 mb-2">{{ number_format($cost->shipping_cost, 2) }}€</div>
                <div class="flex items-center gap-2 mb-2">
                    <span class="font-bold text-green-600">{{ number_format($cost->min_value_threshold, 2) }}€ - {{ number_format($cost->max_value_threshold, 2) }}€</span>
                </div>
                <div class="flex gap-2 mt-auto">
                    @can('admin')
                    @if($showEdit)
                        <flux:button size="sm" variant="ghost" :href="route('settings.shipping-costs.edit', ['shipping_cost' => $cost])">
                            <flux:icon.pencil-square class="size-5" />
                        </flux:button>
                    @endif
                    @if($showDelete)
                        <form method="POST" action="{{ route('settings.shipping-costs.destroy', ['shipping_cost' => $cost]) }}">
                            @csrf
                            @method('DELETE')
                            <flux:button size="sm" variant="ghost" type="submit">
                                <flux:icon.trash class="size-5" />
                            </flux:button>
                        </form>
                    @endif
                    @endcan
                </div>
            </div>
        @endforeach
    </div>
</div>
