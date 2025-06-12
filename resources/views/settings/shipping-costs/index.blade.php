<x-layouts.main-content title="Shipping Costs" heading="Shipping Costs Management"
    subheading="Define and manage shipping costs based on order values.">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Shipping Costs') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-zinc-800 overflow-hidden shadow-sm rounded-lg p-6">
                @if(session('message'))
                    <div class="mb-4 p-3 rounded bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-100">
                        {{ session('message') }}
                    </div>
                @endif

                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold">{{ __('Defined Shipping Costs') }}</h3>
                    <flux:button href="{{ route('settings.shipping-costs.create') }}"
                        class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                        {{ __('Add Shipping Cost') }}
                    </flux:button>
                </div>
                <x-shipping-cost.table :shippingCosts="$shippingCosts" :showEdit="auth()->user()?->type === 'board'"
                    :showDelete="auth()->user()?->type === 'board'" />
            </div>
        </div>
    </div>
</x-layouts.main-content>