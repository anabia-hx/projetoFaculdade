<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Models\Card;
use App\Models\Operation;
use App\Models\User;
use App\Models\Settings;
use App\Mail\MembershipConfirmation;
use App\Services\Payment;


class MembershipController extends Controller
{
    /**
     * Exibe o formulário de pagamento
     */
    public function showPaymentForm()
    {
        $user = Auth::user();
        $card = $user->card;

        // Se não tiver um cartão, cria-o
        if (!$card) {
            $card = Card::create([
                'id' => $user->id,
                'card_number' => random_int(100000, 999999),
                'balance' => 0,
            ]);
        }

        return view('membership.payment', compact('user', 'card'));
    }

    /**
     * Processa o pagamento e valida a compra do cartão de membro
     */
    public function processPayment(Request $request)
    {
        $request->validate([
            'payment_type' => 'required|in:visa,paypal,mbway',
            'reference' => 'required|string',
            'amount' => 'required|numeric|min:1',
            'cvc' => 'nullable|string',
        ]);

        $user = Auth::user();
        $card = $user->card;

        // Verifica se o cartão existe
        if (!$card) {
            return back()->withErrors(['card' => '❌ Card not found.']);
        }

        $paymentType = $request->payment_type;
        $reference = $request->reference;
        $cvc = $request->cvc;
        $amount = floatval($request->amount);

        // Validação específica de acordo com o tipo de pagamento
        $success = false;
        switch ($paymentType) {
            case 'visa':
                if (!preg_match('/^\d{16}$/', $reference)) {
                    return back()->withErrors(['reference' => '❌ Visa card must have 16 digits.']);
                }
                if (!preg_match('/^\d{3}$/', $cvc)) {
                    return back()->withErrors(['cvc' => '❌ CVC must have 3 digits.']);
                }
                $success = Payment::payWithVisa($reference, $cvc);
                break;

            case 'paypal':
                if (!filter_var($reference, FILTER_VALIDATE_EMAIL)) {
                    return back()->withErrors(['reference' => '❌ Invalid PayPal email.']);
                }
                $success = Payment::payWithPayPal($reference);
                break;

            case 'mbway':
                if (!preg_match('/^9\d{8}$/', $reference)) {
                    return back()->withErrors(['reference' => '❌ Invalid MB WAY number.']);
                }
                $success = Payment::payWithMBway($reference);
                break;
        }

        // Se o pagamento falhar
       if (!$success) {
        return back()->with('alert-type', 'danger')
                        ->with('alert-msg', "Error :)");
        }
        // Atualiza o tipo de pagamento para o banco de dados
        $paymentTypeDB = match ($paymentType) {
            'visa' => 'Visa',
            'paypal' => 'PayPal',
            'mbway' => 'MB WAY',
            default => $paymentType,
        };

        // Atualiza o saldo do cartão
        $card->balance += $amount;
        $card->save();

        // Registra a operação de crédito
        Operation::create([
            'card_id' => $card->id,
            'type' => 'credit',
            'value' => $amount,
            'date' => now()->toDateString(),
            'credit_type' => 'payment',
            'payment_type' => $paymentTypeDB,
            'payment_reference' => $reference,
        ]);

        // Verifica a taxa de inscrição
        $membershipFee = Settings::first()->membership_fee;

        // Se o usuário for 'pending_member' e tiver saldo suficiente para pagar a taxa
        if ($user->type === 'pending_member' && $card->balance >= $membershipFee) {
            // Debita a taxa de inscrição do cartão
            $card->balance -= $membershipFee;
            $card->save();

            // Registra a operação de débito da taxa de inscrição
            Operation::create([
                'card_id' => $card->id,
                'type' => 'debit',
                'value' => $membershipFee,
                'date' => now()->toDateString(),
                'debit_type' => 'membership_fee',
                'payment_type' => $paymentTypeDB,
                'payment_reference' => $reference,
            ]);

            // Atualiza o tipo do usuário para 'member'
            $user->type = 'member';
            $user->save();

            // Envia o email de confirmação de inscrição
            Mail::to($user->email)->send(new MembershipConfirmation($user));
        }

        return redirect()->route('user.card.panel')
                         ->with('success', '🎉 Payment successful!');
    }
}
