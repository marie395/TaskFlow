@extends('layouts.auth')
@section('title', 'Inscription')

@section('content')
<div class="min-h-screen flex items-center justify-center px-4 py-12">
    <!-- Background blobs -->
    <div class="fixed top-[-200px] right-[-200px] w-[500px] h-[500px] rounded-full opacity-10 pointer-events-none"
         style="background:radial-gradient(circle,rgba(233, 234, 235, 0.5),transparent 70%);"></div>
    <div class="fixed bottom-[-200px] left-[-200px] w-[500px] h-[500px] rounded-full opacity-10 pointer-events-none"
         style="background:radial-gradient(circle,rgba(200,255,0,.5),transparent 70%);"></div>

    <div class="w-full max-w-md fade-in">
        <!-- Logo -->
        <div class="text-center mb-8">
            <div class="w-14 h-14 rounded-2xl flex items-center justify-center mx-auto mb-4"
                 style="background:linear-gradient(135deg,#00D4FF,#0099BB);box-shadow:0 0 30px rgba(0,212,255,.4);">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                          d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                </svg>
            </div>
            <h1 class="font-syne font-extrabold text-3xl">Task<span class="text-gradient">Flow</span></h1>
            <p class="text-smoke text-sm mt-2">Créez votre compte pour commencer</p>
        </div>

        <!-- Card -->
        <div class="card-glass rounded-3xl p-8">
            <h2 class="font-syne font-bold text-xl mb-6">Inscription</h2>

            @if($errors->any())
                <div class="flash-error rounded-xl px-4 py-3 mb-5 text-sm">
                    @foreach($errors->all() as $error) <div>• {{ $error }}</div> @endforeach
                </div>
            @endif

            <!-- FORMULAIRE CORRIGÉ -->
            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-smoke mb-2">Nom complet</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                           class="input-field" placeholder="Jean Dupont">
                </div>

                <div>
                    <label class="block text-sm font-medium text-smoke mb-2">Adresse email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           class="input-field" placeholder="jean@entreprise.com">
                </div>

                <div>
                    <label class="block text-sm font-medium text-smoke mb-2">Poste / Fonction</label>
                    <input type="text" name="poste" value="{{ old('poste') }}"
                           class="input-field" placeholder="Développeur, Manager, Designer...">
                </div>

                <div>
                    <label class="block text-sm font-medium text-smoke mb-2">Rôle</label>
                    <select name="role" class="input-field" required>
                        <option value="">-- Choisir un rôle --</option>
                        <option value="admin"    {{ old('role') === 'admin'    ? 'selected' : '' }}>👑 Administrateur / Chef d'entreprise</option>
                        <option value="employe" {{ old('role') === 'employe' ? 'selected' : '' }}>👤 Employé</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-smoke mb-2">Mot de passe</label>
                    <input type="password" name="password" required
                           class="input-field" placeholder="••••••••">
                </div>

                <div>
                    <label class="block text-sm font-medium text-smoke mb-2">Confirmer le mot de passe</label>
                    <input type="password" name="password_confirmation" required
                           class="input-field" placeholder="••••••••">
                </div>

                <button type="submit" class="btn-lime w-full py-3.5 rounded-xl font-syne font-bold text-sm mt-2">
                    Créer mon compte →
                </button>
            </form>

            <p class="text-center text-smoke text-sm mt-6">
                Déjà un compte ?
                <a href="{{ route('login') }}" class="text-electric font-medium hover:underline">Se connecter</a>
            </p>
        </div>
    </div>
</div>
@endsection
