@extends('layouts.app')

@section('title', 'Mes Tâches')

@section('content')
<div class="p-6">

    {{-- Header --}}
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Mes Tâches</h1>
        <p class="text-gray-500 text-sm mt-1">Liste de toutes vos tâches assignées</p>
    </div>

    {{-- Filtres --}}
    <div class="bg-blue-100 rounded-xl shadow p-4 mb-6">
    <form method="GET" action="{{ route('employe.taches') }}" class="flex flex-wrap gap-4">

        <select name="status" class="border border-blue-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">

            <option value="">Tous les statuts</option>

            <option value="a_faire" class="font-semibold text-gray-900" {{ request('status') == 'a_faire' ? 'selected' : '' }}>
                À faire
            </option>

            <option value="en_cours" class="font-semibold text-gray-900"
            {{ request('status') == 'en_cours' ? 'selected' : '' }}>
                En cours
            </option>

            <option value="en_revision" class="font-semibold text-gray-900"
            {{ request('status') == 'en_revision' ? 'selected' : '' }}>
                En révision
            </option>

            <option value="termine" class="font-semibold text-gray-900" {{ request('status') == 'termine' ? 'selected' : '' }}>
                Terminée
            </option>

        </select>

            <select name="priorite" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">Toutes les priorités</option>
                <option value="basse" class="font-semibold text-gray-900" {{ request('priorite') == 'basse' ? 'selected' : '' }}>Basse</option>
                <option value="normale" class="font-semibold text-gray-900" {{ request('priorite') == 'normale' ? 'selected' : '' }}>Normale</option>
                <option value="haute" class="font-semibold text-gray-900" {{ request('priorite') == 'haute' ? 'selected' : '' }}>Haute</option>
                <option value="urgente" class="font-semibold text-gray-900" {{ request('priorite') == 'urgente' ? 'selected' : '' }}>Urgente</option>
            </select>

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-700">
                Filtrer
            </button>
            <a href="{{ route('employe.taches') }}" class="text-sm text-gray-500 px-4 py-2 hover:underline">
                Réinitialiser
            </a>
        </form>
    </div>

    {{-- Liste des tâches --}}
    @if($taches->isEmpty())
        <div class="bg-white rounded-xl shadow p-10 text-center">
            <p class="text-gray-400 text-sm">Aucune tâche trouvée.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($taches as $tache)
            <div class="bg-white rounded-xl shadow p-5 hover:shadow-md transition">

                {{-- Priorité + Statut --}}
                <div class="flex justify-between items-center mb-3">
                    @switch($tache->priorite)
                        @case('urgente')
                            <span class="bg-red-100 text-red-700 text-xs px-2 py-1 rounded-full">Urgente</span>
                            @break
                        @case('haute')
                            <span class="bg-orange-100 text-orange-700 text-xs px-2 py-1 rounded-full">Haute</span>
                            @break
                        @case('normale')
                            <span class="bg-blue-100 text-blue-700 text-xs px-2 py-1 rounded-full">Normale</span>
                            @break
                        @case('basse')
                            <span class="bg-gray-100 text-gray-600 text-xs px-2 py-1 rounded-full">Basse</span>
                            @break
                    @endswitch

                    @switch($tache->status)
                        @case('a_faire')
                            <span class="bg-yellow-100 text-yellow-700 text-xs px-2 py-1 rounded-full">À faire</span>
                            @break
                        @case('en_cours')
                            <span class="bg-orange-100 text-orange-700 text-xs px-2 py-1 rounded-full">En cours</span>
                            @break
                        @case('en_revision')
                            <span class="bg-purple-100 text-purple-700 text-xs px-2 py-1 rounded-full">En révision</span>
                            @break
                        @case('termine')
                            <span class="bg-green-100 text-green-700 text-xs px-2 py-1 rounded-full">Terminée</span>
                            @break
                    @endswitch
                </div>

                {{-- Titre --}}
                <h3 class="font-semibold text-gray-800 mb-1">{{ $tache->titre }}</h3>
                <p class="text-xs text-gray-500 mb-3 line-clamp-2">{{ $tache->description ?? '—' }}</p>

                {{-- Projet --}}
                <p class="text-xs text-gray-400 mb-3">
                    📁 {{ $tache->projet->nom ?? '—' }}
                </p>

                {{-- Deadline --}}
                <div class="flex justify-between items-center">
                    <p class="text-xs text-gray-400">
                        📅 {{ $tache->deadline ? \Carbon\Carbon::parse($tache->deadline)->format('d/m/Y') : 'Pas de deadline' }}
                    </p>
                    <a href="{{ route('employe.taches.show', $tache->id) }}"
                       class="text-xs bg-blue-600 text-white px-3 py-1 rounded-lg hover:bg-blue-700">
                        Voir
                    </a>
                </div>

            </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="mt-6">
            {{ $taches->appends(request()->query())->links() }}
        </div>
    @endif

</div>
@endsection
