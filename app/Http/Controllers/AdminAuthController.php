<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Utilisateur;

class AdminAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $user = Utilisateur::where('email', $request->email)
            ->where('role', 'admin')
            ->first();

        if ($user && Hash::check($request->password, $user->password)) {
            session(['is_admin' => true, 'admin_id' => $user->id]);
            return redirect()->route('admin.rendezvous');
        }

        return back()->withErrors(['email' => 'Identifiants incorrects ou accès refusé.']);
    }
}