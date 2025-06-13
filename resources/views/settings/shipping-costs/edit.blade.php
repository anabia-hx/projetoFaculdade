<x-layouts.main-content title="Edit Shipping Cost"
                        :subheading="$shippingCost->name">
    <div class="flex flex-col space-y-6">
        <div class="max-full">
            <section>
                <div class="static sm:absolute -top-2 right-0 flex flex-wrap justify-start sm:justify-end items-center gap-4">
                    @can('create', App\Models\ShippingCost::class)
                        <flux:button variant="primary" href="{{ route('settings.shipping-costs.create') }}">New</flux:button>
                    @endcan
                    @can('view', $shippingCost)
                        <flux:button href="{{ route('settings.shipping-costs.show', ['shipping_cost' => $shippingCost]) }}">View</flux:button>
                    @endcan
                    @can('delete', $shippingCost)
                        <form method="POST" action="{{ route('settings.shipping-costs.destroy', ['shipping_cost' => $shippingCost]) }}">
                            @csrf
                            @method('DELETE')
                            <flux:button variant="danger" type="submit">Delete</flux:button>
                        </form>
                    @endcan
                </div>
                <form method="POST" action="{{ route('settings.shipping-costs.update', ['shipping_cost' => $shippingCost]) }}">
                    @csrf
                    @method('PUT')
                    <div class="mt-6 space-y-4">
                        @include('settings.shipping-costs.partials.fields', ['mode' => 'edit', 'shipping_cost' => $shippingCost])
                    </div>
                    <div class="flex mt-6">
                        <flux:button variant="primary" type="submit"  class="uppercase">Save</flux:button>
                        <flux:button class="uppercase ms-4" href="{{ route('settings.shipping-costs.index') }}">Cancel</flux:button>
                    </div>
                </form>
            </section>
        </div>
    </div>
</x-layouts.main-content>
