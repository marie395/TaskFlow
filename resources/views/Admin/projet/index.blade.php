@extends('layouts.app')
@section('title', 'Projet')
@section('page-title', 'Gestion des projets')
@section('page-subtitle', $projets->total() . ' projet au total')

@section('header-actions')
    <a href="{{ route('admin.projets.create') }}" class="btn-lime px-4 py-2 rounded-xl font-syne font-bold text-xs flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
        </svg>
        Nouveau projet
    </a>
@endsection

@section('content')
<div class="fade-in">
    <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-5">
        @forelse($projets as $projet)
        <div class="card-glass rounded-2xl p-6 hover:border-electric/30 transition-all">

            <!-- Header -->
            <div class="flex items-start justify-between gap-3 mb-4">
                <h3 class="font-syne font-bold text-base leading-snug">{{ $projet->name }}</h3>
                <span class="badge flex-shrink-0"
                      style="background:rgba({{ $projet->statusColor() === 'blue' ? '0,212,255' : ($projet->statusColor() === 'green' ? '74,222,128' : ($projet->statusColor() === 'yellow' ? '255,165,0' : '255,77,77')) }},0.15);
                             color:{{ $projet->statusColor() === 'blue' ? '#00D4FF' : ($projet->statusColor() === 'green' ? '#4ADE80' : ($projet->statusColor() === 'yellow' ? '#FFA500' : '#FF4D4D')) }};">
                    {{ $projet->statusLabel() }}
                </span>
            </div>

            @if($projet->description)
                <p class="text-smoke text-sm leading-relaxed mb-4 line-clamp-2">{{ $projet->description }}</p>
            @endif

            <!-- Progression -->
            <div class="mb-4">
                <div class="flex justify-between text-xs mb-1.5">
                    <span class="text-smoke">Avancement</span>
                    <span class="font-bold text-electric">{{ $projet->progressPercentage() }}%</span>
                </div>
                <div class="h-2 rounded-full" style="background:rgba(255,255,255,0.08);">
                    <div class="h-full rounded-full transition-all"
                         style="background:linear-gradient(90deg,#00D4FF,#C8FF00);width:{{ $projet->progressPercentage() }}%;"></div>
                </div>
            </div>

            <!-- Infos -->
            <div class="flex items-center justify-between text-xs text-smoke mb-4">
                <span>📋 {{ $projet->taches->count() }} tâches</span>
                @if($projet->deadline)
                    <span>📅 {{ \Carbon\Carbon::parse($projet->deadline)->format('d/m/Y') }}</span>
                @endif
            </div>

            <!-- Actions -->
            <div class="flex gap-2 pt-4 border-t border-white/5">
                <a href="{{ route('admin.projets.edit', $projet) }}"
                   class="flex-1 py-2 rounded-xl border border-white/10 text-center text-xs font-syne font-bold hover:border-electric/40 hover:text-electric transition-all flex items-center justify-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                    </svg>
                    Modifier
                </a>

                <form method="POST" action="{{ route('admin.projets.delete', $projet) }}"
                      onsubmit="return confirm('Supprimer ce projet et toutes ses tâches ?')">
                    @csrf @method('DELETE')
                    <button type="submit"
                            class="px-4 py-2 rounded-xl border border-red-500/20 text-red-400 text-xs font-syne font-bold hover:bg-red-500/10 transition-all">
                        Supprimer
                    </button>
                </form>
            </div>
        </div>
        @empty
        <div class="col-span-3 card-glass rounded-2xl p-20 text-center">
            <div class="text-5xl mb-4">📁</div>
            <div class="font-syne font-bold text-lg mb-2">Aucun projet</div>
            <div class="text-smoke text-sm mb-6">Créez votre premier projet pour commencer.</div>
            <a href="{{ route('admin.projets.create') }}" class="btn-lime px-6 py-3 rounded-xl font-syne font-bold text-sm inline-block">
                Créer un projet
            </a>
        </div>
        @endforelse
    </div>

    @if($projets->hasPages())
        <div class="mt-6">{{ $projets->links() }}</div>
    @endif
</div>
@endsection
