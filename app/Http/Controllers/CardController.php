<?php

namespace App\Http\Controllers;

use App\Models\Card;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Operation;
use App\Services\Payment;

class CardController extends Controller
{
    /**
     * Mostrar painel completo com estado de membro e dados do cartão
     */
   public function showCardPanel()
{
    $user = Auth::user();
    $card = $user->card;

    return view('users.card', [
        'user' => $user,
        'card' => $card
    ]);
}

    /**
     * Mostrar apenas o cartão (caso exista)
     */
    public function showCard()
    {
       $user = Auth::user();

if (!$user || !$user->card) {
    return back()->withErrors(['card' => '❌ Cartão não encontrado.']);
}

$card = $user->card;

      

        if (!$card) {
            return back()->with('message', 'Ainda não tens cartão virtual.');
        }

        return view('users.card', compact('card'));
    }

    /**
     * Mostrar histórico de operações do cartão
     */
    public function operations()
    {
$user = Auth::user();

if (!$user || !$user->card) {
    return back()->withErrors(['card' => '❌ Cartão não encontrado.']);
}

$card = $user->card;



        if (!$card) {
            return redirect()->route('user.card.panel')->with('message', 'Ainda não tens cartão.');
        }

        $operations = $card->operations()->latest()->get();

        return view('users.card-operations', compact('operations', 'card'));
    }

    /**
     * Mostrar formulário para carregar saldo
     */
    public function showTopUpForm()
    {
$user = Auth::user();

if (!$user || !$user->card) {
    return back()->withErrors(['card' => '❌ Cartão não encontrado.']);
}

$card = $user->card;


        if (!$card) {
            return redirect()->route('user.card.panel')->with('message', 'Ainda não tens cartão.');
        }

        return view('users.card-topup', compact('card'));

    }

    /**
     * Processar carregamento de saldo
     */
  public function topUp(Request $request)
{
    $request->validate([
        'payment_type' => 'required|in:visa,paypal,mbway',
        'reference' => 'required|string',
        'cvc' => 'nullable|integer',
        'value' => 'required|numeric|min:1'
    ]);

   $user = Auth::user();

if (!$user || !$user->card) {
    return back()->withErrors(['card' => '❌ Cartão não encontrado.']);
}

$card = $user->card;


    if (!$card) {
        return redirect()->route('user.card.panel')->withErrors(['card' => '❌ Cartão não encontrado.']);
    }

    $success = match ($request->payment_type) {
        'visa' => Payment::payWithVisa($request->reference, $request->cvc),
        'paypal' => Payment::payWithPayPal($request->reference),
        'mbway' => Payment::payWithMBway($request->reference),
    };

    if (!$success) {
        return back()->withErrors(['payment' => '❌ Pagamento falhou.']);
    }



    
    // Atualiza o saldo do cartão
    $card->increment('balance', $request->value);
   
   
    $formattedPaymentType = match ($request->payment_type) {
    'visa' => 'Visa',
    'paypal' => 'PayPal',
    'mbway' => 'MB WAY',
};


    // Regista a operação
    Operation::create([
        'card_id' => $card->id,
        'type' => 'credit',
        'value' => $request->value,
        'date' => now(),
        'payment_type' => $formattedPaymentType,
        'payment_reference' => $request->reference,
    ]);

    return redirect()->route('user.card.panel')->with('success', '✅ Saldo carregado com sucesso!');
}
    
}

