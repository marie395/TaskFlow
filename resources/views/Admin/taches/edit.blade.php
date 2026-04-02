@extends('layouts.app')
@section('title', 'Modifier la tâche')
@section('page-title', 'Modifier la tâche')
@section('page-subtitle', $tache->title)

@section('header-actions')
    <a href="{{ route('admin.taches.show', $tache) }}"
        class="px-4 py-2 rounded-xl border border-white/15 text-xs font-medium hover:border-white/30 transition-all flex items-center gap-2">
        ← Retour au détail
    </a>
@endsection

@section('content')
    <div class="max-w-2xl fade-in">
        <div class="card-glass rounded-2xl p-8">
            <form method="POST" action="{{ route('admin.taches.update', $tache) }}" class="space-y-6">
                @csrf @method('PUT')

                <!-- Titre -->
                <div>
                    <label class="block text-sm font-medium text-smoke mb-2">
                        Titre de la tâche <span class="text-red-400">*</span>
                    </label>
                    <input type="text" name="titre" value="{{ old('title', $tache->titre) }}" required
                        class="input-field" placeholder="Titre de la tâche">
                </div>

                <!-- Description -->
                <div>
                    <label class="block text-sm font-medium text-smoke mb-2">Description</label>
                    <textarea name="description" rows="4" class="input-field resize-none"
                        placeholder="Décrivez les détails de la tâche...">{{ old('description', $tache->description) }}</textarea>
                </div>

                <!-- Projet + Assigné à -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-smoke mb-2">
                            Projet <span class="text-red-400">*</span>
                        </label>
                        <select name="projet_id" class="input-field" required>
                            <option value="">-- Choisir un projet --</option>
                            @foreach ($projets as $projet)
                                <option value="{{ $projet->id }}"
                                    {{ old('projet_id', $tache->projet_id) == $projet->id ? 'selected' : '' }}>
                                    {{ $projet->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div><label class="block text-sm font-medium text-smoke mb-2">Assigner à</label>
                        <select name="employe_id" class="input-field">
                            <option value="">-- Non assigné --</option>
                            @foreach ($employes as $employe)
                                <option value="{{ $employe->id }}"
                                    {{ old('employe_id', $tache->employe_id ?? '') == $employe->id ? 'selected' : '' }}>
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
                            <option value="basse" {{ old('priorite', $tache->priorite) == 'basse' ? 'selected' : '' }}>
                                🟢 Basse</option>
                            <option value="normale" {{ old('priorite', $tache->priorite) == 'normale' ? 'selected' : '' }}>
                                🔵 Normale</option>
                            <option value="haute" {{ old('priorite', $tache->priorite) == 'haute' ? 'selected' : '' }}>
                                🟠 Haute</option>
                            <option value="urgente" {{ old('priorite', $tache->priorite) == 'urgente' ? 'selected' : '' }}>
                                🔴 Urgente</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-smoke mb-2">
                            Statut <span class="text-red-400">*</span>
                        </label>
                        <select name="status" class="input-field" required>
                            <option value="a_faire" {{ old('status', $tache->status) == 'a_faire' ? 'selected' : '' }}>
                                À faire</option>
                            <option value="en_cours"
                                {{ old('status', $tache->status) == 'en_cours' ? 'selected' : '' }}>En cours</option>
                            <option value="en_revision"
                                {{ old('status', $tache->status) == 'en_revision' ? 'selected' : '' }}>En révision</option>
                            <option value="termine" {{ old('status', $tache->status) == 'termine' ? 'selected' : '' }}>
                                Terminé</option>
                        </select>
                    </div>
                </div>

                <!-- Date limite -->
                <div>
                    <label class="block text-sm font-medium text-smoke mb-2">Date limite</label>
                    <input type="date" name="deadline"
                        value="{{ old('deadline', $tache->deadline ? \Carbon\Carbon::parse($tache->deadline)->format('Y-m-d') : '') }}"
                        class="input-field">
                </div>

                <!-- Info notification si réassignation -->
                <div class="flex items-start gap-3 p-4 rounded-xl"
                    style="background:rgba(200,255,0,0.05);border:1px solid rgba(200,255,0,0.15);">
                    <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="none" stroke="#C8FF00" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <p class="text-smoke text-xs leading-relaxed">
                        Si vous changez l'employé assigné, le nouvel employé recevra
                        automatiquement une <strong style="color:#C8FF00;">notification</strong>.
                    </p>
                </div>

                <!-- Boutons -->
                <div class="flex gap-4 pt-2">
                    <button type="submit" class="btn-primary px-6 py-3 rounded-xl font-syne font-bold text-sm text-white">
                        ✓ Enregistrer les modifications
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
