<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Utilisateur;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $user = new Utilisateur();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->mot_de_passe = Hash::make($request->password); // Assure-toi du nom de la colonne
        $user->role = 'client';
        $user->save();

        return redirect('/login')->with('success', 'Compte créé avec succès.');
    }

    public function login(Request $request)
    {
        $credentials = [
            'email' => $request->email,
            'mot_de_passe' => $request->password,
        ];

        $user = Utilisateur::where('email', $credentials['email'])->first();

        if ($user && Hash::check($credentials['mot_de_passe'], $user->mot_de_passe)) {
            Auth::login($user);
            return redirect('/dashboard');
        } else {
            return back()->withErrors([
                'email' => 'Identifiants incorrects.',
            ]);
        }
    }
}
