@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Vue d\'ensemble de votre entreprise')

@section('header-actions')
    <a href="{{ route('admin.tache.create') }}" class="btn-lime px-4 py-2 rounded-xl font-syne font-bold text-xs flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
        Nouvelle tâche
    </a>
@endsection

@section('content')
<div class="space-y-8 fade-in">

    <!-- Stats cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        @php
        $cards = [
            ['label'=>'Projets actifs',   'value'=>$stats['projets'],  'color'=>'#00D4FF', 'icon'=>'M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10'],
            ['label'=>'Total tâches',     'value'=>$stats['taches'],     'color'=>'#C8FF00', 'icon'=>'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2'],
            ['label'=>'Employés',         'value'=>$stats['employes'], 'color'=>'#FFA500', 'icon'=>'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
            ['label'=>'Tâches terminées','value'=>$stats['done']??0,      'color'=>'#4ADE80', 'icon'=>'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
        ];
        @endphp
        @foreach($cards as $card)
        <div class="card-glass rounded-2xl p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center"
                     style="background:{{ $card['color'] }}18;border:1px solid {{ $card['color'] }}33;">
                    <svg class="w-5 h-5" fill="none" stroke="{{ $card['color'] }}" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $card['icon'] }}"/>
                    </svg>
                </div>
            </div>
            <div class="font-syne font-extrabold text-3xl" style="color:{{ $card['color'] }};">{{ $card['value'] }}</div>
            <div class="text-smoke text-xs mt-1">{{ $card['label'] }}</div>
        </div>
        @endforeach
    </div>

    <div class="grid lg:grid-cols-2 gap-6">
        <!-- Projets récents -->
        <div class="card-glass rounded-2xl p-6">
            <div class="flex items-center justify-between mb-5">
                <h3 class="font-syne font-bold">Projets récents</h3>
                <a href="{{ route('admin.projets') }}" class="text-electric text-xs hover:underline">Voir tous →</a>
            </div>
            <div class="space-y-3">
                @forelse($projetsRecents as $projet)
                <div class="flex items-center gap-4 p-3 rounded-xl" style="background:rgba(255,255,255,0.03);">
                    <div class="flex-1 min-w-0">
                        <div class="font-medium text-sm truncate">{{ $projet->name }}</div>
                        <div class="text-smoke text-xs mt-1">{{ $projet->taches->count() }} tâches</div>
                    </div>
                    <div class="text-right flex-shrink-0">
                        <div class="text-xs font-bold" style="color:#00D4FF;">{{ $projet->progressPercentage() }}%</div>
                        <div class="w-16 h-1.5 rounded-full mt-1" style="background:rgba(255,255,255,0.1);">
                            <div class="h-full rounded-full" style="background:linear-gradient(90deg,#00D4FF,#C8FF00);width:{{ $projet->progressPercentage() }}%;"></div>
                        </div>
                    </div>
                </div>
                @empty
                <p class="text-smoke text-sm text-center py-6">Aucun projet pour l'instant.</p>
                @endforelse
            </div>
        </div>

        <!-- Tâches récentes -->
        <div class="card-glass rounded-2xl p-6">
            <div class="flex items-center justify-between mb-5">
                <h3 class="font-syne font-bold">Tâches récentes</h3>
                <a href="{{ route('admin.taches') }}" class="text-electric text-xs hover:underline">Voir toutes →</a>
            </div>
            <div class="space-y-2">
                @forelse($tachesRecentes as $tache)
                <div class="flex items-center gap-3 p-3 rounded-xl" style="background:rgba(255,255,255,0.03);">
                    <div class="w-2 h-2 rounded-full flex-shrink-0" style="background:{{ $tache->prioriteCouleur() }};"></div>
                    <div class="flex-1 min-w-0">
                        <div class="text-sm truncate">{{ $tache->title }}</div>
                        <div class="text-smoke text-xs">{{ $tache->assignee?->name ?? 'Non assigné' }}</div>
                    </div>
                    <span class="badge flex-shrink-0"
                          style="background:{{ $tache->statusCouleur() }}18;color:{{ $tache->statusCouleur() }};">
                        {{ $tache->statusLabel() }}
                    </span>
                </div>
                @empty
                <p class="text-smoke text-sm text-center py-6">Aucune tâche pour l'instant.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Quick actions -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <a href="{{ route('admin.projets.create') }}" class="card-glass rounded-2xl p-5 text-center hover:border-electric/30 transition-all group">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center mx-auto mb-3"
                 style="background:rgba(0,212,255,0.1);">
                <svg class="w-5 h-5 text-electric" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            </div>
            <div class="font-syne font-bold text-sm">Nouveau projet</div>
        </a>
        <a href="{{ route('admin.tache.create') }}" class="card-glass rounded-2xl p-5 text-center hover:border-lime/30 transition-all group" style="--tw-border-opacity:1;">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center mx-auto mb-3"
                 style="background:rgba(200,255,0,0.1);">
                <svg class="w-5 h-5" fill="none" stroke="#C8FF00" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            </div>
            <div class="font-syne font-bold text-sm">Nouvelle tâche</div>
        </a>
        <a href="{{ route('admin.Appnotifications') }}" class="card-glass rounded-2xl p-5 text-center hover:border-orange-500/30 transition-all">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center mx-auto mb-3"
                 style="background:rgba(255,165,0,0.1);">
                <svg class="w-5 h-5" fill="none" stroke="#FFA500" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5"/></svg>
            </div>
            <div class="font-syne font-bold text-sm">Envoyer notif</div>
        </a>
        <a href="{{ route('admin.employes') }}" class="card-glass rounded-2xl p-5 text-center hover:border-green-500/30 transition-all">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center mx-auto mb-3"
                 style="background:rgba(74,222,128,0.1);">
                <svg class="w-5 h-5" fill="none" stroke="#4ADE80" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
            <div class="font-syne font-bold text-sm">Voir employés</div>
        </a>
    </div>
</div>
@endsection
