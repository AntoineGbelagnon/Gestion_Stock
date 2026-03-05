<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class RegisterController extends Controller
{
    public function __construct()
    {
        // only authenticated admins can use this controller (if routes remain)
        $this->middleware(['auth','admin']);
    }

    public function showRegistrationForm()
    {
        // liste des rôles disponibles pour création par l'admin
        $roles = Role::whereIn('slug', ['manager', 'cashier'])->select('id','name','slug')->get();
        return view('auth.register', compact('roles'));
    }

    public function register(Request $request)
    {
        // essentially the same as storeUser - admin creating an account
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'phone_number' => ['required', 'string', 'regex:/^\+?[1-9]\d{1,14}$/'],
            'role_id' => ['required', 'exists:roles,id'],
        ]);

        $role = Role::find($validated['role_id']);
        if (! in_array($role->slug, ['manager', 'cashier'])) {
            return back()->with('error', 'Rôle invalide pour nouvel utilisateur.');
        }

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'phone_number' => $validated['phone_number'],
            'role_id' => $role->id,
            'two_factor_enabled' => false,
        ]);

        return redirect()->route('dashboard.users')->with('success', 'Utilisateur créé.');
    }

}
