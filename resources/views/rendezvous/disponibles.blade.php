<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
Créneaux disponibles : {{ isset($type) ? ucfirst($type) : 'Tous' }}        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto bg-white rounded-xl shadow-lg p-8">
            @if($creneaux->count())
                <table class="min-w-full text-center">
                    <thead>
                        <tr class="bg-indigo-100">
                            <th class="py-2 px-4">Date</th>
                            <th class="py-2 px-4">Heure</th>
                            <th class="py-2 px-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($creneaux as $creneau)
                            <tr class="border-b">
                                <td class="py-2 px-4">{{ $creneau->date }}</td>
                                <td class="py-2 px-4">{{ $creneau->heure }}</td>
                                <td class="py-2 px-4">
<td class="py-2 px-4">
    <form action="{{ route('rendezvous.reserver') }}" method="POST">
        @csrf
        <input type="hidden" name="creneau_id" value="{{ $creneau->id }}">
        <input type="hidden" name="client_id" value="{{ auth()->user()->id }}">
        <button type="submit" class="bg-indigo-500 text-white px-4 py-2 rounded hover:bg-indigo-700 transition">
            Réserver
        </button>
    </form>
</td>                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="text-center text-pink-600 font-bold">Aucun créneau disponible pour ce type.</div>
            @endif
        </div>
    </div>
</x-app-layout>