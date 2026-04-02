@extends('layouts.app')

@section('title', $tache->titre)
@section('page-title', $tache->titre)
@section('page-subtitle', 'Détail de la tâche')

@section('header-actions')
    <a href="{{ route('employe.taches') }}"
       class="flex items-center gap-2 px-4 py-2 rounded-xl text-sm transition-all"
       style="background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.1);">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        Retour
    </a>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 fade-in">

    {{-- ══════════════════════════════════════
         COLONNE GAUCHE : Description + Commentaires
    ══════════════════════════════════════ --}}
    <div class="lg:col-span-2 space-y-6">

        {{-- Description --}}
        <div class="card-glass rounded-2xl p-6">
            <h2 class="font-syne font-bold text-base mb-4 flex items-center gap-2">
                <svg class="w-4 h-4 text-electric" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Description
            </h2>
            <p class="text-smoke text-sm leading-relaxed">
                {{ $tache->description ?? 'Aucune description fournie.' }}
            </p>
        </div>

        {{-- Commentaires --}}
        <div class="card-glass rounded-2xl p-6">
            <h2 class="font-syne font-bold text-base mb-5 flex items-center gap-2">
                <svg class="w-4 h-4 text-electric" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                </svg>
                Commentaires
                <span class="ml-1 text-xs px-2 py-0.5 rounded-full"
                      style="background:rgba(0,212,255,0.1);color:#00D4FF;">
                    {{ $tache->commentaires->count() }}
                </span>
            </h2>

            {{-- Liste commentaires --}}
            @if($tache->commentaires->isEmpty())
                <div class="text-center py-8 text-smoke text-sm">
                    Aucun commentaire pour l'instant.
                </div>
            @else
                <div class="space-y-4 mb-6">
                    @foreach($tache->commentaires as $commentaire)
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-xl flex items-center justify-center text-xs font-bold flex-shrink-0"
                             style="background:rgba(0,212,255,0.15);color:#00D4FF;border:1px solid rgba(0,212,255,0.2);">
                            {{ strtoupper(substr($commentaire->user->name, 0, 2)) }}
                        </div>
                        <div class="flex-1">
                            <div class="flex justify-between items-center mb-1">
                                <p class="text-sm font-medium">{{ $commentaire->user->name }}</p>
                                <p class="text-xs text-smoke">{{ $commentaire->created_at->diffForHumans() }}</p>
                            </div>
                            <p class="text-sm text-smoke leading-relaxed p-3 rounded-xl"
                               style="background:rgba(255,255,255,0.03);border:1px solid rgba(255,255,255,0.06);">
                                {{ $commentaire->contenu }}
                            </p>
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif

            {{-- Formulaire commentaire --}}
            <form method="POST" action="{{ route('employe.taches.commentaire', $tache->id) }}">
                @csrf
                <div class="flex gap-3 items-start">
                    <div class="w-8 h-8 rounded-xl flex items-center justify-center text-xs font-bold flex-shrink-0"
                         style="background:rgba(200,255,0,0.15);color:#C8FF00;border:1px solid rgba(200,255,0,0.2);">
                        {{ strtoupper(substr(Auth::guard('employe')->user()->name, 0, 2)) }}
                    </div>
                    <div class="flex-1">
                        <textarea name="contenu" rows="3"
                                  placeholder="Écrire un commentaire..."
                                  class="input-field resize-none">{{ old('contenu') }}</textarea>
                        @error('contenu')
                            <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                        <div class="flex justify-end mt-2">
                            <button type="submit" class="btn-primary px-4 py-2 rounded-xl text-sm font-medium text-white">
                                Envoyer
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- ══════════════════════════════════════
         COLONNE DROITE : Infos + Statut
    ══════════════════════════════════════ --}}
    <div class="space-y-6">

        {{-- Informations --}}
        <div class="card-glass rounded-2xl p-6">
            <h2 class="font-syne font-bold text-base mb-4">Informations</h2>
            <div class="space-y-4">

                <div class="flex justify-between items-center">
                    <span class="text-smoke text-sm">Projet</span>
                    <span class="text-sm font-medium">{{ $tache->projet->name ?? '—' }}</span>
                </div>

                <div class="flex justify-between items-center">
                    <span class="text-smoke text-sm">Priorité</span>
                    <span class="badge text-xs"
                          style="background:{{ $tache->prioriteCouleur() }}18;color:{{ $tache->prioriteCouleur() }};">
                        {{ $tache->prioriteLabel() }}
                    </span>
                </div>

                <div class="flex justify-between items-center">
                    <span class="text-smoke text-sm">Statut actuel</span>
                    <span class="badge text-xs"
                          style="background:{{ $tache->statusCouleur() }}18;color:{{ $tache->statusCouleur() }};">
                        {{ $tache->statusLabel() }}
                    </span>
                </div>

                <div class="flex justify-between items-center">
                    <span class="text-smoke text-sm">Deadline</span>
                    <span class="text-sm font-medium
                        {{ $tache->deadline && \Carbon\Carbon::parse($tache->deadline)->isPast() && $tache->status !== 'termine' ? 'text-red-400' : '' }}">
                        {{ $tache->deadline ? \Carbon\Carbon::parse($tache->deadline)->format('d/m/Y') : '—' }}
                    </span>
                </div>

                <div class="flex justify-between items-center">
                    <span class="text-smoke text-sm">Créée le</span>
                    <span class="text-sm font-medium">{{ $tache->created_at->format('d/m/Y') }}</span>
                </div>

            </div>
        </div>

        {{-- Mise à jour statut --}}
        <div class="card-glass rounded-2xl p-6">
            <h2 class="font-syne font-bold text-base mb-4">Mettre à jour le statut</h2>

            <form method="POST" action="{{ route('employe.taches.statut', $tache->id) }}">
                @csrf
                @method('PUT')

                <div class="space-y-2 mb-4">
                    @php
                    $statuses = [
                        'a_faire'     => ['label' => 'À faire',      'color' => '#8892A4'],
                        'en_cours'    => ['label' => 'En cours',      'color' => '#FFA500'],
                        'en_revision' => ['label' => 'En révision',   'color' => '#00D4FF'],
                        'termine'     => ['label' => 'Terminée',      'color' => '#C8FF00'],
                    ];
                    @endphp

                    @foreach($statuses as $value => $info)
                    <label class="flex items-center gap-3 p-3 rounded-xl border cursor-pointer transition-all"
                           style="{{ $tache->status === $value
                               ? 'background:'.$info['color'].'12;border-color:'.$info['color'].'44;'
                               : 'background:rgba(255,255,255,0.02);border-color:rgba(255,255,255,0.07);' }}">
                        <input type="radio" name="status" value="{{ $value }}"
                               {{ $tache->status === $value ? 'checked' : '' }}
                               class="hidden">
                        <div class="w-3 h-3 rounded-full flex-shrink-0"
                             style="background:{{ $tache->status === $value ? $info['color'] : 'rgba(255,255,255,0.15)' }};"></div>
                        <span class="text-sm font-medium"
                              style="color:{{ $tache->status === $value ? $info['color'] : '#8892A4' }};">
                            {{ $info['label'] }}
                        </span>
                    </label>
                    @endforeach
                </div>

                <button type="submit" class="btn-primary w-full py-2.5 rounded-xl text-sm font-medium text-white text-center">
                    Mettre à jour
                </button>

            </form>
        </div>

    </div>
</div>
@endsection
