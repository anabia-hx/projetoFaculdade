<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        // Validação dos dados
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'gender' => 'required|in:M,F',
            'default_delivery_address' => 'nullable|string|max:255',
            'nif' => 'nullable|digits:9',
            'photo' => 'nullable|image|max:2048',
            'default_payment_type' => 'nullable|string|max:255',
            'default_payment_reference' => 'nullable|string|max:255',
        ]);

        // ✅ Corrigir formatação do tipo de pagamento para coincidir com o ENUM da base de dados
        $formattedPaymentType = match (strtolower($request->default_payment_type)) {
            'visa' => 'Visa',
            'paypal' => 'PayPal',
            'mbway' => 'MB WAY',
            default => null,
        };

        // Armazenar a foto (se fornecida)
        $photoPath = $request->hasFile('photo')
            ? $request->file('photo')->store('photos', 'public')
            : null;

        // Criar o utilizador
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'gender' => $request->gender,
            'default_delivery_address' => $request->default_delivery_address,
            'nif' => $request->nif,
            'photo' => $photoPath,
            'default_payment_type' => $formattedPaymentType,
            'default_payment_reference' => $request->default_payment_reference,
            'type' => 'pending_member',
        ]);

        // Enviar email de verificação
        $user->sendEmailVerificationNotification();

        // Fazer login automaticamente
        Auth::login($user);

        return redirect()->route('verification.notice');
    }
}
