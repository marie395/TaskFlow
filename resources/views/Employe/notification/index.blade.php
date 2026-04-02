@extends('layouts.app')

@section('title', 'Mes Notifications')
@section('page-title', 'Notifications')
@section('page-subtitle', 'Vos alertes et messages récents')

@section('content')
<div class="space-y-6 fade-in">

    {{-- ── Header actions ── --}}
    <div class="flex items-center justify-between">
        <p class="text-smoke text-sm">
            @php $nonLues = $notifications->where('is_read', false)->count(); @endphp
            @if($nonLues > 0)
                <span style="color:#FF4D4D;">{{ $nonLues }} non lue(s)</span>
            @else
                <span class="text-smoke">Tout est lu ✓</span>
            @endif
        </p>

        @if($notifications->isNotEmpty())
        <form method="POST" action="{{ route('employe.notifications.readAll') }}">
            @csrf
            @method('PATCH')
            <button type="submit"
                    class="flex items-center gap-2 px-4 py-2 rounded-xl text-sm transition-all"
                    style="background:rgba(0,212,255,0.08);color:#00D4FF;border:1px solid rgba(0,212,255,0.2);">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Tout marquer comme lu
            </button>
        </form>
        @endif
    </div>

    {{-- ── Liste notifications ── --}}
    @if($notifications->isEmpty())
        <div class="card-glass rounded-2xl p-16 text-center">
            <div class="w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-4"
                 style="background:rgba(136,146,164,0.1);border:1px solid rgba(136,146,164,0.2);">
                <svg class="w-8 h-8 text-smoke" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
            </div>
            <p class="font-syne font-bold text-lg mb-1">Aucune notification</p>
            <p class="text-smoke text-sm">Vous êtes à jour !</p>
        </div>

    @else
        <div class="space-y-3">
            @foreach($notifications as $notif)
            @php
                $typeColors = [
                    'tache'  => '#00D4FF',
                    'alerte' => '#FFA500',
                    'succes' => '#C8FF00',
                    'info'   => '#8892A4',
                ];
                $typeIcons = [
                    'tache'  => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2',
                    'alerte' => 'M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z',
                    'succes' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
                    'info'   => 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
                ];
                $color = $typeColors[$notif->type] ?? '#8892A4';
                $icon  = $typeIcons[$notif->type]  ?? $typeIcons['info'];
            @endphp

            <div class="card-glass rounded-2xl p-5 flex items-start gap-4 transition-all
                        {{ !$notif->is_read ? 'ring-1' : 'opacity-70' }}"
                 style="{{ !$notif->is_read ? 'ring-color:'.$color.'44;border-left:3px solid '.$color.';' : '' }}">

                {{-- Icône type --}}
                <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0"
                     style="background:{{ $color }}18;border:1px solid {{ $color }}33;">
                    <svg class="w-5 h-5" fill="none" stroke="{{ $color }}" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icon }}"/>
                    </svg>
                </div>

                {{-- Contenu --}}
                <div class="flex-1 min-w-0">
                    <div class="flex items-start justify-between gap-4">
                        <div class="min-w-0">
                            <p class="font-semibold text-sm">{{ $notif->titre }}</p>
                            <p class="text-smoke text-sm mt-1">{{ $notif->message }}</p>

                            @if($notif->tache)
                                <a href="{{ route('employe.taches.show', $notif->tache_id) }}"
                                   class="inline-flex items-center gap-1 mt-2 text-xs hover:underline"
                                   style="color:{{ $color }};">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                    </svg>
                                    Voir la tâche : {{ $notif->tache->titre }}
                                </a>
                            @endif
                        </div>

                        <div class="flex flex-col items-end gap-2 flex-shrink-0">
                            <span class="text-xs text-smoke whitespace-nowrap">
                                {{ $notif->created_at->diffForHumans() }}
                            </span>

                            @if(!$notif->is_read)
                                <form method="POST"
                                      action="{{ route('employe.notifications.read', $notif->id) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            class="text-xs hover:underline"
                                            style="color:{{ $color }};">
                                        Marquer comme lu
                                    </button>
                                </form>
                            @else
                                <span class="badge text-xs"
                                      style="background:rgba(136,146,164,0.1);color:#8892A4;">
                                    Lu ✓
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="mt-4">
            {{ $notifications->links() }}
        </div>
    @endif

</div>
@endsection
