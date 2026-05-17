<!-- filepath: resources/views/admin/rendezvous.blade.php -->
<table border="1">
    <tr>
        <th>ID</th>
        <th>Statut</th>
        <th>Date de création</th>
        <th>Client</th>
        <th>Créneau</th>
        <th>Actions</th>
    </tr>
    @foreach($rendezvous as $rdv)
    <tr>
        <td>{{ $rdv->id }}</td>
        <td>{{ $rdv->statut }}</td>
        <td>{{ $rdv->created_at }}</td>
        <td>{{ $rdv->client_id }}</td>
        <td>{{ $rdv->creneau_id ?? '-' }}</td>
        <td>
            <a href="{{ route('admin.rendezvous.edit', $rdv->id) }}">Modifier</a>
            <form action="{{ route('admin.rendezvous.delete', $rdv->id) }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" onclick="return confirm('Supprimer ce rendez-vous ?')">Supprimer</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
<a href="{{ route('admin.rendezvous.create') }}" class="btn btn-primary">Ajouter un rendez-vous</a>