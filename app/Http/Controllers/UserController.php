<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::orderBy('type')->orderBy('name')->orderBy('blocked')->paginate(20);
        return view('users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = new User();
        return view('users.create', compact('user'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user = User::create($validated);

        if ($request->hasFile('photo')) {
            $photo_path = $request->file('photo')->store("public/users");
            $user->photo = basename($photo_path);
            $user->save();
        }

        return redirect()->route('users.index')
            ->with('message', "User account successfully created!")
            ->with('message_type', "message_success");
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        
        return view('users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        if(Auth::user()->id == $user->id && ($request->block != $user->block || $request->type != $user->type))
        {
            return back()
                ->with('message', "Error updating user account.")
                ->with('message_type', "message_error");
        }

        try
        {
            $validated = $request->validated();

            if($request->filled('password'))
            {
                $validated['password'] = Hash::make($request->password);
            }
            else
            {
                $validated['password'] = $user->password;
            }

            $user->fill($validated);

            if($request->hasFile('photo') != null)
            {
                Storage::delete("public/users/" . $user->photo);
                $photo_path = $request->file('photo')->store("public/users");
                $user->foto_url= basename($photo_path);
            }

            $user->update();

            return back()
                ->with('message', "User account successfully updated!")
                ->with('message_type', "message_success");

        }
        catch(\Exception $e)
        {
            // WithInput() is used in case request goes through validators without a problem but fails to create user
            return back()->withInput()
                ->with('message', "Error updating user account.")
                ->with('message_type', "message_error");
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        if(Auth::user()->id == $user->id)
        {
            return back()
                ->with('message', "Error deleting user account.")
                ->with('message_type', "message_error");
        }

        try
        {
            $old_id = $user->id;
            $user->delete();

            return back()
                ->with('message', "User #$old_id successfully deleted!")
                ->with('message_type', "message_success");
        }
        catch(\Exception $e)
        {
            return back()->withInput()
                ->with('message', "Error deleting user account.")
                ->with('message_type', "message_error");
        }
    }
}
