<x-layouts.app :title="__('Member Card Top-Up')">
@section('content')
<div class="max-w-4xl mx-auto px-4 py-6">
    <h2 class="text-2xl font-bold mb-6 text-center">Top Up Card Balance</h2>

    <form method="POST" action="{{ route('user.card.topup') }}" class="bg-white dark:bg-zinc-800 shadow rounded-xl p-6">
        @csrf

                @error('card')
                <div id="card-error" class="text-red-500 text-sm mt-2">{{ $message }}</div>
                @enderror


                
                @error('payment')
                <div id="payment-error" class="text-red-500 text-sm mt-2">{{ $message }}</div>
                @enderror

        {{-- PAYMENT METHOD --}}
        <div class="mb-4">
            <label for="payment_type" class="block font-medium mb-1">Payment Method</label>
            <select 
                name="payment_type" 
                id="payment_type" 
                class="w-full border rounded p-2 @error('payment_type') border-red-500 text-red-600 @enderror" 
                required>
                <option value="">Choose Method</option>
                <option value="visa" {{ old('payment_type') == 'visa' ? 'selected' : '' }}>Visa</option>
                <option value="paypal" {{ old('payment_type') == 'paypal' ? 'selected' : '' }}>PayPal</option>
                <option value="mbway" {{ old('payment_type') == 'mbway' ? 'selected' : '' }}>MB WAY</option>
            </select>
        </div>

           

        {{-- REFERENCE --}}
        <div class="mb-4" id="reference-container">
            <label for="reference" class="block font-medium mb-1">Reference</label>
            <input 
                type="text" 
                name="reference" 
                id="reference"
                value="{{ old('reference') }}"
                class="w-full border rounded p-2 @error('reference') border-red-500 placeholder-red-500 text-red-600 @enderror"
                placeholder="@error('reference') {{ $message }} @else Reference @enderror"
                required
            >
        </div>

        {{-- CVC --}}
        <div class="mb-4" id="cvc-container" style="display: none;">
            <label for="cvc" class="block font-medium mb-1">CVC (Visa only)</label>
            <input 
                type="text" 
                name="cvc" 
                id="cvc" 
                value="{{ old('cvc') }}"
                class="w-full border rounded p-2 @error('cvc') border-red-500 placeholder-red-500 text-red-600 @enderror"
                placeholder="@error('cvc') {{ $message }} @else CVC @enderror"
            >
        </div>

        {{-- NOTES --}}
        <div class="mb-4" id="paypal-note" style="display: none;">
            <span class="text-sm text-zinc-600 dark:text-zinc-300">💡 Enter a valid PayPal email.</span>
        </div>

        <div class="mb-4" id="mbway-note" style="display: none;">
            <span class="text-sm text-zinc-600 dark:text-zinc-300">💡 Enter a valid Portuguese phone number (e.g., 915000000).</span>
        </div>

        {{-- AMOUNT --}}
        <div class="mb-4">
            <label for="value" class="block font-medium mb-1">Amount (€)</label>
            <input 
                type="number" 
                name="value" 
                id="value" 
                value="{{ old('value') }}"
                min="1" 
                step="0.01"
                class="w-full border rounded p-2 @error('value') border-red-500 placeholder-red-500 text-red-600 @enderror"
                placeholder="@error('value') {{ $message }} @else Amount @enderror"
                required
            >
        </div>

        {{-- BUTTON --}}
        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
            Top Up Balance
        </button>
    </form>
</div>

{{-- JAVASCRIPT TO CHANGE FIELDS BASED ON METHOD --}}
<script>
    document.getElementById('payment_type').addEventListener('change', function () {
        const selected = this.value;
        const cvc = document.getElementById('cvc-container');
        const paypalNote = document.getElementById('paypal-note');
        const mbwayNote = document.getElementById('mbway-note');
        const reference = document.getElementById('reference');
        const referenceLabel = document.querySelector("label[for='reference']");
      
      
      
        /* var paymentError = document.getElementById('payment-error');
        if (paymentError) {
            paymentError.style.display = 'none';
        }

        var cardError = document.getElementById('card-error');
        if (cardError) {
            cardError.style.display = 'none';
        } */


        cvc.style.display = 'none';
        paypalNote.style.display = 'none';
        mbwayNote.style.display = 'none';

        switch (selected) {
            case 'visa':
                cvc.style.display = 'block';
                referenceLabel.textContent = 'Card Number (16 digits)';
                reference.placeholder = 'Ex: 4422123456789012';
                break;
            case 'paypal':
                paypalNote.style.display = 'block';
                referenceLabel.textContent = 'PayPal Email';
                reference.placeholder = 'Ex: email@example.com';
                break;
            case 'mbway':
                mbwayNote.style.display = 'block';
                referenceLabel.textContent = 'MB Way Number';
                reference.placeholder = 'Ex: 912345678';
                break;
            default:
                referenceLabel.textContent = 'Reference';
                reference.placeholder = '';
        }
    });

    // Trigger the initial change if user submits with error
    document.getElementById('payment_type').dispatchEvent(new Event('change'));
</script>
</x-layouts.app>
