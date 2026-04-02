@extends('layouts.auth')
@section('title', 'Connexion')

@section('content')
<div class="min-h-screen flex items-center justify-center px-4 py-12">

    <!-- Blobs décoratifs -->
    <div class="fixed top-[-200px] right-[-200px] w-[500px] h-[500px] rounded-full opacity-10 pointer-events-none"
         style="background:radial-gradient(circle,rgba(181,183,183,0.5),transparent 70%);"></div>
    <div class="fixed bottom-[-200px] left-[-200px] w-[500px] h-[500px] rounded-full opacity-10 pointer-events-none"
         style="background:radial-gradient(circle,rgba(200,255,0,.5),transparent 70%);"></div>

    <style>
        .role-card {
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 14px;
            padding: 14px;
            text-align: center;
            cursor: pointer;
            transition: all 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
            position: relative;
            overflow: hidden;
            user-select: none;
        }
        .role-card:hover {
            transform: translateY(-2px);
        }
        .role-card.active-admin {
            border-color: #00D4FF;
            background: rgba(0,212,255,0.12);
            box-shadow: 0 0 20px rgba(0,212,255,0.25), inset 0 1px 0 rgba(0,212,255,0.2);
            transform: translateY(-3px) scale(1.03);
        }
        .role-card.active-employe {
            border-color: #C8FF00;
            background: rgba(200,255,0,0.1);
            box-shadow: 0 0 20px rgba(200,255,0,0.2), inset 0 1px 0 rgba(200,255,0,0.15);
            transform: translateY(-3px) scale(1.03);
        }
        .role-card .role-icon {
            font-size: 28px;
            margin-bottom: 6px;
            transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
            display: block;
        }
        .role-card.active-admin .role-icon,
        .role-card.active-employe .role-icon {
            transform: scale(1.25);
        }
        .role-card .role-label {
            font-family: 'Syne', sans-serif;
            font-weight: 700;
            font-size: 12px;
            transition: color 0.2s;
        }
        .role-card .checkmark {
            position: absolute;
            top: 7px;
            right: 9px;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 9px;
            opacity: 0;
            transform: scale(0);
            transition: all 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .role-card.active-admin .checkmark {
            background: #00D4FF;
            color: #0A0D14;
            opacity: 1;
            transform: scale(1);
        }
        .role-card.active-employe .checkmark {
            background: #C8FF00;
            color: #0A0D14;
            opacity: 1;
            transform: scale(1);
        }
        /* Ripple effect */
        .ripple {
            position: absolute;
            border-radius: 50%;
            transform: scale(0);
            animation: ripple-anim 0.5s linear;
            pointer-events: none;
        }
        @keyframes ripple-anim {
            to { transform: scale(4); opacity: 0; }
        }
    </style>

    <div class="w-full max-w-sm fade-in">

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
            <p class="text-smoke text-sm mt-2">Connectez-vous à votre espace</p>
        </div>

        <!-- Message succès -->
        @if(session('success'))
            <div class="flash-success rounded-xl px-4 py-3 mb-5 text-sm flex items-center gap-2">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                {{ session('success') }}
            </div>
        @endif

        <!-- Card formulaire -->
        <div class="card-glass rounded-3xl p-8">
            <h2 class="font-syne font-bold text-xl mb-6">Connexion</h2>

            <!-- Erreurs -->
            @if($errors->any())
                <div class="flash-error rounded-xl px-4 py-3 mb-5 text-sm">
                    @foreach($errors->all() as $error)
                        <div>• {{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <!-- Sélection rôle -->
                <div>
                    <label class="block text-sm font-medium text-smoke mb-3">Je suis</label>
                    <div class="grid grid-cols-2 gap-3">

                        <!-- Admin -->
                        <div class="role-card {{ old('role') === 'admin' ? 'active-admin' : '' }}"
                             id="card-admin"
                             onclick="selectRole('admin', this)">
                            <span class="checkmark">✓</span>
                            <span class="role-icon">👑</span>
                            <span class="role-label" style="color:#00D4FF;">Admin</span>
                        </div>

                        <!-- Employé -->
                        <div class="role-card {{ old('role', 'employe') === 'employe' ? 'active-employe' : '' }}"
                             id="card-employe"
                             onclick="selectRole('employe', this)">
                            <span class="checkmark">✓</span>
                            <span class="role-icon">👤</span>
                            <span class="role-label" style="color:#C8FF00;">Employé</span>
                        </div>

                    </div>

                    <!-- Input caché -->
                    <input type="hidden" name="role" id="role-input"
                           value="{{ old('role', 'employe') }}">

                    @error('role')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-sm font-medium text-smoke mb-2">Email</label>
                    <input type="email" name="email"
                           value="{{ old('email') }}"
                           required autofocus
                           class="input-field"
                           placeholder="votre@email.com">
                    @error('email')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Mot de passe -->
                <div>
                    <label class="block text-sm font-medium text-smoke mb-2">Mot de passe</label>
                    <input type="password" name="password"
                           required
                           class="input-field"
                           placeholder="••••••••">
                    @error('password')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Se souvenir -->
                <div class="flex items-center gap-2">
                    <input type="checkbox" id="remember" name="remember" class="w-4 h-4 rounded">
                    <label for="remember" class="text-smoke text-sm">Se souvenir de moi</label>
                </div>

                <!-- Bouton connexion -->
                <button type="submit"
                        class="btn-primary w-full py-3.5 rounded-xl font-syne font-bold text-sm text-white">
                    Se connecter →
                </button>

            </form>

            <!-- Lien inscription -->
            <p class="text-center text-smoke text-sm mt-6">
                Pas encore de compte ?
                <a href="{{ route('register') }}" class="font-medium hover:underline" style="color:#C8FF00;">
                    Créer un compte
                </a>
            </p>
        </div>

        <!-- Badges info rôles -->
        <div class="mt-6 grid grid-cols-2 gap-3">
            <div class="card-glass rounded-xl p-3 text-center">
                <div class="text-lg mb-1">👑</div>
                <div class="font-syne font-bold text-xs text-electric">Admin</div>
                <div class="text-smoke text-xs mt-1">Projets, tâches, équipes</div>
            </div>
            <div class="card-glass rounded-xl p-3 text-center">
                <div class="text-lg mb-1">👤</div>
                <div class="font-syne font-bold text-xs" style="color:#C8FF00;">Employé</div>
                <div class="text-smoke text-xs mt-1">Mes tâches, commentaires</div>
            </div>
        </div>

    </div>
</div>

<script>
function selectRole(role, el) {
    // Ripple effect
    const ripple = document.createElement('span');
    ripple.classList.add('ripple');
    ripple.style.width = ripple.style.height = '80px';
    ripple.style.left  = (el.clientWidth  / 2 - 40) + 'px';
    ripple.style.top   = (el.clientHeight / 2 - 40) + 'px';
    ripple.style.background = role === 'admin'
        ? 'rgba(0,212,255,0.3)'
        : 'rgba(200,255,0,0.25)';
    el.appendChild(ripple);
    setTimeout(() => ripple.remove(), 500);

    // Réinitialiser les deux cartes
    document.getElementById('card-admin').classList.remove('active-admin', 'active-employe');
    document.getElementById('card-employe').classList.remove('active-admin', 'active-employe');

    // Activer la carte cliquée
    el.classList.add(role === 'admin' ? 'active-admin' : 'active-employe');

    // Mettre à jour le champ caché
    document.getElementById('role-input').value = role;
}
</script>
@endsection
