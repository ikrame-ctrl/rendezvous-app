<?php

namespace App\Http\Controllers;
use App\Models\Utilisateur;
use Illuminate\Http\Request;
use App\Models\Rendezvous;
use App\Notifications\RendezvousValide;

class RendezvousController extends Controller
{
 
public function disponibles(Request $request)
{
    $creneaux = \App\Models\Creneau::all();
    $type = 'tous';
    return view('rendezvous.disponibles', compact('creneaux', 'type'));
}
    public function reserver(Request $request)
{
    // Validation simple
     $request->validate([
        'creneau_id' => 'required|exists:creneau,id', // Mets bien le nom exact de ta table ici
        'client_id' => 'required',
    ]);

    // Création du rendez-vous
    \App\Models\Rendezvous::create([
        'statut' => 'en attente', 
        'created_at' => now(),
        'client_id' => $request->client_id,
        'creneau_id' => $request->creneau_id,
    ]);

    return redirect()->route('dashboard')->with('success', 'Rendez-vous réservé avec succès !');
}
public function index()
{
    $rendezvous = Rendezvous::all();
    return view('admin.rendezvous', compact('rendezvous'));
}
public function edit($id)
{
    $rdv = Rendezvous::findOrFail($id);
    return view('admin.edit_rendezvous', compact('rdv'));
}

public function update(Request $request, $id)
{
    $rdv = Rendezvous::findOrFail($id);
    $rdv->statut = $request->statut;
    $rdv->save();

    if ($rdv->statut === 'validé') {
        $client = Utilisateur::find($rdv->client_id);
        if ($client) {
            $client->notify(new RendezvousValide($rdv));
        }
    }

    return redirect()->route('admin.rendezvous')->with('success', 'Rendez-vous modifié');
}

public function destroy($id)
{
    Rendezvous::destroy($id);
    return redirect()->route('admin.rendezvous')->with('success', 'Rendez-vous supprimé');
}
public function create()
{
    $creneaux = \App\Models\Creneau::where('disponible', 1)->get();
    $clients = \App\Models\Utilisateur::all();
    return view('admin.create_rendezvous', compact('creneaux', 'clients'));
}

public function store(Request $request)
{
    $request->validate([
        'creneau_id' => 'required|exists:creneau,id',
        'client_id' => 'required|exists:utilisateurs,id',
    ]);

    \App\Models\Rendezvous::create([
        'statut' => 'en attente',
        'created_at' => now(),
        'client_id' => $request->client_id,
        'creneau_id' => $request->creneau_id,
    ]);

    return redirect()->route('admin.rendezvous')->with('success', 'Rendez-vous ajouté avec succès !');
}
}


