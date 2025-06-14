<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;
use Livewire\WithFileUploads;

class SettingsController extends Controller
{
    use WithFileUploads;

    public function updateProfileInformation(Request $request)
    {
        $user = Auth::user();

        // Verifica se o usuário é do tipo 'employee'
        if ($user->type == 'employee') {
            // Validação apenas para a password
            $validated = $request->validate([
                'password' => ['required', 'confirmed', Rule::password()],
            ]);
        } else {
            // Validação para 'member' e 'board' que pode editar mais campos
            $validated = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(User::class)->ignore($user->id)],
                'default_delivery_address' => ['nullable', 'string', 'max:255'],
                'nif' => ['nullable', 'digits:9'],
                'default_payment_type' => ['nullable', 'in:visa,paypal,mbway'],
                'default_payment_reference' => ['nullable', 'string', 'max:255'],
                'newPhoto' => ['nullable', 'image', 'max:2048'],
            ]);
        }

        // Atualiza a foto, caso tenha sido enviada
        if ($request->hasFile('newPhoto')) {
            if ($user->photo) {
                Storage::disk('public')->delete($user->photo);
            }
            $user->photo = $request->file('newPhoto')->store('photos', 'public');
        }

        // Preenche os outros campos
        $user->fill($validated);

        // Se o email foi alterado, define email_verified_at como nulo
        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        // Atualiza a variável photo
        $this->photo = $user->photo;

        // Dispara um evento de atualização de perfil
        $this->dispatch('profile-updated', name: $user->name);
    }

    public function resendVerificationNotification()
    {
        $user = Auth::user();

        if ($user->hasVerifiedEmail()) {
            return redirect()->route('dashboard');
        }

        $user->sendEmailVerificationNotification();
        Session::flash('status', 'verification-link-sent');
    }
}
