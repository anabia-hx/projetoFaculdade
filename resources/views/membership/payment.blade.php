<x-layouts.app :title="__('Member Plan Registration')">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-gray-100 p-4 border-r">
            
            <h2 class="text-xl font-semibold mb-4">Payment Method</h2>
            
            <ul class="mb-4 space-y-2">
                <li>
                    <button type="button" onclick="selectPayment('visa')" class="w-full text-left py-2 px-4 rounded bg-blue-100 hover:bg-blue-200">💳 Visa</button>
                </li>
                <li>
                    <button type="button" onclick="selectPayment('paypal')" class="w-full text-left py-2 px-4 rounded bg-yellow-100 hover:bg-yellow-200">📧 PayPal</button>
                </li>
                <li>
                    <button type="button" onclick="selectPayment('mbway')" class="w-full text-left py-2 px-4 rounded bg-green-100 hover:bg-green-200">📱 MB Way</button>
                </li>
            </ul>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 p-6">
            <h1 class="text-2xl font-bold mb-6">Member Plan Registration</h1>

            <p class="mb-4 text-zinc-600">
                💡 The <strong>registration fee</strong> is <strong>€100</strong>. Any additional amount will be added to your <strong>balance</strong>.
            </p>

            <div class="mb-4 p-4 bg-blue-50 border-l-4 border-blue-500 text-blue-700">
                <p><strong>Current Plan:</strong> {{ ucfirst($user->type) }}</p>
            </div>

            <div class="mb-4 p-4 bg-gray-100 rounded shadow">
                <p><strong>Current Balance:</strong> €{{ number_format($card->balance, 2) }}</p>
            </div>

            <form method="POST" action="{{ route('membership.process') }}" class="space-y-4" onsubmit="return validateAndFillFields()">
                @csrf
                <input type="hidden" name="payment_type" id="payment_type">
                <input type="hidden" name="reference" id="final-reference">
                <input type="hidden" name="cvc" id="final-cvc">
                <input type="hidden" name="amount" id="final-amount">
              
              
                @error('reference')
                <div id="reference-error" class="text-red-500 text-sm mt-2">{{ $message }}</div>
                @enderror

                <!-- VISA Fields -->
                <div id="visa-fields" class="hidden">
                    <label for="visa_reference">Card Number (16 digits):</label>
                    <input type="text" id="visa_reference" class="border p-2 w-full">
                    <label for="visa_cvc">CVC (3 digits):</label>
                    <input type="text" id="visa_cvc" class="border p-2 w-full">
                </div>

                <!-- PAYPAL Fields -->
                <div id="paypal-fields" class="hidden">
                    <label for="paypal_reference">PayPal Email:</label>
                    <input type="email" id="paypal_reference" class="border p-2 w-full">
                </div>

                <!-- MBWAY Fields -->
                <div id="mbway-fields" class="hidden">
                    <label for="mbway_reference">MB Way Number (e.g., 9XXXXXXXX):</label>
                    <input type="text" id="mbway_reference" class="border p-2 w-full">
                </div>

                <!-- Amount -->
                <div>
                    <label for="amount-input">Amount to Pay (€):</label>
                    <input type="number" step="0.01" min="100" id="amount-input" class="border p-2 w-full" required>
                </div>

                <!-- Error -->
                <div id="amount-error" class="hidden text-red-600 font-semibold"></div>

                <!-- Submit -->
                <div>
                    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                        Confirm Payment
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- JavaScript -->
    <script>
        function selectPayment(method) {
            document.getElementById('visa-fields').style.display = 'none';
            document.getElementById('paypal-fields').style.display = 'none';
            document.getElementById('mbway-fields').style.display = 'none';
            var referenceError = document.getElementById('reference-error');
            if (referenceError) {
                referenceError.style.display = 'none';
            }

            if (method === 'visa') document.getElementById('visa-fields').style.display = 'block';
            if (method === 'paypal') document.getElementById('paypal-fields').style.display = 'block';
            if (method === 'mbway') document.getElementById('mbway-fields').style.display = 'block';

            document.getElementById('payment_type').value = method;
        }

        function validateAndFillFields() {
            const type = document.getElementById('payment_type').value;
            const amount = parseFloat(document.getElementById('amount-input').value);
            const errorDiv = document.getElementById('amount-error');

            if (isNaN(amount) || amount < 100) {
                errorDiv.textContent = '⚠️ Minimum registration amount is €100. Please enter a valid amount.';
                errorDiv.classList.remove('hidden');
                return false;
            }

            errorDiv.classList.add('hidden');
            document.getElementById('final-amount').value = amount;

            if (type === 'visa') {
                document.getElementById('final-reference').value = document.getElementById('visa_reference').value;
                document.getElementById('final-cvc').value = document.getElementById('visa_cvc').value;
            } else if (type === 'paypal') {
                document.getElementById('final-reference').value = document.getElementById('paypal_reference').value;
            } else if (type === 'mbway') {
                document.getElementById('final-reference').value = document.getElementById('mbway_reference').value;
            }

            return true;
        }
    </script>
</x-layouts.app>
