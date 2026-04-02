@extends('layouts.app')

@section('title', 'Mon Dashboard')

@section('content')
<div class="p-6">

    {{-- Header --}}
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Bonjour, {{ Auth::guard('employe')->user()->name }} 👋</h1>
        <p class="text-gray-500 text-sm mt-1">Voici un aperçu de vos tâches</p>
    </div>

    {{-- Statistiques --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-blue-100 rounded-xl shadow p-5 border-l-4 border-blue-500">
            <p class="text-sm text-gray-500">Total Tâches</p>
            <p class="text-3xl font-bold text-gray-800">{{ $stats['total'] }}</p>
        </div>
        <div class="bg-blue-100 rounded-xl shadow p-5 border-l-4 border-yellow-400">
            <p class="text-sm text-gray-500">À faire</p>
            <p class="text-3xl font-bold text-gray-800">{{ $stats['a_faire'] }}</p>
        </div>
        <div class="bg-blue-100 rounded-xl shadow p-5 border-l-4 border-orange-400">
            <p class="text-sm text-gray-500">En cours</p>
            <p class="text-3xl font-bold text-gray-800">{{ $stats['en_cours'] }}</p>
        </div>
        <div class="bg-blue-100 rounded-xl shadow p-5 border-l-4 border-green-500">
            <p class="text-sm text-gray-500">Terminées</p>
            <p class="text-3xl font-bold text-gray-800">{{ $stats['termines'] }}</p>
        </div>
    </div>

    {{-- Tâches récentes --}}
    <div class="bg-green-100 rounded-xl shadow p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-semibold text-gray-800">Mes tâches récentes</h2>
            <a href="{{ route('employe.taches') }}" class="text-sm text-blue-600 hover:underline">Voir tout →</a>
        </div>

        @if($mesTaches->isEmpty())
            <p class="text-gray-400 text-sm text-center py-8">Aucune tâche assignée pour le moment.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs text-gray-500 uppercase bg-gray-50">
                        <tr>
                            <th class="px-4 py-3">Titre</th>
                            <th class="px-4 py-3">Priorité</th>
                            <th class="px-4 py-3">Statut</th>
                            <th class="px-4 py-3">Deadline</th>
                            <th class="px-4 py-3">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($mesTaches as $tache)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 font-medium text-gray-800">{{ $tache->titre }}</td>
                            <td class="px-4 py-3">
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
                            </td>
                            <td class="px-4 py-3">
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
                            </td>
                            <td class="px-4 py-3 text-gray-500">
                                {{ $tache->deadline ? \Carbon\Carbon::parse($tache->deadline)->format('d/m/Y') : '—' }}
                            </td>
                            <td class="px-4 py-3">
                                <a href="{{ route('employe.taches.show', $tache->id) }}"
                                   class="text-blue-600 hover:underline text-xs">Voir</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- Notifications récentes --}}
    <div class="bg-green-100 rounded-xl shadow p-6 mt-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-semibold text-gray-800">Notifications récentes</h2>
            <a href="{{ route('employe.notifications') }}" class="text-sm text-blue-600 hover:underline">Voir tout →</a>
        </div>

        @if($notifications->isEmpty())
            <p class="text-gray-400 text-sm text-center py-4">Aucune notification.</p>
        @else
            <ul class="divide-y divide-gray-100">
                @foreach($notifications as $notification)
                <li class="py-3 flex items-start gap-3 {{ $notification->is_read ? 'opacity-60' : '' }}">
                    <div class="mt-1">
                        @if($notification->type === 'tache')
                            <span class="text-blue-500">📋</span>
                        @elseif($notification->type === 'alerte')
                            <span class="text-red-500">⚠️</span>
                        @elseif($notification->type === 'succes')
                            <span class="text-green-500">✅</span>
                        @else
                            <span class="text-gray-400">ℹ️</span>
                        @endif
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-800">{{ $notification->titre }}</p>
                        <p class="text-xs text-gray-500">{{ $notification->message }}</p>
                        <p class="text-xs text-gray-400 mt-1">{{ $notification->created_at->diffForHumans() }}</p>
                    </div>
                </li>
                @endforeach
            </ul>
        @endif
    </div>

</div>
@endsection
