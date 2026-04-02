@extends('layouts.app')
@section('title', 'Notifications')
@section('page-title', 'Notifications')
@section('page-subtitle', 'Envoyez des notifications à vos employés')

@section('content')
<div class="grid lg:grid-cols-5 gap-8 fade-in">

    <!-- Send form -->
    <div class="lg:col-span-2">
        <div class="card-glass rounded-2xl p-6 sticky top-28">
            <h3 class="font-syne font-bold text-lg mb-5 flex items-center gap-2">
                <svg class="w-5 h-5 text-electric" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                </svg>
                Envoyer une notification
            </h3>

            <form method="POST" action="{{ route('admin.Appnotifications.send') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-smoke mb-2">Destinataire *</label>
                    <select name="receiver_id" class="input-field" required>
                        <option value="">-- Choisir un employé --</option>
                        @foreach($employes as $emp)
                            <option value="{{ $emp->id }}" {{ old('receiver_id') == $emp->id ? 'selected' : '' }}>
                                {{ $emp->name }} {{ $emp->poste ? '— '.$emp->poste : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-smoke mb-2">Type *</label>
                    <select name="type" class="input-field" required>
                        <option value="info"    {{ old('type','info')=='info'   ?'selected':'' }}>ℹ️ Information</option>
                        <option value="task"    {{ old('type')=='task'   ?'selected':'' }}>📋 Tâche</option>
                        <option value="alert"   {{ old('type')=='alert'  ?'selected':'' }}>⚠️ Alerte</option>
                        <option value="success" {{ old('type')=='success'?'selected':'' }}>✅ Succès</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-smoke mb-2">Tâche liée (optionnel)</label>
                    <select name="taches_id" class="input-field">
                        <option value="">-- Aucune --</option>
                        @foreach($taches as $tache)
                            <option value="{{ $tache->id }}" {{ old('tache_id') == $tache->id ? 'selected' : '' }}>
                                {{ $tache->title }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-smoke mb-2">Titre *</label>
                    <input type="text" name="title" value="{{ old('title') }}" required
                           class="input-field" placeholder="Titre de la notification">
                </div>

                <div>
                    <label class="block text-sm font-medium text-smoke mb-2">Message *</label>
                    <textarea name="message" rows="4" required class="input-field resize-none"
                              placeholder="Rédigez votre message...">{{ old('message') }}</textarea>
                </div>

                <button type="submit" class="btn-primary w-full py-3 rounded-xl font-syne font-bold text-sm text-white flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                    Envoyer
                </button>
            </form>
        </div>
    </div>

    <!-- Sent notifications list -->
    <div class="lg:col-span-3">
        <h3 class="font-syne font-bold text-lg mb-4">Notifications envoyées</h3>
        <div class="space-y-3">
            @forelse($Appnotifications as $notif)
            <div class="card-glass rounded-xl p-4 flex gap-4">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0"
                     style="background:{{ $notif->typeCouleur() }}15;border:1px solid {{ $notif->typeCouleur() }}33;">
                    <svg class="w-5 h-5" fill="none" stroke="{{ $notif->typeCouleur() }}" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $notif->typeIcon() }}"/>
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-start justify-between gap-2">
                        <div class="font-medium text-sm">{{ $notif->titre }}</div>
                        <div class="text-smoke text-xs flex-shrink-0">{{ $notif->created_at->diffForHumans() }}</div>
                    </div>
                    <div class="text-smoke text-sm mt-1">{{ $notif->message }}</div>
                    <div class="flex items-center gap-3 mt-2">
                        <span class="text-xs" style="color:#00D4FF;">→ {{ $notif->employe->name ?? 'Aucun employé' }}</span>
                        @if(!$notif->is_read)
                            <span class="badge" style="background:rgba(255,165,0,0.1);color:#FFA500;">Non lu</span>
                        @else
                            <span class="badge" style="background:rgba(74,222,128,0.1);color:#4ADE80;">Lu</span>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div class="card-glass rounded-xl p-12 text-center">
                <div class="text-4xl mb-3">📭</div>
                <div class="text-smoke">Aucune notification envoyée pour l'instant.</div>
            </div>
            @endforelse
        </div>
        @if($Appnotifications->hasPages())
            <div class="mt-6">{{ $Appnotifications->links() }}</div>
        @endif
    </div>
</div>
@endsection
