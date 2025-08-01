<x-layouts.app :title="'Carrinho de Compras'">
     <div class="text-sm text-gray-700 p-3 border-b border-gray-200">
       <span> Projeto alterado por Ana nascimento </span>
       
    </div>
        @auth
    @if (auth()->user()->type === 'member')
        <div class="text-sm text-green-700 bg-green-50 border border-green-200 p-2 rounded">
             Saldo do cartão: <strong>{{ number_format($authenticatedMemberBalance, 2, ',', '.') }} €</strong>
        </div>
    @endif
@endauth
    <div class="max-w-6xl mx-auto px-4 py-6">
        <h2 class="text-2xl font-bold mb-6">Carrinho de Compras</h2>

        {{-- Mensagens de sessão --}}
        @if (session('success'))
            <div class="mb-4 p-3 rounded bg-green-100 text-green-800">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="mb-4 p-3 rounded bg-red-100 text-red-800">
                {{ session('error') }}
            </div>
        @endif

        {{-- Mensagens de validação --}}
        @if ($errors->any())
            <div class="mb-4 p-3 rounded bg-red-100 text-red-800">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (count($cart) === 0)
            <p class="text-gray-600">O carrinho está vazio.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left border rounded">
                    <thead class="bg-gray-100 text-gray-700">
                        <tr>
                            <th class="p-3">Produto</th>
                            <th class="p-3">Preço</th>
                            <th class="p-3">Desconto</th>
                            <th class="p-3">Quantidade</th>
                            <th class="p-3">Subtotal</th>
                            <th class="p-3">Ações</th>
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

                                {{-- FORMULÁRIO DE ATUALIZAÇÃO --}}
                                <td class="p-3">
                                    <form action="{{ route('cart.update') }}" method="POST" class="flex items-center gap-2">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $id }}">
                                        <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="0"
                                            class="w-16 border border-gray-300 rounded text-center">
                                        <button type="submit" class="text-blue-600 hover:underline text-sm">Atualizar</button>
                                    </form>
                                </td>

                                <td class="p-3">€{{ number_format($itemSubtotal, 2) }}</td>
                                <td class="p-3">
                                    <form action="{{ route('cart.remove', $id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-red-600 hover:underline">Remover</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @php
                $shipping = \App\Models\SettingsShippingCost::where('min_value_threshold', '<=', $subtotal)
                    ->where('max_value_threshold', '>', $subtotal)
                    ->value('shipping_cost') ?? 0;
                $total = $subtotal + $shipping;
            @endphp

            <div class="mt-6 space-y-2">
                <p><strong>Subtotal:</strong> €{{ number_format($subtotal, 2) }}</p>
                <p><strong>Envio:</strong> €{{ number_format($shipping, 2) }}</p>
                <p><strong>Total:</strong> €{{ number_format($total, 2) }}</p>
            </div>

            <div class="mt-4 flex gap-4 flex-wrap items-center">
                {{-- Botão limpar carrinho --}}
                <form action="{{ route('cart.clear') }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="px-4 py-2 bg-yellow-500 text-white rounded hover:bg-yellow-600">
                        Limpar Carrinho
                    </button>
                </form>

                {{-- Botão finalizar compra (restrito a membros) --}}
                @auth
                    @if(auth()->user()->type === 'member')
                          <a href="{{ route('cart.confirmation') }}" class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700">Finalizar Compra</a>
                    @else
                        <span class="text-red-600 font-medium">Apenas membros podem finalizar a compra.</span>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                        Iniciar Sessão para Finalizar Compra
                    </a>
                @endauth
            </div>
        @endif
    </div>
</x-layouts.app>
