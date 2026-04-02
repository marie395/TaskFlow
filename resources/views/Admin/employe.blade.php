@extends('layouts.app')
@section('title', 'Employés')
@section('page-title', 'Gestion des employés')
@section('page-subtitle', $employes->count() . ' employés enregistrés')

@section('content')
<div class="fade-in">

    <!-- Stats rapides -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="card-glass rounded-2xl p-5">
            <div class="font-syne font-extrabold text-3xl text-electric">{{ $employes->count() }}</div>
            <div class="text-smoke text-xs mt-1">Total employés</div>
        </div>
        <div class="card-glass rounded-2xl p-5">
            <div class="font-syne font-extrabold text-3xl" style="color:#C8FF00;">
                {{ $employes->where('tasks_count', '>', 0)->count() }}
            </div>
            <div class="text-smoke text-xs mt-1">Avec tâches actives</div>
        </div>
        <div class="card-glass rounded-2xl p-5">
            <div class="font-syne font-extrabold text-3xl text-white">
                {{ $employes->sum('tasks_count') }}
            </div>
            <div class="text-smoke text-xs mt-1">Tâches assignées</div>
        </div>
        <div class="card-glass rounded-2xl p-5">
            <div class="font-syne font-extrabold text-3xl" style="color:#FFA500;">
                {{ $employes->where('tasks_count', 0)->count() }}
            </div>
            <div class="text-smoke text-xs mt-1">Sans tâche</div>
        </div>
    </div>

    <!-- Liste des employés -->
    <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-5">
        @forelse($employes as $employe)
        <div class="card-glass rounded-2xl p-6 hover:border-electric/30 transition-all">

            <!-- Header employé -->
            <div class="flex items-center gap-4 mb-5">
                <div class="w-12 h-12 rounded-xl flex items-center justify-center font-syne font-extrabold text-base flex-shrink-0"
                     style="background: linear-gradient(135deg, rgba(0,212,255,0.2), rgba(200,255,0,0.1)); border: 1px solid rgba(0,212,255,0.3);">
                    {{ strtoupper(substr($employe->name, 0, 2)) }}
                </div>
                <div class="min-w-0">
                    <div class="font-syne font-bold truncate">{{ $employe->name }}</div>
                    <div class="text-smoke text-xs truncate">{{ $employe->poste ?? 'Poste non défini' }}</div>
                </div>
                <!-- Indicateur actif -->
                <div class="ml-auto flex-shrink-0">
                    @if($employe->taches_count > 0)
                        <div class="w-2.5 h-2.5 rounded-full bg-green-400" title="A des tâches actives"></div>
                    @else
                        <div class="w-2.5 h-2.5 rounded-full bg-smoke" title="Aucune tâche"></div>
                    @endif
                </div>
            </div>

            <!-- Email -->
            <div class="flex items-center gap-2 mb-4 text-smoke text-sm">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                <span class="truncate">{{ $employe->email }}</span>
            </div>

            <!-- Tâches count -->
            <div class="flex items-center justify-between p-3 rounded-xl mb-4"
                 style="background: rgba(255,255,255,0.03);">
                <span class="text-smoke text-sm">Tâches assignées</span>
                <span class="font-syne font-bold text-electric">{{ $employe->tasks_count }}</span>
            </div>

            <!-- Actions -->
            <div class="flex gap-2">
                <!-- Voir les tâches de cet employé -->
                <a href="{{ route('admin.taches') }}?assigned={{ $employe->id }}"
                   class="flex-1 py-2.5 rounded-xl border border-white/10 text-center text-xs font-syne font-bold hover:border-electric/40 hover:text-electric transition-all">
                    Voir ses tâches
                </a>

                <!-- Envoyer une notification -->
                <a href="{{ route('admin.Appnotifications') }}?receiver={{ $employe->id }}"
                   class="flex-1 py-2.5 rounded-xl text-center text-xs font-syne font-bold transition-all btn-primary text-white">
                    Notifier
                </a>
            </div>

            <!-- Date d'inscription -->
            <div class="mt-3 text-center text-smoke text-xs">
                Membre depuis {{ $employe->created_at->format('d/m/Y') }}
            </div>
        </div>
        @empty
        <div class="col-span-3 card-glass rounded-2xl p-20 text-center">
            <div class="text-5xl mb-4">👥</div>
            <div class="font-syne font-bold text-lg mb-2">Aucun employé</div>
            <div class="text-smoke text-sm">Les employés inscrits apparaîtront ici.</div>
        </div>
        @endforelse
    </div>
</div>
@endsection
