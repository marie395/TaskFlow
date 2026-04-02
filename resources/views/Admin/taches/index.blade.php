@extends('layouts.app')
@section('title', 'Tâches')
@section('page-title', 'Gestion des tâches')
@section('page-subtitle', $taches->total() . ' tâches au total')

@section('header-actions')
    <a href="{{ route('admin.tache.create') }}"
       class="btn-lime px-4 py-2 rounded-xl font-syne font-bold text-xs flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
        </svg>
        Nouvelle tâche
    </a>
@endsection

@section('content')
<div class="fade-in">

    <!-- Tableau -->
    <div class="card-glass rounded-2xl overflow-hidden">
        <table class="w-full">
            <thead>
                <tr class="border-b border-white/5">
                    <th class="text-left px-6 py-4 text-smoke text-xs font-semibold uppercase tracking-wider">Tâche</th>
                    <th class="text-left px-6 py-4 text-smoke text-xs font-semibold uppercase tracking-wider">Projet</th>
                    <th class="text-left px-6 py-4 text-smoke text-xs font-semibold uppercase tracking-wider">Assigné à</th>
                    <th class="text-left px-6 py-4 text-smoke text-xs font-semibold uppercase tracking-wider">Priorité</th>
                    <th class="text-left px-6 py-4 text-smoke text-xs font-semibold uppercase tracking-wider">Statut</th>
                    <th class="text-left px-6 py-4 text-smoke text-xs font-semibold uppercase tracking-wider">Échéance</th>
                    <th class="px-6 py-4"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @forelse($taches as $tache)
                <tr class="hover:bg-white/[0.02] transition-colors">

                    <!-- Titre + description -->
                    <td class="px-6 py-4">
                        <div class="font-medium text-sm">{{ $tache->titre }}</div>
                        @if($tache->description)
                            <div class="text-smoke text-xs mt-0.5 truncate max-w-[200px]">
                                {{ $tache->description }}
                            </div>
                        @endif
                    </td>

                    <!-- Projet -->
                    <td class="px-6 py-4">
                        <span class="text-sm text-smoke">{{ $tache->projet->name ?? '—' }}</span>
                    </td>

                    <!-- Assigné à -->
                    <td class="px-6 py-4">
                        @if($tache->employe)
                            <div class="flex items-center gap-2">
                                <div class="w-7 h-7 rounded-lg flex items-center justify-center text-xs font-bold flex-shrink-0"
                                     style="background:rgba(0,212,255,.15);color:#00D4FF;">
                                    {{ strtoupper(substr($tache->employe->name, 0, 2)) }}
                                </div>
                                <span class="text-sm">{{ $tache->employe->name }}</span>
                            </div>
                        @else
                            <span class="text-smoke text-sm">—</span>
                        @endif
                    </td>

                    <!-- Priorité -->
                    <td class="px-6 py-4">
                        <span class="badge"
                              style="background:{{ $tache->prioriteCouleur() }}18;color:{{ $tache->prioriteCouleur() }};">
                            {{ $tache->prioriteLabel() }}
                        </span>
                    </td>

                    <!-- Statut -->
                    <td class="px-6 py-4">
                        <span class="badge"
                              style="background:{{ $tache->statusCouleur() }}18;color:{{ $tache->statusCouleur() }};">
                            {{ $tache->statusLabel() }}
                        </span>
                    </td>

                    <!-- Échéance -->
                    <td class="px-6 py-4">
                        @if($tache->deadline)
                            <span class="text-smoke text-sm
                                {{ \Carbon\Carbon::parse($tache->deadline)->isPast() && $tache->status !== 'termine' ? 'text-red-400' : '' }}">
                                {{ \Carbon\Carbon::parse($tache->deadline)->format('d/m/Y') }}
                            </span>
                        @else
                            <span class="text-smoke text-sm">—</span>
                        @endif
                    </td>

                    <!-- Actions -->
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-1">

                            <!-- Voir -->
                            <a href="{{ route('admin.taches.show', $tache) }}"
                               class="w-8 h-8 rounded-lg flex items-center justify-center hover:bg-white/10 transition-colors"
                               title="Voir le détail">
                                <svg class="w-4 h-4 text-smoke" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </a>

                            <!-- Modifier -->
                            <a href="{{ route('admin.taches.edit', $tache) }}"
                               class="w-8 h-8 rounded-lg flex items-center justify-center hover:bg-electric/10 transition-colors"
                               title="Modifier">
                                <svg class="w-4 h-4 text-electric" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                </svg>
                            </a>

                            <!-- Supprimer -->
                            <form method="POST" action="{{ route('admin.taches.delete', $tache) }}"
                                  onsubmit="return confirm('Supprimer définitivement cette tâche ?')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        class="w-8 h-8 rounded-lg flex items-center justify-center hover:bg-red-500/10 transition-colors"
                                        title="Supprimer">
                                    <svg class="w-4 h-4 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </form>

                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-20 text-center">
                        <div class="text-4xl mb-3">📋</div>
                        <div class="font-syne font-bold text-lg mb-2">Aucune tâche</div>
                        <div class="text-smoke text-sm mb-6">Créez votre première tâche et assignez-la à un employé.</div>
                        <a href="{{ route('admin.tache.create') }}"
                           class="btn-lime px-6 py-3 rounded-xl font-syne font-bold text-sm inline-block">
                            Créer une tâche
                        </a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($taches->hasPages())
        <div class="mt-6">{{ $taches->links() }}</div>
    @endif

</div>
@endsection
