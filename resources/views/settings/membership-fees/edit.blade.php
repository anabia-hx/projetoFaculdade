<x-layouts.main-content title="Edit Membership Fee"
                        :subheading="$setting->membership_fee ? 'Update the membership fee details.' : 'No membership fee set.'">
    <div class="flex flex-col space-y-6">
        <div class="max-full">
            <section>
                <form method="POST" action="{{ route('settings.membership-fees.update', $setting) }}">
                    @csrf
                    @method('PUT')
                    <div class="mt-6 space-y-4">
                        @include('settings.membership-fees.partials.fields', ['mode' => 'edit', 'setting' => $setting])
                    </div>
                    <div class="flex mt-6">
                        <flux:button variant="primary" type="submit"  class="uppercase">Save</flux:button>
                        <flux:button class="uppercase ms-4" href="{{ route('settings.membership-fees.index') }}">Cancel</flux:button>
                    </div>
                </form>
            </section>
        </div>
    </div>
</x-layouts.main-content>
