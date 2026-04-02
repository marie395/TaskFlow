@extends('layouts.app')
@section('title', 'Modifier le projet')
@section('page-title', 'Modifier le projet')
@section('page-subtitle', $projet->name)

@section('content')
<div class="ml-64 max-w-2xl fade-in mt-12">
    <div class="card-glass rounded-2xl p-8">
        <form method="POST" action="{{ route('admin.projets.update', $projet) }}" class="space-y-6">
            @csrf @method('PUT')

            <div>
                <label class="block text-sm font-medium text-smoke mb-2">Nom du projet *</label>
                <input type="text" name="name" value="{{ old('name', $projet->name) }}" required
                       class="input-field" placeholder="Ex: Refonte du site web">
            </div>

            <div>
                <label class="block text-sm font-medium text-smoke mb-2">Description</label>
                <textarea name="description" rows="4" class="input-field resize-none"
                          placeholder="Décrivez les objectifs du projet...">{{ old('description', $projet->description) }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-smoke mb-2">Statut *</label>
                    <select name="status" class="input-field" required>
                        <option value="en_attente" {{ old('status',$projet->status)=='en_attente'?'selected':'' }}>⏳ En attente</option>
                        <option value="en_cours"   {{ old('status',$projet->status)=='en_cours'  ?'selected':'' }}>🔵 En cours</option>
                        <option value="termine"    {{ old('status',$projet->status)=='termine'   ?'selected':'' }}>✅ Terminé</option>
                        <option value="annule"     {{ old('status',$projet->status)=='annule'    ?'selected':'' }}>❌ Annulé</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-smoke mb-2">Date limite</label>
                    <input type="date" name="deadline"
                           value="{{ old('deadline', $projet->deadline ? \Carbon\Carbon::parse($projet->deadline)->format('Y-m-d') : '') }}"
                           class="input-field">
                </div>
            </div>

            <!-- Aperçu avancement -->
            <div class="p-4 rounded-xl" style="background:rgba(255,255,255,0.03);border:1px solid rgba(255,255,255,0.06);">
                <div class="flex justify-between text-sm mb-2">
                    <span class="text-smoke">Avancement actuel</span>
                    <span class="font-bold text-electric">{{ $projet->progressPercentage() }}%</span>
                </div>
                <div class="h-2 rounded-full" style="background:rgba(255,255,255,0.08);">
                    <div class="h-full rounded-full" style="background:linear-gradient(90deg,#00D4FF,#C8FF00);width:{{ $projet->progressPercentage() }}%;"></div>
                </div>
                <div class="text-smoke text-xs mt-2">{{ $projet->taches->count() }} tâches dans ce projet</div>
            </div>

            <div class="flex gap-4 pt-2">
                <button type="submit" class="btn-primary px-6 py-3 rounded-xl font-syne font-bold text-sm text-white">
                    ✓ Enregistrer les modifications
                </button>
                <a href="{{ route('admin.projets') }}"
                   class="px-6 py-3 rounded-xl border border-white/15 text-sm font-medium hover:border-white/30 transition-all">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
