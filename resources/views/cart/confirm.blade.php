<x-layouts.app :title="'Confirmação de Compra'">
    <div class="max-w-4xl mx-auto px-4 py-8">
        <h1 class="text-2xl font-bold mb-6">Confirmação de Compra</h1>

        {{-- Mensagens --}}
        @if (session('error'))
            <div class="mb-4 p-3 rounded bg-red-100 text-red-800">
                {{ session('error') }}
            </div>
        @endif

        {{-- Se o carrinho estiver vazio --}}
        @if (empty($cart))
            <p class="text-gray-600">O carrinho está vazio.</p>
        @else
            {{-- FORMULÁRIO DE CONFIRMAÇÃO --}}
            <form action="{{ route('cart.checkout') }}" method="POST" class="space-y-6">
                @csrf

                {{-- Produtos --}}
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left border rounded">
                        <thead class="bg-gray-100 text-gray-700">
                            <tr>
                                <th class="p-3">Produto</th>
                                <th class="p-3">Preço</th>
                                <th class="p-3">Desconto</th>
                                <th class="p-3">Quantidade</th>
                                <th class="p-3">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $subtotal = 0; @endphp
                            @foreach ($cart as $id => $item)
                                @php
                                    $unit = $item['price'] - $item['discount'];
                                    $itemSubtotal = $unit * $item['quantity'];
                                    $subtotal += $itemSubtotal;
                                    $product = \App\Models\Product::find($id);
                                    $outOfStock = $product && $product->stock < $item['quantity'];
                                @endphp
                                <tr class="border-t">
                                    <td class="p-3">
                                        {{ $item['name'] }}
                                        @if ($outOfStock)
                                            <p class="text-sm text-red-600 mt-1">⚠ Pode atrasar (stock insuficiente)</p>
                                        @endif
                                    </td>
                                    <td class="p-3">€{{ number_format($item['price'], 2) }}</td>
                                    <td class="p-3">€{{ number_format($item['discount'], 2) }}</td>
                                    <td class="p-3">{{ $item['quantity'] }}</td>
                                    <td class="p-3">€{{ number_format($itemSubtotal, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Cálculo dos Totais --}}
                @php
                    $shipping = \App\Models\SettingsShippingCost::where('min_value_threshold', '<=', $subtotal)
                        ->where('max_value_threshold', '>', $subtotal)
                        ->value('shipping_cost') ?? 0;
                    $total = $subtotal + $shipping;
                @endphp

                <div class="bg-gray-50 p-4 rounded shadow">
                    <p><strong>Subtotal:</strong> €{{ number_format($subtotal, 2) }}</p>
                    <p><strong>Envio:</strong> €{{ number_format($shipping, 2) }}</p>
                    <p class="text-xl mt-2"><strong>Total a Pagar:</strong> €{{ number_format($total, 2) }}</p>
                </div>

                {{-- Dados do Cliente --}}
                <div class="grid grid-cols-1 gap-4">
                    {{-- NIF --}}
                    <div>
                        <label for="nif" class="block font-semibold mb-1">NIF</label>
                        <input type="text" name="nif" id="nif"
                               value="{{ old('nif', $user->nif) }}"
                               class="w-full border border-gray-300 rounded px-3 py-2"
                               required>
                    </div>

                    {{-- Endereço de Entrega --}}
                    <div>
                        <label for="delivery_address" class="block font-semibold mb-1">Endereço de Entrega</label>
                        <input type="text" name="delivery_address" id="delivery_address"
                               value="{{ old('delivery_address', $user->default_delivery_address) }}"
                               class="w-full border border-gray-300 rounded px-3 py-2"
                               required>
                    </div>
                </div>

                {{-- Botões --}}
                <div class="flex gap-4 mt-6">
                    <a href="{{ route('cart.index') }}"
                       class="px-4 py-2 bg-gray-300 text-gray-800 rounded hover:bg-gray-400">Voltar ao Carrinho</a>

                    <button type="submit"
                            class="px-6 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                        Confirmar e Pagar
                    </button>
                </div>
            </form>
        @endif
    </div>
</x-layouts.app>
