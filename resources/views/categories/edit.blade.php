<x-layouts.main-content :title="$category->name"
                        :heading="'Edit category '. $category->name"
                        subheading='Click on "Save" button to store the information.'>
    <div class="flex flex-col space-y-6">
        <div class="max-full">
            <section>
                <form method="POST" action="{{ route('categories.update', ['category' => $category]) }}"
                      enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mt-6 space-y-4">
                        @include('categories.partials.fields', ['mode' => 'edit'])
                    </div>
                    <div class="flex mt-6">
                        <flux:button variant="primary" type="submit"  class="uppercase">Save</flux:button>
                        <flux:button variant="filled" class="uppercase ms-4" href="{{ route('categories.index') }}">Cancel</flux:button>
                    </div>
                </form>
            </section>
        </div>
    </div>
    <form class="hidden" id="form_to_delete_image"
        method="POST" 
        action="{{ route('categories.image.destroy', ['category' => $category]) }}">
        @csrf
        @method('DELETE')
    </form>
</x-layouts.main-content>
