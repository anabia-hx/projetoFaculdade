<form method="POST" action="{{ route('user.card.topup') }}">
    @csrf

    <label>Método de Pagamento:</label>
    <select name="payment_type" required>
        <option value="visa">Visa</option>
        <option value="paypal">PayPal</option>
        <option value="mbway">MBWay</option>
    </select>

    <label>Referência:</label>
    <input type="text" name="reference" required>

    <label>CVC (se aplicável):</label>
    <input type="text" name="cvc">

    <label>Valor a carregar (€):</label>
    <input type="number" name="value" min="1" required>

    <button type="submit" class="bg-green-600 text-white px-4 py-2 mt-2 rounded hover:bg-green-700">
        Carregar Saldo
    </button>
</form>
