<x-layouts.app :title="__('Cartão de Membro')">
    <div class="container max-w-2xl mx-auto mt-6 space-y-6">
        <h2 class="text-2xl font-semibold mb-4">Member Card Panel</h2>
        

        <div class="bg-white shadow rounded p-4">
            <p><strong>Name:</strong> {{ $user->name }}</p>
            <p><strong>Email:</strong> {{ $user->email }}</p>
            <p><strong>Account Type:</strong> {{ ucfirst($user->type) }}</p>
        </div>

        @if ($card)
            <div class="bg-green-100 border border-green-300 p-4 rounded">
                <h3 class="text-lg font-semibold mb-2">Card Information</h3>
                <p><strong>Card Number:</strong> {{ $card->card_number }}</p>
                <p><strong>Balance:</strong> €{{ number_format($card->balance, 2) }}</p>

                @if ($user->type === 'pending_member')
                    <div class="mt-6 bg-yellow-50 border border-yellow-300 p-4 rounded">
                        <p class="text-yellow-800 mb-3">⚠️ You are not yet a club member.</p>
                        <p class="mb-4">To unlock exclusive features, you must pay the registration fee.</p>
                        
                        <a href="{{ route('membership.payment') }}"
                           class="block w-full text-center mt-5 bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-6 rounded shadow-lg transition-all duration-150 ease-in-out">
                           👉 Become a Member (€100)
                        </a>
                    </div>
                @elseif ($user->type === 'member')
                    <div class="mt-4 space-y-2">
                        <a href="{{ route('user.card.operations') }}"
                           class="block text-blue-600 underline">View Transaction History</a>
                        <a href="{{ route('user.card.topup.form') }}"
                           class="block text-green-600 underline">Top Up Balance</a>
                    </div>
                @endif
            </div>
        @else
            <div class="bg-red-100 border border-red-300 p-4 rounded">
                <p>❌ Error: Card not found.</p>
            </div>
        @endif
    </div>
</x-layouts.app>
