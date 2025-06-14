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
    public function index(Request $request)
    {
        $users = User::query()
            ->when($request->type, fn($q) => $q->where('type', $request->type))
            ->when($request->blocked !== null, fn($q) => $q->where('blocked', $request->blocked))
            ->orderBy('type')
            ->orderBy('name')
            ->orderBy('blocked')
            ->paginate(20);

        return view('boardManagement.index', compact('users'));
    }

    public function create()
    {
        $user = new User();
        return view('boardManagement.create', compact('user'));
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

        return redirect()->route('boardManagement.index')
            ->with('message', "Account successfully created and virtual card assigned!")
            ->with('message_type', "message_success");
    }

    public function show(User $user)
    {
        return view('boardManagement.show', compact('user'));
    }

    public function edit(User $user)
    {
        return view('boardManagement.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        if (Auth::user()->id == $user->id &&
            ($request->type !== $user->type || $request->blocked != $user->blocked)) {
            return back()
                ->with('message', "Error: you cannot change your own user type or status.")
                ->with('message_type', "message_error");
        }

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
            if ($user->photo) {
                Storage::delete("public/users/" . $user->photo);
            }
            $photo_path = $request->file('photo')->store("public/users");
            $user->photo = basename($photo_path);
        }

        $user->save();

        return back()
            ->with('message', "Account successfully updated.")
            ->with('message_type', "message_success");
    }

    public function destroy(User $user)
    {
        if (Auth::user()->id === $user->id) {
            return back()
                ->with('message', "You cannot delete your own account.")
                ->with('message_type', "message_error");
        }

        $user->delete();

        return back()
            ->with('message', "Account #{$user->id} deleted successfully.")
            ->with('message_type', "message_success");
    }

    public function block(User $user)
    {
        if (Auth::id() === $user->id) {
            return back()->with('message', "You cannot block your own account.")
                         ->with('message_type', "message_error");
        }

        $user->blocked = !$user->blocked;
        $user->save();

        return back()
            ->with('message', "Account #{$user->id} " . ($user->blocked ? 'blocked' : 'unblocked') . " successfully.")
            ->with('message_type', "message_success");
    }

    public function promote(User $user)
    {
        if (Auth::id() === $user->id) {
            return back()->with('message', "You cannot change your own user type.")
                         ->with('message_type', "message_error");
        }

        $user->type = $user->type === 'board' ? 'member' : 'board';
        $user->save();

        return back()
            ->with('message', "User type updated successfully.")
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
