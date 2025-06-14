<x-layouts.main-content title="New User" heading="Create New User"
    subheading="Only users of type Employee can be created.">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('New User') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-zinc-800 overflow-hidden shadow-sm rounded-lg p-6">
                <form method="POST" action="{{ route('boardManagement.store') }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <div>
                        <label for="name" class="block font-medium text-sm text-gray-700 dark:text-gray-200">Name</label>
                        <input id="name" name="name" type="text" required class="w-full border rounded p-2 mt-1"
                            value="{{ old('name') }}">
                    </div>

                    <div>
                        <label for="email" class="block font-medium text-sm text-gray-700 dark:text-gray-200">Email</label>
                        <input id="email" name="email" type="email" required class="w-full border rounded p-2 mt-1"
                            value="{{ old('email') }}">
                    </div>

                    {{-- User type fixed as hidden --}}
                    <input type="hidden" name="type" value="employee">

                    <div>
                        <label for="password" class="block font-medium text-sm text-gray-700 dark:text-gray-200">Password</label>
                        <input id="password" name="password" type="password" required class="w-full border rounded p-2 mt-1">
                    </div>

                    <div>
                        <label for="password_confirmation" class="block font-medium text-sm text-gray-700 dark:text-gray-200">Confirm Password</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required class="w-full border rounded p-2 mt-1">
                    </div>

                    <div>
                        <label for="photo" class="block font-medium text-sm text-gray-700 dark:text-gray-200">Photo (optional)</label>
                        <input id="photo" name="photo" type="file" class="w-full mt-1">
                    </div>

                    <div class="flex justify-end gap-3 mt-6">
                        <a href="{{ route('boardManagement.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded">
                            Cancel
                        </a>
                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                            Create User
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layouts.main-content>
