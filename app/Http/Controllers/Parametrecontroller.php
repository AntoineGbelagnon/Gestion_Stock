<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ParametreController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('parametres.index', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        // Changement de mot de passe
        if ($request->filled('current_password')) {
            $request->validate([
                'current_password'      => ['required', function($attr, $val, $fail) use ($user) {
                    if (!Hash::check($val, $user->password)) $fail('Mot de passe actuel incorrect.');
                }],
                'password'              => 'required|string|min:8|confirmed',
            ], [
                'password.confirmed' => 'Les mots de passe ne correspondent pas.',
                'password.min'       => 'Le mot de passe doit contenir au moins 8 caractères.',
            ]);

            $user->update(['password' => Hash::make($request->password)]);
            return redirect()->route('parametres.index')->with('success', 'Mot de passe mis à jour avec succès.');
        }

        // Mise à jour du profil
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'email'        => 'required|email|unique:users,email,' . $user->id,
            'phone_number' => 'nullable|string|max:20',
        ], [
            'name.required'  => 'Le nom est obligatoire.',
            'email.required' => 'L\'email est obligatoire.',
            'email.unique'   => 'Cet email est déjà utilisé.',
        ]);

        $user->update($validated);
        return redirect()->route('parametres.index')->with('success', 'Profil mis à jour avec succès.');
    }
}