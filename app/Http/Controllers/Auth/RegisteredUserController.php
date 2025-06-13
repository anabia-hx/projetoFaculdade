<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Card;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class RegisteredUserController extends Controller
{
 
        public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => ['required', 'confirmed', Rules\Password::defaults()],
        'gender' => 'required|in:M,F',
    ]);

    // Cria utilizador como pending_member
    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'gender' => $request->gender,
        'type' => 'pending_member',
    ]);

    // Cria cartão com ID = user.id
    Card::create([
        'id' => $user->id,
        'card_number' => $this->generateUniqueCardNumber(),
        'balance' => 0,
    ]);

    // Envia email de verificação
    $user->sendEmailVerificationNotification();

    // Faz login imediato
    Auth::login($user);

    return redirect()->route('verification.notice');
}
private function generateUniqueCardNumber()
{
    do {
        $number = random_int(100000, 999999);
    } while (\App\Models\Card::where('card_number', $number)->exists());

    return $number;
}
    
}
