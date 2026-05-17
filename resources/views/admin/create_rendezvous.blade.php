<!-- filepath: resources/views/admin/create_rendezvous.blade.php -->
<x-app-layout>
    <x-slot name="header">
        <h2>Ajouter un créneau</h2>
    </x-slot>
    <form action="{{ route('admin.creneaux.store') }}" method="POST">
        @csrf
        <label>Date :</label>
        <input type="date" name="date" required>
        
        <label>Heure :</label>
        <input type="time" name="heure" required>
        
        <button type="submit">Ajouter</button>
    </form>
    
<!-- ...existing code... -->
@if(session('success'))
    <div style="color: green; margin-bottom: 10px;">
        {{ session('success') }}
    </div>
@endif
<!-- ...existing code... -->
</x-app-layout>