<!<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TaskFlow') — TaskFlow</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        * { font-family: 'DM Sans', sans-serif; }
        .font-syne { font-family: 'Syne', sans-serif; }

        body { background: #0A0D14; color: #E8EAF0; }

        .text-electric { color: #00D4FF; }
        .text-smoke    { color: #8892A4; }
        .text-gradient {
            background: linear-gradient(135deg, #00D4FF, #C8FF00);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .card-glass {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.07);
            backdrop-filter: blur(10px);
        }

        .sidebar {
            background: rgba(255,255,255,0.02);
            border-right: 1px solid rgba(255,255,255,0.06);
        }

        .nav-link {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 12px; border-radius: 10px;
            font-size: 14px; color: #8892A4;
            transition: all .2s; text-decoration: none;
        }
        .nav-link:hover { background: rgba(255,255,255,0.05); color: #E8EAF0; }
        .nav-link.active {
            background: rgba(0,212,255,0.1);
            color: #00D4FF;
            border: 1px solid rgba(0,212,255,0.2);
        }

        .input-field {
            width: 100%; padding: 10px 14px;
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 10px; color: #E8EAF0;
            font-size: 14px; outline: none;
            transition: border-color .2s;
        }
        .input-field:focus { border-color: #00D4FF; }
        .input-field option { background: #1A1D2E; }

        .btn-primary {
            background: linear-gradient(135deg, #00D4FF, #0099BB);
            transition: opacity .2s, transform .1s;
        }
        .btn-primary:hover { opacity: .9; transform: translateY(-1px); }

        .btn-lime {
            background: linear-gradient(135deg, #C8FF00, #99CC00);
            color: #0A0D14;
            transition: opacity .2s, transform .1s;
        }
        .btn-lime:hover { opacity: .9; transform: translateY(-1px); }

        .badge {
            display: inline-flex; align-items: center;
            padding: 3px 10px; border-radius: 20px;
            font-size: 11px; font-weight: 600;
        }

        .flash-success {
            background: rgba(74,222,128,0.1);
            border: 1px solid rgba(74,222,128,0.3);
            color: #4ADE80;
        }
        .flash-error {
            background: rgba(255,77,77,0.1);
            border: 1px solid rgba(255,77,77,0.3);
            color: #FF4D4D;
        }

        .fade-in { animation: fadeIn .4s ease; }
        @keyframes fadeIn { from { opacity:0; transform:translateY(8px); } to { opacity:1; transform:translateY(0); } }
    </style>
</head>
<body class="min-h-screen flex">

    {{-- ════════════════════════════════════════════
         SIDEBAR
    ════════════════════════════════════════════ --}}
    <aside class="sidebar w-60 min-h-screen flex flex-col fixed left-0 top-0 z-30">

        <!-- Logo -->
        <div class="p-5 border-b border-white/5">
            <a href="{{ auth()->guard('admin')->check() ? route('admin.dashboard') : route('employe.dashboard') }}"
               class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0"
                     style="background:linear-gradient(135deg,#00D4FF,#0099BB);">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                              d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                    </svg>
                </div>
                <span class="font-syne font-extrabold text-lg">Task<span class="text-gradient">Flow</span></span>
            </a>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 p-4 space-y-1 overflow-y-auto">

            {{-- ── Navigation ADMIN ── --}}
            @if(auth()->guard('admin')->check())

                <div class="text-xs font-semibold text-smoke uppercase tracking-wider px-3 mb-3">
                    Espace Admin
                </div>

                <a href="{{ route('admin.dashboard') }}"
                   class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    Dashboard
                </a>

                <a href="{{ route('admin.projets') }}"
                   class="nav-link {{ request()->routeIs('admin.projets*') ? 'active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                    Projets
                </a>

                <a href="{{ route('admin.taches') }}"
                   class="nav-link {{ request()->routeIs('admin.taches*') ? 'active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2"/>
                    </svg>
                    Tâches
                    {{-- Badge nombre de tâches --}}
                </a>

                <a href="{{ route('admin.employes') }}"
                   class="nav-link {{ request()->routeIs('admin.employes*') ? 'active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    Employés
                </a>

                <a href="{{ route('admin.Appnotifications') }}"
                   class="nav-link {{ request()->routeIs('admin.Appnotifications*') ? 'active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    Notifications
                </a>

            {{-- ── Navigation EMPLOYÉ ── --}}
            @elseif(auth()->guard('employe')->check())

                <div class="text-xs font-semibold text-smoke uppercase tracking-wider px-3 mb-3">
                    Mon Espace
                </div>

                <a href="{{ route('employe.dashboard') }}"
                   class="nav-link {{ request()->routeIs('employe.dashboard') ? 'active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    Dashboard
                </a>

                <a href="{{ route('employe.taches') }}"
                   class="nav-link {{ request()->routeIs('employe.taches*') ? 'active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2"/>
                    </svg>
                    Mes Tâches
                </a>

                <a href="{{ route('employe.notifications') }}"
                   class="nav-link {{ request()->routeIs('employe.notifications*') ? 'active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    Notifications
                    @php
                        $nonLues = auth()->guard('employe')->user()
                                        ->notificationsNonLues()
                                        ->count();
                    @endphp
                    @if($nonLues > 0)
                        <span class="ml-auto text-xs font-bold px-2 py-0.5 rounded-full"
                              style="background:rgba(255,77,77,0.2);color:#FF4D4D;">
                            {{ $nonLues }}
                        </span>
                    @endif
                </a>

            @endif

        </nav>

        <!-- Profil utilisateur + déconnexion -->
        <div class="p-4 border-t border-white/5">

            @if(auth()->guard('admin')->check())
                @php $currentUser = auth()->guard('admin')->user(); $role = 'admin'; @endphp
            @elseif(auth()->guard('employe')->check())
                @php $currentUser = auth()->guard('employe')->user(); $role = 'employe'; @endphp
            @else
                @php $currentUser = null; $role = null; @endphp
            @endif

            @if($currentUser)
            <div class="flex items-center gap-3 mb-3">
                <div class="w-9 h-9 rounded-xl flex items-center justify-center text-xs font-bold flex-shrink-0"
                     style="background:linear-gradient(135deg,rgba(0,212,255,.2),rgba(200,255,0,.1));border:1px solid rgba(0,212,255,.3);">
                    {{ strtoupper(substr($currentUser->name, 0, 2)) }}
                </div>
                <div class="min-w-0">
                    <div class="font-medium text-sm truncate">{{ $currentUser->name }}</div>
                    <div class="text-xs" style="color:{{ $role === 'admin' ? '#00D4FF' : '#C8FF00' }};">
                        {{ $role === 'admin' ? '👑 Administrateur' : '👤 Employé' }}
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="w-full flex items-center gap-2 px-3 py-2 rounded-xl text-sm text-smoke hover:text-red-400 hover:bg-red-400/10 transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    Déconnexion
                </button>
            </form>
            @endif
        </div>

    </aside>

    {{-- ════════════════════════════════════════════
         CONTENU PRINCIPAL
    ════════════════════════════════════════════ --}}
    <main class="flex-1 ml-60 min-h-screen">

        <!-- Header -->
        <header class="sticky top-0 z-20 px-8 py-4 flex items-center justify-between"
                style="background:rgba(10,13,20,.8);backdrop-filter:blur(20px);border-bottom:1px solid rgba(255,255,255,.05);">
            <div>
                <h1 class="font-syne font-bold text-xl">@yield('page-title', 'Dashboard')</h1>
                <p class="text-smoke text-xs mt-0.5">@yield('page-subtitle', '')</p>
            </div>
            <div class="flex items-center gap-3">
                @yield('header-actions')
            </div>
        </header>

        <!-- Contenu -->
        <div class="p-8">

            {{-- Flash messages --}}
            @if(session('success'))
                <div class="flash-success rounded-xl px-4 py-3 mb-6 text-sm flex items-center gap-2">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="flash-error rounded-xl px-4 py-3 mb-6 text-sm flex items-center gap-2">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </div>

    </main>

</body>
</html>
