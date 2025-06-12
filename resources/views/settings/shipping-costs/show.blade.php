<x-layouts.main-content heading="View Shipping Cost"
                        :subheading="$shippingCost->name">
    <div class="flex flex-col space-y-6">
        <div class="max-full">
            <section>
                <div class="static sm:absolute -top-2 right-0 flex flex-wrap justify-start sm:justify-end items-center gap-4">
                    @can('create', App\Models\ShippingCost::class)
                        <flux:button variant="primary" href="{{ route('settings.shipping-costs.create') }}">New</flux:button>
                    @endcan
                    @can('update', $shippingCost)
                        <flux:button href="{{ route('settings.shipping-costs.edit', ['shipping_cost' => $shippingCost]) }}">Edit</flux:button>
                    @endcan
                    @can('delete', $shippingCost)
                        <form method="POST" action="{{ route('settings.shipping-costs.destroy', ['shipping_cost' => $shippingCost]) }}">
                            @csrf
                            @method('DELETE')
                            <flux:button variant="danger" type="submit">Delete</flux:button>
                        </form>
                    @endcan
                </div>
                <div class="mt-6 space-y-4">
                    @include('settings.shipping-costs.partials.fields', ['mode' => 'show', 'shippingCost' => $shippingCost])
                </div>
            </section>
        </div>
    </div>
</x-layouts.main-content>
