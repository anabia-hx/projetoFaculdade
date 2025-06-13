<x-layouts.main-content title="Membership Fees" heading="Membership Fees Management"
    subheading="Define and manage membership fees.">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Membership Fee') }}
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
                <div class="bg-white dark:bg-zinc-800 rounded-lg shadow p-4 flex flex-col items-center">
                    <div class="font-semibold text-lg mb-1">{{ __('Shipping Cost') }}</div>
                    <div class="text-sm text-gray-700 dark:text-gray-300 mb-2">
                        {{ number_format($setting->membership_fee, 2) }}€
                    </div>
                </div>
                <div class="flex gap-2 mt-auto">
                    @can('admin')
                        <flux:button size="sm" variant="ghost"
                            :href="route('settings.membership-fees.edit', ['setting' => $setting])">
                            <flux:icon.pencil-square class="size-5" />
                        </flux:button>
                    @endcan
                </div>
            </div>
        </div>
    </div>
</x-layouts.main-content>