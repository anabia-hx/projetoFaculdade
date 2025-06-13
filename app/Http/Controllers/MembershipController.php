<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\Payment;
use App\Models\Card;
use App\Models\Operation;
use App\Models\User;
use App\Models\Setting;

class MembershipController extends Controller
{
    public function showPaymentForm()
    {
        $user = Auth::user()->fresh();
        $card = $user->card;

        if (!$card) {
            $card = Card::create([
                'id' => $user->id,
                'card_number' => random_int(100000, 999999),
                'balance' => 0,
            ]);
        }

        return view('membership.payment', compact('user', 'card'));
    }

    public function processPayment(Request $request)
    {
        $request->validate([
            'payment_type' => 'required|in:visa,paypal,mbway',
            'reference' => 'required|string',
            'amount' => 'required|numeric|min:1',
            'cvc' => 'nullable|string',
        ]);

        $user = Auth::user()->update();
        $card = $user->card;

        if (!$card) {
            return back()->withErrors(['card' => '❌ Cartão não encontrado.']);
        }

        $paymentType = $request->payment_type;
        $reference = $request->reference;
        $cvc = $request->cvc;
        $amount = floatval($request->amount);

        // VALIDAÇÃO específica conforme método
        $success = false;
        switch ($paymentType) {
            case 'visa':
                if (!preg_match('/^\d{16}$/', $reference)) {
                    return back()->withErrors(['reference' => '❌ Cartão Visa deve ter 16 dígitos.']);
                }
                if (!preg_match('/^\d{3}$/', $cvc)) {
                    return back()->withErrors(['cvc' => '❌ CVC deve ter 3 dígitos.']);
                }
                $success = Payment::payWithVisa($reference, $cvc);
                break;

            case 'paypal':
                if (!filter_var($reference, FILTER_VALIDATE_EMAIL)) {
                    return back()->withErrors(['reference' => '❌ Email PayPal inválido.']);
                }
                $success = Payment::payWithPayPal($reference);
                break;

            case 'mbway':
                if (!preg_match('/^9\d{8}$/', $reference)) {
                    return back()->withErrors(['reference' => '❌ Número MB WAY inválido.']);
                }
                $success = Payment::payWithMBway($reference);
                break;
        }

        // Se o pagamento FALHAR, não há atualização
        if (!$success) {
            return back()->withErrors(['payment' => '❌ Falha no pagamento simulado.']);
        }

        // ✅ Atualizar saldo
        $card->balance += $amount;
        $card->save();

        Operation::create([
            'card_id' => $card->id,
            'type' => 'credit',
            'value' => $amount,
            'date' => now()->toDateString(),
            'credit_type' => 'payment',
            'payment_type' => strtoupper($paymentType),
            'payment_reference' => $reference,
        ]);

        // ✅ Verificar taxa de adesão
        $membershipFee = Setting::first()->membership_fee;

        if ($user->type === 'pending_member' && $card->balance >= $membershipFee) {
            $card->balance -= $membershipFee;
            $card->save();

            Operation::create([
                'card_id' => $card->id,
                'type' => 'debit',
                'value' => $membershipFee,
                'date' => now()->toDateString(),
                'debit_type' => 'membership_fee',
                'payment_type' => strtoupper($paymentType),
                'payment_reference' => $reference,
            ]);

            $user->type = 'member';
            $user->save();
        }

        return redirect()->route('user.card.panel')
                         ->with('success', '🎉 Pagamento realizado com sucesso!');
    }
}
