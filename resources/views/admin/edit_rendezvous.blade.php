<!-- filepath: resources/views/admin/edit_rendezvous.blade.php -->
<h2>Modifier le statut du rendez-vous #{{ $rdv->id }}</h2>

<form action="{{ route('admin.rendezvous.update', $rdv->id) }}" method="POST">
    @csrf
    <label for="statut">Statut :</label>
    <select name="statut" id="statut">
        <option value="en attente" {{ $rdv->statut == 'en attente' ? 'selected' : '' }}>En attente</option>
        <option value="validé" {{ $rdv->statut == 'validé' ? 'selected' : '' }}>Validé</option>
        <option value="annulé" {{ $rdv->statut == 'annulé' ? 'selected' : '' }}>Annulé</option>
    </select>
    <button type="submit">Enregistrer</button>
</form>

<a href="{{ route('admin.rendezvous') }}">Retour à la liste</a>