<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rendezvous; // <-- AJOUTE CETTE LIGNE

class AdminController extends Controller
{
    public function index()
    {
        $rendezvous = Rendezvous::all();
        return view('admin.rendezvous', compact('rendezvous'));
    }

    public function changerStatut($id, Request $request)
    {
        // ...
        return back()->with('success', 'Statut modifié');
    }
}