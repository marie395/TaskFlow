@extends('layouts.app')
@section('title', 'Nouveau projet')
@section('page-title', 'Créer un projet')
@section('page-subtitle', 'Remplissez les informations du nouveau projet')

@section('content')
<div class="max-w-2xl fade-in">
    <div class="card-glass rounded-2xl p-8">
        <form method="POST" action="{{ route('admin.projets.store') }}" class="space-y-6">
            @csrf

            <div>
                <label class="block text-sm font-medium text-smoke mb-2">Nom du projet *</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       class="input-field" placeholder="Ex: Refonte du site web">
            </div>

            <div>
                <label class="block text-sm font-medium text-smoke mb-2">Description</label>
                <textarea name="description" rows="4" class="input-field resize-none"
                          placeholder="Décrivez les objectifs du projet...">{{ old('description') }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-smoke mb-2">Statut *</label>
                    <select name="status" class="input-field" required>
                        <option value="en_attente" {{ old('status','en_attente')=='en_attente'?'selected':'' }}>⏳ En attente</option>
                        <option value="en_cours"   {{ old('status')=='en_cours'  ?'selected':'' }}>🔵 En cours</option>
                        <option value="termine"    {{ old('status')=='termine'   ?'selected':'' }}>✅ Terminé</option>
                        <option value="annule"     {{ old('status')=='annule'    ?'selected':'' }}>❌ Annulé</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-smoke mb-2">Date limite</label>
                    <input type="date" name="deadline" value="{{ old('deadline') }}" class="input-field">
                </div>
            </div>

            <div class="flex gap-4 pt-2">
                <button type="submit" class="btn-lime px-6 py-3 rounded-xl font-syne font-bold text-sm">
                    ✓ Créer le projet
                </button>
                <a href="{{ route('admin.projets') }}"
                   class="px-6 py-3 rounded-xl border border-white/15 text-sm font-medium hover:border-white/30 transition-all">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
