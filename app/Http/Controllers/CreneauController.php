<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Creneau; // ✅ Import du modèle

class CreneauController extends Controller
{
    // Afficher tous les créneaux
    public function index()
    {
        $creneaux = Creneau::all();
        return view('creneaux.index', compact('creneaux'));
    }

    // Enregistrer un nouveau créneau
   public function store(Request $request)
{
    $validated = $request->validate([
        'date' => 'required|date',
        'heure' => 'required',
    ]);

    // Ajoute le champ 'disponible' par défaut
    $validated['disponible'] = 1;

    Creneau::create($validated);

    return redirect()->back()->with('success', 'Créneau ajouté avec succès.');
}
    public function create()
{
    return view('admin.create_creneau');
}



}
