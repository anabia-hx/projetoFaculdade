<x-layouts.app :title="__('Member Card - Transaction History')">
    <div class="max-w-5xl mx-auto px-4 py-6">
        <h2 class="text-2xl font-bold mb-6 text-center">Card Transaction History</h2>

        <div class="overflow-x-auto bg-white dark:bg-zinc-900 shadow-xl rounded-xl">
            <!-- Table -->
            <table class="min-w-full text-sm text-left border-separate border-spacing-y-1">
                <thead class="bg-zinc-100 dark:bg-zinc-700 text-gray-700 dark:text-gray-200">
                    <tr>
                        <th class="px-6 py-3">Date</th>
                        <th class="px-6 py-3">Type</th>
                        <th class="px-6 py-3">Amount</th>
                        <th class="px-6 py-3">Subtype</th>
                        <th class="px-6 py-3">Method</th>
                        <th class="px-6 py-3">Reference</th>
                        <th class="px-6 py-3">Order</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                    @forelse ($operations as $operation)
                        <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800">
                            <td class="px-6 py-4">{{ \Carbon\Carbon::parse($operation->date)->format('d/m/Y') }}</td>
                            <td class="px-6 py-4 font-medium">
                                @if($operation->type === 'credit')
                                    <span class="text-green-600 dark:text-green-400">Credit</span>
                                @else
                                    <span class="text-red-600 dark:text-red-400">Debit</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">€ {{ number_format($operation->value, 2, ',', '.') }}</td>
                            <td class="px-6 py-4">{{ $operation->debit_type ?? $operation->credit_type ?? '—' }}</td>
                            <td class="px-6 py-4">{{ $operation->payment_type ?? '—' }}</td>
                            <td class="px-6 py-4 truncate max-w-[200px]">{{ $operation->payment_reference ?? '—' }}</td>
                            <td class="px-6 py-4">
                                @if($operation->order_id)
                                    <a href="{{ route('orders.show', $operation->order_id) }}" class="text-blue-600 hover:underline">#{{ $operation->order_id }}</a>
                                @else
                                    —
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-6 text-center text-gray-500 dark:text-gray-400">
                                No transactions found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.app>
