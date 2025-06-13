<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Card;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('type')->orderBy('name')->orderBy('blocked')->paginate(20);
        return view('users.index', compact('users'));
    }

    public function create()
    {
        $user = new User();
        return view('users.create', compact('user'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'type' => 'required|in:employee,member,pending_member,board',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        $user = User::create($validated);

        if ($request->hasFile('photo')) {
            $photo_path = $request->file('photo')->store("public/users");
            $user->photo = basename($photo_path);
            $user->save();
        }

        Card::create([
            'id' => $user->id,
            'card_number' => $this->generateUniqueCardNumber(),
            'balance' => 0,
        ]);

        return redirect()->route('users.index')
            ->with('message', "Conta criada com sucesso e cartão virtual atribuído!")
            ->with('message_type', "message_success");
    }

    public function show(User $user)
    {
        
        return view('users.show', compact('user'));
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        if (Auth::user()->id == $user->id && ($request->block != $user->block || $request->type != $user->type)) {
            return back()
                ->with('message', "Erro ao atualizar conta.")
                ->with('message_type', "message_error");
        }

        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
                'password' => 'nullable|string|min:8|confirmed',
                'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'type' => 'required|in:employee,member,pending_member,board',
            ]);

            if ($request->filled('password')) {
                $validated['password'] = Hash::make($request->password);
            } else {
                $validated['password'] = $user->password;
            }

            $user->fill($validated);

            if ($request->hasFile('photo')) {
                Storage::delete("public/users/" . $user->photo);
                $photo_path = $request->file('photo')->store("public/users");
                $user->photo = basename($photo_path);
            }

            $user->save();

            return back()
                ->with('message', "Conta atualizada com sucesso.")
                ->with('message_type', "message_success");

        } catch (\Exception $e) {
            return back()->withInput()
                ->with('message', "Erro ao atualizar a conta.")
                ->with('message_type', "message_error");
        }
    }

    public function destroy(User $user)
    {
        if (Auth::user()->id == $user->id) {
            return back()
                ->with('message', "Não é possível apagar a própria conta.")
                ->with('message_type', "message_error");
        }

        try {
            $old_id = $user->id;
            $user->delete();

            return back()
                ->with('message', "Conta #$old_id apagada com sucesso.")
                ->with('message_type', "message_success");

        } catch (\Exception $e) {
            return back()->withInput()
                ->with('message', "Erro ao apagar a conta.")
                ->with('message_type', "message_error");
        }
    }

    public function block(User $user)
    {
        $user->block = !$user->block;
        $user->save();

        return back()
            ->with('message', "Conta #{$user->id} " . ($user->block ? 'bloqueada' : 'desbloqueada') . " com sucesso.")
            ->with('message_type', "message_success");
    }

    private function generateUniqueCardNumber()
    {
        do {
            $number = random_int(100000, 999999);
        } while (Card::where('card_number', $number)->exists());

        return $number;
    }
}
