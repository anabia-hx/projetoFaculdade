<x-layouts.main-content title="User Management" heading="User Management"
    subheading="View and manage users by type and status.">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('User Management') }}  
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-zinc-800 overflow-hidden shadow-sm rounded-lg p-6">
                @if(session('message'))
                    <div class="mb-4 p-3 rounded bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-100">
                        {{ session('message') }}
                    </div>
                @endif

                {{-- FILTERS --}}
                <form method="GET" class="flex flex-wrap gap-4 mb-6">
                    <select name="type" class="border p-2 rounded">
                        <option value="">Type</option>
                        <option value="member" {{ request('type') === 'member' ? 'selected' : '' }}>Member</option>
                        <option value="board" {{ request('type') === 'board' ? 'selected' : '' }}>Board</option>
                        <option value="employee" {{ request('type') === 'employee' ? 'selected' : '' }}>Employee</option>
                        <option value="pending_member" {{ request('type') === 'pending_member' ? 'selected' : '' }}>Pending Member</option>
                    </select>

                    <select name="blocked" class="border p-2 rounded">
                        <option value="">Status</option>
                        <option value="0" {{ request('blocked') === '0' ? 'selected' : '' }}>Active</option>
                        <option value="1" {{ request('blocked') === '1' ? 'selected' : '' }}>Blocked</option>
                    </select>

                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Filter</button>

                    <a href="{{ route('boardManagement.create') }}"
                        class="ml-auto px-4 py-2 bg-green-600 text-white rounded">
                        + New Employee
                    </a>
                </form>

                {{-- TABLE --}}
                <table class="w-full table-auto border-collapse border border-gray-300">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="border p-2">ID</th>
                            <th class="border p-2">Name</th>
                            <th class="border p-2">Email</th>
                            <th class="border p-2">Type</th>
                            <th class="border p-2">Blocked</th>
                            <th class="border p-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr class="text-center border-b">
                                <td class="p-2">{{ $user->id }}</td>
                                <td class="p-2">{{ $user->name }}</td>
                                <td class="p-2">{{ $user->email }}</td>
                                <td class="p-2">{{ ucfirst($user->type) }}</td>
                                <td class="p-2">{{ $user->blocked ? 'Yes' : 'No' }}</td>
                                <td class="p-2 flex flex-wrap justify-center gap-2">
                                    @if (auth()->id() !== $user->id)

                                        {{-- Only members can be blocked (not boards or employees) --}}
                                        @if ($user->type === 'member')
                                            <form method="POST" action="{{ route('boardManagement.block', $user) }}">
                                                @csrf @method('PUT')
                                                <button class="bg-yellow-500 text-white px-2 py-1 rounded text-sm">
                                                    {{ $user->blocked ? 'Unblock' : 'Block' }}
                                                </button>
                                            </form>
                                        @endif

                                        {{-- Promote or Demote Board <-> Member --}}
                                        @if (in_array($user->type, ['member', 'board']))
                                            <form method="POST" action="{{ route('boardManagement.promote', $user) }}">
                                                @csrf @method('PUT')
                                                <button class="bg-purple-600 text-white px-2 py-1 rounded text-sm">
                                                    {{ $user->type === 'board' ? 'Demote' : 'Promote to Board' }}
                                                </button>
                                            </form>
                                        @endif

                                        {{-- Only employees and members can be deleted --}}
                                        @if (in_array($user->type, ['employee', 'member']))
                                            <form method="POST" action="{{ route('boardManagement.destroy', $user) }}">
                                                @csrf @method('DELETE')
                                                <button class="bg-red-600 text-white px-2 py-1 rounded text-sm"
                                                    onclick="return confirm('Are you sure you want to delete this account?')">
                                                    Delete
                                                </button>
                                            </form>
                                        @endif

                                    @else
                                        <span class="italic text-gray-500">No actions</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                {{-- PAGINATION --}}
                <div class="mt-6">
                    {{ $users->withQueryString()->links() }}
                </div>
            </div>
        </div>
    </div>
</x-layouts.main-content>
