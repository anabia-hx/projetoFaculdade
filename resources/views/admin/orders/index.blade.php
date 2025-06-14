<x-layouts.app :title="'Encomendas Pendentes'">
    <div class="max-w-6xl mx-auto px-4 py-6">
        <h2 class="text-2xl font-bold mb-6">Encomendas Pendentes</h2>

        @if (session('success'))
            <div class="mb-4 p-3 bg-green-200 text-green-800 rounded">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-4 p-3 bg-red-200 text-red-800 rounded">{{ session('error') }}</div>
        @endif

        @foreach ($orders as $order)
            <div class="border p-4 rounded mb-4 bg-white shadow">
                <p><strong>Encomenda #{{ $order->id }}</strong></p>
                <p>Membro: {{ $order->member->name }} (ID: {{ $order->member->id }})</p>
                <p>Morada: {{ $order->delivery_address }}</p>
                <p>NIF: {{ $order->nif }}</p>
                <p>Total: <strong>€{{ number_format($order->total, 2) }}</strong></p>

                <table class="w-full text-sm mt-2 mb-3 border">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-2">Produto</th>
                            <th>Qtd</th>
                            <th>Stock Atual</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order->items as $item)
                            <tr class="border-t">
                                <td class="p-2">{{ $item->product->name }}</td>
                                <td class="text-center">{{ $item->quantity }}</td>
                                <td class="text-center {{ $item->product->stock < $item->quantity ? 'text-red-600' : '' }}">
                                    {{ $item->product->stock }}
                                </td>
                                <td class="text-right pr-4">€{{ number_format($item->subtotal, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="flex gap-4">
                    <form action="{{ route('admin.orders.complete', $order) }}" method="POST">
                        @csrf
                        <button class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                            Concluir
                        </button>
                    </form>

                    <form action="{{ route('admin.orders.cancel', $order) }}" method="POST">
                        @csrf
                        <input type="text" name="reason" placeholder="Motivo" class="p-1 border rounded text-sm" required>
                        <button class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                            Cancelar
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</x-layouts.app>
