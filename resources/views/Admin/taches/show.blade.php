@extends('layouts.app')
@section('title', $tache->titre)
@section('page-title', $tache->titre)
@section('page-subtitle', 'Projet : ' . ($tache->projet->name ?? '—'))

@section('header-actions')
    <a href="{{ route('admin.taches.edit', $tache) }}" class="btn-primary px-4 py-2 rounded-xl font-syne font-bold text-xs text-white flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
        </svg>
        Modifier
    </a>
    <a href="{{ route('admin.taches') }}" class="px-4 py-2 rounded-xl border border-white/15 text-xs font-medium hover:border-white/30 transition-all">
        ← Retour
    </a>
@endsection

@section('content')
<div class="grid lg:grid-cols-3 gap-8 fade-in">

    <!-- Contenu principal -->
    <div class="lg:col-span-2 space-y-6">

        <!-- Détail tâche -->
        <div class="card-glass rounded-2xl p-6">
            <div class="flex flex-wrap items-center gap-3 mb-5">
                <span class="badge" style="background:{{ $tache->prioriteCouleur() }}18;color:{{ $tache->prioriteCouleur() }};">
                    {{ $tache->prioriteLabel() }}
                </span>
                <span class="badge" style="background:{{ $tache->statusCouleur() }}18;color:{{ $tache->statusCouleur() }};">
                    {{ $tache->statusLabel() }}
                </span>
                @if($tache->deadline)
                    <span class="text-smoke text-xs flex items-center gap-1">
                        📅 {{ \Carbon\Carbon::parse($tache->deadline)->format('d/m/Y') }}
                        @if(\Carbon\Carbon::parse($tache->deadline)->isPast() && $tache->status !== 'termine')
                            <span class="badge ml-1" style="background:rgba(255,77,77,0.15);color:#FF4D4D;">En retard</span>
                        @endif
                    </span>
                @endif
            </div>

            @if($tache->description)
                <p class="text-smoke leading-relaxed">{{ $tache->description }}</p>
            @else
                <p class="text-smoke italic text-sm">Aucune description fournie.</p>
            @endif

            <div class="mt-5 pt-5 border-t border-white/5 flex flex-wrap items-center gap-4 text-sm text-smoke">
                <span>Créé par <strong class="text-white">{{ $tache->administrateur->name ?? '—' }}</strong></span>
                <span>•</span>
                <span>{{ $tache->created_at->format('d/m/Y à H:i') }}</span>
            </div>
        </div>

        <!-- Commentaires (lecture seule pour admin) -->
        <div class="card-glass rounded-2xl p-6">
            <h3 class="font-syne font-bold mb-5 flex items-center gap-2">
                <svg class="w-5 h-5 text-electric" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                </svg>
                Commentaires ({{ $tache->commentaires->count() }})
            </h3>

            <div class="space-y-4">
                @forelse($tache->commentaires->sortByDesc('created_at') as $commentaire)
                <div class="flex gap-3">
                    <div class="w-9 h-9 rounded-xl flex items-center justify-center text-xs font-bold flex-shrink-0"
                         style="background:rgba(0,212,255,0.15);color:#00D4FF;">
                        {{ strtoupper(substr($commentaire->user->name ?? '?', 0, 2)) }}
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="font-medium text-sm">{{ $commentaire->user->name ?? 'Inconnu' }}</span>
                            <span class="text-smoke text-xs">{{ $commentaire->created_at->diffForHumans() }}</span>
                        </div>
                        <div class="text-smoke text-sm leading-relaxed p-3 rounded-xl"
                             style="background:rgba(255,255,255,0.03);">
                            {{ $commentaire->contenu }}
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center text-smoke text-sm py-8">
                    <div class="text-3xl mb-2">💬</div>
                    Aucun commentaire sur cette tâche.
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Sidebar infos -->
    <div class="space-y-4">

        <!-- Employé assigné -->
        <div class="card-glass rounded-2xl p-5">
            <div class="text-smoke text-xs font-semibold uppercase tracking-wider mb-4">Assigné à</div>
            @if($tache->employe)
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-xl flex items-center justify-center font-syne font-bold"
                         style="background:linear-gradient(135deg,rgba(0,212,255,.2),rgba(200,255,0,.1));border:1px solid rgba(0,212,255,.3);">
                        {{ strtoupper(substr($tache->employe->name, 0, 2)) }}
                    </div>
                    <div>
                        <div class="font-medium text-sm">{{ $tache->employe->name }}</div>
                        <div class="text-smoke text-xs">{{ $tache->employe->poste ?? 'Employé' }}</div>
                        <div class="text-smoke text-xs">{{ $tache->employe->email }}</div>
                    </div>
                </div>
            @else
                <div class="text-smoke text-sm">Aucun employé assigné.</div>
            @endif
        </div>

        <!-- Projet -->
        <div class="card-glass rounded-2xl p-5">
            <div class="text-smoke text-xs font-semibold uppercase tracking-wider mb-3">Projet</div>
            <div class="font-medium mb-3">{{ $tache->projet->name ?? '—' }}</div>
            @if($tache->projet)
                <div class="flex justify-between text-xs text-smoke mb-1.5">
                    <span>Avancement projet</span>
                    <span>{{ $tache->projet->progressPercentage() }}%</span>
                </div>
                <div class="h-1.5 rounded-full" style="background:rgba(255,255,255,0.1);">
                    <div class="h-full rounded-full" style="background:linear-gradient(90deg,#00D4FF,#C8FF00);width:{{ $tache->projet->progressPercentage() }}%;"></div>
                </div>
            @endif
        </div>

        <!-- Détails -->
        <div class="card-glass rounded-2xl p-5">
            <div class="text-smoke text-xs font-semibold uppercase tracking-wider mb-4">Détails</div>
            <div class="space-y-3 text-sm">
                <div class="flex justify-between">
                    <span class="text-smoke">Priorité</span>
                    <span style="color:{{ $tache->prioriteCouleur() }};">{{ $tache->prioriteLabel() }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-smoke">Statut</span>
                    <span style="color:{{ $tache->statusCouleur() }};">{{ $tache->statusLabel() }}</span>
                </div>
                @if($tache->deadline)
                <div class="flex justify-between">
                    <span class="text-smoke">Échéance</span>
                    <span>{{ \Carbon\Carbon::parse($tache->deadline)->format('d/m/Y') }}</span>
                </div>
                @endif
                <div class="flex justify-between">
                    <span class="text-smoke">Commentaires</span>
                    <span>{{ $tache->commentaires->count() }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-smoke">Créé le</span>
                    <span>{{ $tache->created_at->format('d/m/Y') }}</span>
                </div>
            </div>
        </div>

        <!-- Actions rapides -->
        <div class="card-glass rounded-2xl p-5 space-y-2">
            <div class="text-smoke text-xs font-semibold uppercase tracking-wider mb-3">Actions</div>
            <a href="{{ route('admin.taches.edit', $tache) }}"
               class="flex items-center gap-3 p-3 rounded-xl hover:bg-white/5 transition-colors text-sm">
                <svg class="w-4 h-4 text-electric" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                </svg>
                Modifier la tâche
            </a>
            <form method="POST" action="{{ route('admin.taches.delete', $tache) }}"
                  onsubmit="return confirm('Supprimer définitivement cette tâche ?')">
                @csrf @method('DELETE')
                <button type="submit" class="w-full flex items-center gap-3 p-3 rounded-xl hover:bg-red-500/10 transition-colors text-sm text-red-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                    Supprimer la tâche
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
