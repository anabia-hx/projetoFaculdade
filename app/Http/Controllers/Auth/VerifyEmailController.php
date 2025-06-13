<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;
use App\Models\Card;

class VerifyEmailController extends Controller
{
    /**
     * Mark the authenticated user's email address as verified.
     */
    public function __invoke(EmailVerificationRequest $request): RedirectResponse
    {
        
        $user = $request->user();

        // Já verificado
        if ($user->hasVerifiedEmail()) {
            return redirect()->intended(route('dashboard', absolute: false) . '?verified=1');
        }

        // Verifica o email
        if ($user->markEmailAsVerified()) {
            event(new Verified($user));

            // Se não tiver cartão, cria-o
            if (!$user->card) {
                Card::create([
                    'id' => $user->id,
                    'card_number' => $this->generateUniqueCardNumber(),
                    'balance' => 0,
                ]);
            }

            // Se o tipo for vazio, muda para 'pending_member'
            if (!$user->type) {
                $user->type = 'pending_member';
                $user->save();
            }
        }

        return redirect()->intended(route('dashboard', absolute: false) . '?verified=1');
    }

    private function generateUniqueCardNumber()
    {
        do {
            $number = random_int(100000, 999999);
        } while (Card::where('card_number', $number)->exists());

        return $number;
    }
}
