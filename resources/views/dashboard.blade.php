<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gradient-to-br from-indigo-50 to-blue-100 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-lg sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                </div>
                <!-- Formulaire de choix du type de rendez-vous -->
                <div class="p-8 flex flex-col items-center bg-gradient-to-br from-indigo-100 via-blue-100 to-pink-100 rounded-xl shadow-lg">
                    <form action="{{ route('rendezvous.disponibles') }}" method="GET" class="flex flex-col items-center gap-6 w-full">
                        <label for="type" class="font-semibold text-indigo-700 text-lg mb-2">Type de rendez-vous :</label>
                        <select name="type" id="type" required
                            class="rounded-md border-pink-400 shadow focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 px-6 py-3 text-indigo-700 bg-white font-semibold">
                            <option value="enligne">En ligne</option>
                            <option value="physique">Physique</option>
                            <option value="telephonique">Téléphonique</option>
                            <option value="urgent">Urgent</option>
                        </select>
                       <button type="submit"
    class="mt-4 bg-gradient-to-r from-indigo-600 via-pink-500 to-blue-500 hover:from-indigo-700 hover:via-pink-600 hover:to-blue-600 text-black font-extrabold py-3 px-10 rounded-full shadow-xl border-4 border-indigo-400 text-lg transition duration-200 flex items-center justify-center">
    <svg class="inline w-6 h-6 mr-2 -mt-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M8 17l4 4 4-4m0-5V3"></path>
    </svg>
    Voir les créneaux disponibles
</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
