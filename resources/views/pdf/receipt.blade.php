<h2>Recibo da Encomenda #{{ $order->id }}</h2>
<p>Data: {{ $order->date }}</p>
<p>Membro: {{ $order->member->name }}</p>
<p>Morada: {{ $order->delivery_address }}</p>
<p>NIF: {{ $order->nif }}</p>

<table border="1" cellpadding="4" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th>Produto</th>
            <th>Qtd</th>
            <th>Preço</th>
            <th>Subtotal</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($order->items as $item)
            <tr>
                <td>{{ $item->product->name }}</td>
                <td>{{ $item->quantity }}</td>
                <td>€{{ number_format($item->unit_price, 2) }}</td>
                <td>€{{ number_format($item->subtotal, 2) }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<p><strong>Total: €{{ number_format($order->total, 2) }}</strong></p>
