@extends('layouts.app')
@section('title', 'Nouvelle tâche')
@section('page-title', 'Créer une tâche')
@section('page-subtitle', 'Remplissez le formulaire et assignez la tâche à un employé')

@section('content')
<div class="max-w-2xl fade-in">
    <div class="card-glass rounded-2xl p-8">
        <form method="POST" action="{{ route('admin.taches.store') }}" class="space-y-6">
            @csrf

            <!-- Titre -->
            <div>
                <label class="block text-sm font-medium text-smoke mb-2">
                    Titre de la tâche <span class="text-red-400">*</span>
                </label>
                <input type="text" name="titre" value="{{ old('titre') }}" required
                       class="input-field"
                       placeholder="Ex: Développer le module de paiement">
            </div>

            <!-- Description -->
            <div>
                <label class="block text-sm font-medium text-smoke mb-2">Description</label>
                <textarea name="description" rows="4" class="input-field resize-none"
                          placeholder="Décrivez en détail ce que l'employé doit faire...">{{ old('description') }}</textarea>
            </div>

            <!-- Projet + Assigné à -->
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-smoke mb-2">
                        Projet <span class="text-red-400">*</span>
                    </label>
                    <select name="projet_id" class="input-field" required>
                        <option value="">-- Choisir un projet --</option>
                        @foreach($projets as $projet)
                            <option value="{{ $projet->id }}"
                                {{ old('projet_id') == $projet->id ? 'selected' : '' }}>
                                {{ $projet->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-smoke mb-2">Assigner à</label>
                    <select name="employe_id" class="input-field">
                        <option value="">-- Non assigné --</option>
                        @foreach($employes as $employe)
                            <option value="{{ $employe->id }}"
                                {{ old('employe_id') == $employe->id ? 'selected' : '' }}>
                                {{ $employe->name }}
                                {{ $employe->poste ? '— ' . $employe->poste : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Priorité + Statut -->
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-smoke mb-2">
                        Priorité <span class="text-red-400">*</span>
                    </label>
                    <select name="priorite" class="input-field" required>
                        <option value="basse"   {{ old('priorite')         == 'basse'   ? 'selected' : '' }}>🟢 Basse</option>
                        <option value="normale" {{ old('priorite','normale')== 'normale' ? 'selected' : '' }}>🔵 Normale</option>
                        <option value="haute"   {{ old('priorite')         == 'haute'   ? 'selected' : '' }}>🟠 Haute</option>
                        <option value="urgente" {{ old('priorite')         == 'urgente' ? 'selected' : '' }}>🔴 Urgente</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-smoke mb-2">
                        Statut <span class="text-red-400">*</span>
                    </label>
                    <select name="status" class="input-field" required>
                        <option value="a_faire"     {{ old('status','a_faire') == 'a_faire'     ? 'selected' : '' }}>À faire</option>
                        <option value="en_cours"    {{ old('status')           == 'en_cours'    ? 'selected' : '' }}>En cours</option>
                        <option value="en_revision" {{ old('status')           == 'en_revision' ? 'selected' : '' }}>En révision</option>
                        <option value="termine"     {{ old('status')           == 'termine'     ? 'selected' : '' }}>Terminé</option>
                    </select>
                </div>
            </div>

            <!-- Date limite -->
            <div>
                <label class="block text-sm font-medium text-smoke mb-2">Date limite</label>
                <input type="date" name="deadline" value="{{ old('deadline') }}" class="input-field">
            </div>

            <!-- Info notification automatique -->
            <div class="flex items-start gap-3 p-4 rounded-xl"
                 style="background:rgba(0,212,255,0.06);border:1px solid rgba(0,212,255,0.2);">
                <svg class="w-5 h-5 text-electric flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p class="text-smoke text-xs leading-relaxed">
                    Si vous assignez cette tâche à un employé, il recevra automatiquement
                    une <strong class="text-electric">notification</strong> dans son espace.
                </p>
            </div>

            <!-- Boutons -->
            <div class="flex gap-4 pt-2">
                <button type="submit" class="btn-lime px-6 py-3 rounded-xl font-syne font-bold text-sm">
                    ✓ Créer la tâche
                </button>
                <a href="{{ route('admin.taches') }}"
                   class="px-6 py-3 rounded-xl border border-white/15 text-sm font-medium hover:border-white/30 transition-all">
                    Annuler
                </a>
            </div>

        </form>
    </div>
</div>
@endsection
