<x-layouts.app :title="__('Pagamento de Inscrição')">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-gray-100 p-4 border-r">
            <h2 class="text-xl font-semibold mb-4">Método de Pagamento</h2>
            <ul class="mb-4">
                <li><button type="button" onclick="selectPayment('visa')" class="w-full text-left py-2 px-4 rounded hover:bg-blue-200">Visa</button></li>
                <li><button type="button" onclick="selectPayment('paypal')" class="w-full text-left py-2 px-4 rounded hover:bg-blue-200">PayPal</button></li>
                <li><button type="button" onclick="selectPayment('mbway')" class="w-full text-left py-2 px-4 rounded hover:bg-blue-200">MBWay</button></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 p-6">
            <h1 class="text-2xl font-bold mb-6">Carregamento de Cartão</h1>

            <div class="mb-4 p-4 bg-blue-50 border-l-4 border-blue-500 text-blue-700">
                <p><strong>Plano atual:</strong> {{ ucfirst($user->type) }}</p>
            </div>

            <div class="mb-4 p-4 bg-gray-100 rounded shadow">
                <p><strong>Saldo Atual:</strong> €{{ number_format($card->balance, 2) }}</p>
                <p><strong>Saldo Após Carregamento:</strong> <span id="saldo-previsto">€{{ number_format($card->balance, 2) }}</span></p>
            </div>

            <form method="POST" action="{{ route('membership.process') }}" class="space-y-4" id="payment-form">
                @csrf
                <input type="hidden" name="payment_type" id="payment_type">
                <input type="hidden" name="reference" id="final-reference">

                <!-- VISA -->
                <div id="visa-fields" class="hidden">
                    <label>Número do Cartão:</label>
                    <input type="text" id="visa_reference" class="border p-2 w-full">
                    <label>CVC:</label>
                    <input type="text" name="cvc" class="border p-2 w-full">
                </div>

                <!-- PAYPAL -->
                <div id="paypal-fields" class="hidden">
                    <label>Email do PayPal:</label>
                    <input type="email" id="paypal_reference" class="border p-2 w-full">
                </div>

                <!-- MBWAY -->
                <div id="mbway-fields" class="hidden">
                    <label>Número MBWay:</label>
                    <input type="text" id="mbway_reference" class="border p-2 w-full">
                </div>

                <!-- VALOR -->
                <div>
                    <label>Valor a depositar:</label>
                    <input type="number" step="0.01" min="0" name="amount" id="amount-input" class="border p-2 w-full">
                </div>

                <!-- SUBMIT -->
                <div class="flex gap-4">
                    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                        Confirmar Pagamento
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const saldoAtual = {{ $card->balance }};
        const amountInput = document.getElementById('amount-input');
        const saldoPreview = document.getElementById('saldo-previsto');

        function selectPayment(method) {
            document.getElementById('payment_type').value = method;

            document.getElementById('visa-fields').classList.add('hidden');
            document.getElementById('paypal-fields').classList.add('hidden');
            document.getElementById('mbway-fields').classList.add('hidden');

            document.getElementById(method + '-fields').classList.remove('hidden');
        }

        function atualizarSaldo(valor) {
            const val = parseFloat(valor);
            if (!isNaN(val) && val >= 0) {
                saldoPreview.textContent = '€' + (saldoAtual + val).toFixed(2);
            } else {
                saldoPreview.textContent = '€' + saldoAtual.toFixed(2);
            }
        }

        amountInput.addEventListener('input', () => {
            atualizarSaldo(amountInput.value);
        });

        window.addEventListener('DOMContentLoaded', () => {
            atualizarSaldo(amountInput.value);
        });

        // Captura o valor correto da referência ao submeter
        document.getElementById('payment-form').addEventListener('submit', function(event) {
            const method = document.getElementById('payment_type').value;
            let ref = '';

            if (method === 'visa') {
                ref = document.getElementById('visa_reference').value;
            } else if (method === 'paypal') {
                ref = document.getElementById('paypal_reference').value;
            } else if (method === 'mbway') {
                ref = document.getElementById('mbway_reference').value;
            }

            document.getElementById('final-reference').value = ref;
        });
    </script>
</x-layouts.app>
