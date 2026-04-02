<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskFlow — Gestion des Tâches d'Entreprise</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,300&display=swap"
        rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        syne: ['Syne', 'sans-serif'],
                        dm: ['DM Sans', 'sans-serif'],
                    },
                    colors: {
                        ink: '#0D0D0D',
                        slate: '#1A1A2E',
                        ocean: '#16213E',
                        electric: '#00D4FF',
                        lime: '#C8FF00',
                        mist: '#F0F4FF',
                        smoke: '#8892A4',
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'float-delay': 'float 6s ease-in-out 2s infinite',
                        'pulse-slow': 'pulse 4s ease-in-out infinite',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': {
                                transform: 'translateY(0px)'
                            },
                            '50%': {
                                transform: 'translateY(-20px)'
                            },
                        },
                    }
                }
            }
        }
    </script>
    <style>
        * {
            scroll-behavior: smooth;
        }

        body {
            background-color: #6d6e23;
        }

        .grid-bg {
            background-image:
                linear-gradient(rgba(0, 212, 255, 0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0, 212, 255, 0.04) 1px, transparent 1px);
            background-size: 60px 60px;
        }

        .text-gradient {
            background: linear-gradient(135deg, #00D4FF 0%, #C8FF00 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .card-glass {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(20px);
            transition: all 0.3s ease;
        }

        .card-glass:hover {
            background: rgba(255, 255, 255, 0.06);
            border-color: rgba(0, 212, 255, 0.3);
            transform: translateY(-4px);
        }

        .stat-card {
            background: linear-gradient(135deg, rgba(0, 212, 255, 0.08) 0%, rgba(200, 255, 0, 0.04) 100%);
            border: 1px solid rgba(0, 212, 255, 0.15);
        }

        .btn-primary {
            background: linear-gradient(135deg, #00D4FF, #0099BB);
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 40px rgba(0, 212, 255, 0.4);
        }

        .btn-lime {
            background: #C8FF00;
            color: #0D0D0D;
            transition: all 0.3s ease;
        }

        .btn-lime:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 40px rgba(200, 255, 0, 0.4);
        }

        .nav-link {
            position: relative;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 2px;
            background: #00D4FF;
            transition: width 0.3s ease;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        .progress-bar {
            height: 6px;
            border-radius: 3px;
            background: rgba(255, 255, 255, 0.1);
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            border-radius: 3px;
            background: linear-gradient(90deg, #00D4FF, #C8FF00);
        }

        .tag {
            font-size: 11px;
            padding: 3px 10px;
            border-radius: 20px;
            font-weight: 600;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .blob {
            border-radius: 60% 40% 70% 30% / 50% 60% 40% 70%;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .anim {
            opacity: 0;
            animation: slideUp 0.8s ease forwards;
        }

        .d1 {
            animation-delay: 0.1s;
        }

        .d2 {
            animation-delay: 0.2s;
        }

        .d3 {
            animation-delay: 0.3s;
        }

        .d4 {
            animation-delay: 0.4s;
        }
    </style>
</head>

<body class="font-dm text-white overflow-x-hidden">

    <!-- Background decorations -->
    <div class="fixed inset-0 grid-bg pointer-events-none"></div>
    <div class="fixed top-[-200px] right-[-200px] w-[600px] h-[600px] blob opacity-20 animate-pulse-slow pointer-events-none"
        style="background: radial-gradient(circle, rgba(0,212,255,0.4) 0%, transparent 70%);"></div>
    <div class="fixed bottom-[-300px] left-[-200px] w-[700px] h-[700px] blob opacity-10 animate-float pointer-events-none"
        style="background: radial-gradient(circle, rgba(200,255,0,0.5) 0%, transparent 70%);"></div>

    <!-- ======= NAVBAR ======= -->
    <nav class="fixed top-0 left-0 right-0 z-50 border-b border-white/5"
        style="background: rgba(13,13,13,0.85); backdrop-filter: blur(20px);">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg flex items-center justify-center"
                    style="background: linear-gradient(135deg, #00D4FF, #0099BB); box-shadow: 0 0 20px rgba(0,212,255,0.3);">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                    </svg>
                </div>
                <span class="font-syne font-extrabold text-xl tracking-tight">Task<span
                        class="text-gradient">Flow</span></span>
            </div>

            <div class="hidden md:flex items-center gap-8">
                <a href="#fonctionnalites"
                    class="nav-link text-smoke hover:text-white text-sm font-medium transition-colors">Fonctionnalités</a>
                <a href="#dashboard"
                    class="nav-link text-smoke hover:text-white text-sm font-medium transition-colors">Dashboard</a>
                <a href="#equipes"
                    class="nav-link text-smoke hover:text-white text-sm font-medium transition-colors">Équipes</a>
                <a href="#tarifs"
                    class="nav-link text-smoke hover:text-white text-sm font-medium transition-colors">Tarifs</a>
            </div>

            <div class="flex items-center gap-3">
                @if (auth()->guard('admin')->check())
                    <a href="{{ route('admin.dashboard') }}"
                        class="btn-lime px-5 py-2.5 rounded-lg text-sm font-syne font-bold">Mon espace →</a>
                @elseif(auth()->guard('employe')->check())
                    <a href="{{ route('employe.dashboard') }}"
                        class="btn-lime px-5 py-2.5 rounded-lg text-sm font-syne font-bold">Mon espace →</a>
                @else
                    <a href="{{ route('login') }}"
                        class="text-sm text-smoke hover:text-white transition-colors font-medium">Connexion</a>
                    <a href="{{ route('register') }}"
                        class="btn-lime px-5 py-2.5 rounded-lg text-sm font-syne font-bold">Démarrer gratuitement</a>
                @endif
            </div>
        </div>
    </nav>

    <!-- ======= HERO ======= -->
    <section class="relative min-h-screen flex items-center pt-20">
        <div class="max-w-7xl mx-auto px-6 py-24 grid lg:grid-cols-2 gap-16 items-center">

            <div>
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-electric/30 text-electric text-xs font-medium mb-8 anim"
                    style="background: rgba(0,212,255,0.06);">
                    <span class="w-2 h-2 rounded-full bg-electric animate-pulse"></span>
                    Nouveau — Collaboration en temps réel disponible
                </div>

                <h1 class="font-syne font-extrabold text-5xl lg:text-6xl xl:text-7xl leading-tight mb-6 anim d1">
                    Pilotez vos<br>
                    <span class="text-gradient">projets</span><br>
                    sans friction.
                </h1>

                <p class="text-smoke text-lg leading-relaxed max-w-md mb-10 anim d2">
                    TaskFlow centralise toutes les tâches de votre entreprise. Assignez, suivez et livrez — avec une
                    clarté totale à chaque étape.
                </p>

                <div class="flex flex-wrap gap-4 mb-14 anim d3">
                    <a href="{{ route('register') }}"
                        class="btn-primary px-7 py-3.5 rounded-xl font-syne font-bold text-sm flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                        Commencer maintenant
                    </a>
                    <a href="#demo"
                        class="px-7 py-3.5 rounded-xl border border-white/10 text-sm font-medium hover:border-white/30 transition-all flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Voir la démo
                    </a>
                </div>

                <div class="flex flex-wrap gap-8 anim d4">
                    <div>
                        <div class="font-syne font-extrabold text-3xl text-gradient">+2 400</div>
                        <div class="text-smoke text-xs mt-1">Entreprises actives</div>
                    </div>
                    <div class="w-px bg-white/10"></div>
                    <div>
                        <div class="font-syne font-extrabold text-3xl">98%</div>
                        <div class="text-smoke text-xs mt-1">Satisfaction client</div>
                    </div>
                    <div class="w-px bg-white/10"></div>
                    <div>
                        <div class="font-syne font-extrabold text-3xl text-gradient">×3</div>
                        <div class="text-smoke text-xs mt-1">Productivité accrue</div>
                    </div>
                </div>
            </div>

            <!-- Dashboard mockup -->
            <div class="relative anim d2">
                <div class="absolute inset-0 rounded-3xl opacity-30 blur-3xl"
                    style="background: linear-gradient(135deg, rgba(0,212,255,0.3), rgba(200,255,0,0.2));"></div>

                <div class="relative card-glass rounded-3xl p-6 animate-float">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h3 class="font-syne font-bold text-white">Vue d'ensemble</h3>
                            <p class="text-smoke text-xs">Semaine 47 · Sprint actif</p>
                        </div>
                        <div class="flex gap-2">
                            <div class="w-3 h-3 rounded-full bg-red-500/80"></div>
                            <div class="w-3 h-3 rounded-full bg-yellow-500/80"></div>
                            <div class="w-3 h-3 rounded-full bg-green-500/80"></div>
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-3 mb-6">
                        <div class="stat-card rounded-xl p-3 text-center">
                            <div class="font-syne font-extrabold text-xl text-electric">24</div>
                            <div class="text-smoke text-xs mt-0.5">En cours</div>
                        </div>
                        <div class="stat-card rounded-xl p-3 text-center">
                            <div class="font-syne font-extrabold text-xl" style="color: #C8FF00;">47</div>
                            <div class="text-smoke text-xs mt-0.5">Complétées</div>
                        </div>
                        <div class="stat-card rounded-xl p-3 text-center">
                            <div class="font-syne font-extrabold text-xl text-white">8</div>
                            <div class="text-smoke text-xs mt-0.5">En retard</div>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <div class="flex items-center gap-3 p-3 rounded-xl"
                            style="background: rgba(255,255,255,0.04);">
                            <div
                                class="w-5 h-5 rounded-full border-2 border-electric flex items-center justify-center flex-shrink-0">
                                <div class="w-2.5 h-2.5 rounded-full bg-electric"></div>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="text-sm font-medium truncate">Refonte UI mobile</div>
                                <div class="progress-bar mt-1.5">
                                    <div class="progress-fill" style="width: 72%"></div>
                                </div>
                            </div>
                            <div class="tag" style="background: rgba(0,212,255,0.15); color: #00D4FF;">72%</div>
                        </div>

                        <div class="flex items-center gap-3 p-3 rounded-xl"
                            style="background: rgba(255,255,255,0.04);">
                            <div class="w-5 h-5 rounded-full border-2 flex items-center justify-center flex-shrink-0"
                                style="border-color: #C8FF00;">
                                <svg class="w-3 h-3" fill="none" stroke="#C8FF00" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="text-sm font-medium truncate line-through text-smoke">API intégration
                                    Stripe</div>
                                <div class="progress-bar mt-1.5">
                                    <div class="progress-fill" style="width: 100%"></div>
                                </div>
                            </div>
                            <div class="tag" style="background: rgba(200,255,0,0.15); color: #C8FF00;">Done</div>
                        </div>

                        <div class="flex items-center gap-3 p-3 rounded-xl"
                            style="background: rgba(255,255,255,0.04);">
                            <div class="w-5 h-5 rounded-full border-2 border-white/20 flex-shrink-0"></div>
                            <div class="flex-1 min-w-0">
                                <div class="text-sm font-medium truncate">Tests unitaires backend</div>
                                <div class="progress-bar mt-1.5">
                                    <div class="progress-fill" style="width: 35%"></div>
                                </div>
                            </div>
                            <div class="tag" style="background: rgba(255,165,0,0.15); color: #FFA500;">35%</div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between mt-4 pt-4 border-t border-white/5">
                        <div class="flex -space-x-2">
                            <img src="https://i.pravatar.cc/32?img=1" class="w-8 h-8 rounded-full border-2 border-ink"
                                alt="" />
                            <img src="https://i.pravatar.cc/32?img=5" class="w-8 h-8 rounded-full border-2 border-ink"
                                alt="" />
                            <img src="https://i.pravatar.cc/32?img=9" class="w-8 h-8 rounded-full border-2 border-ink"
                                alt="" />
                            <div class="w-8 h-8 rounded-full border-2 border-ink flex items-center justify-center text-xs font-syne font-bold"
                                style="background: rgba(0,212,255,0.2); color: #00D4FF;">+5</div>
                        </div>
                        <span class="text-smoke text-xs">8 membres actifs</span>
                    </div>
                </div>

                <!-- Floating badge -->
                <div class="absolute -top-6 -right-6 card-glass rounded-2xl p-4 max-w-[200px] animate-float-delay">
                    <div class="flex items-center gap-2 mb-2">
                        <div class="w-6 h-6 rounded-full flex items-center justify-center"
                            style="background: #C8FF00;">
                            <svg class="w-3 h-3" fill="none" stroke="#0D0D0D" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <span class="text-xs font-syne font-bold" style="color: #C8FF00;">Tâche livrée!</span>
                    </div>
                    <p class="text-smoke text-xs">API Paiements déployée avec succès</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ======= LOGOS ======= -->
    <section class="border-y border-white/5 py-8">
        <div class="max-w-7xl mx-auto px-6">
            <p class="text-center text-smoke text-xs font-medium tracking-widest uppercase mb-6">Ils nous font
                confiance</p>
            <div class="flex flex-wrap justify-center items-center gap-10 opacity-30 grayscale">
                <span class="font-syne font-extrabold text-xl">BetaPrint</span>
                <span class="font-syne font-extrabold text-xl">OrangeCM</span>
                <span class="font-syne font-extrabold text-xl">Afriland First bank</span>
                <span class="font-syne font-extrabold text-xl">MTN Cm</span>
                <span class="font-syne font-extrabold text-xl">TotalEnergies</span>
                <span class="font-syne font-extrabold text-xl">Ecobank</span>
            </div>
        </div>
    </section>

    <!-- ======= FEATURES ======= -->
    <section id="fonctionnalites" class="py-28">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16">
                <span
                    class="text-electric text-xs font-syne font-bold tracking-widest uppercase">Fonctionnalités</span>
                <h2 class="font-syne font-extrabold text-4xl lg:text-5xl mt-3 mb-4">
                    Tout ce dont votre équipe<br><span class="text-gradient">a besoin.</span>
                </h2>
                <p class="text-smoke max-w-lg mx-auto">De l'assignation à la livraison, TaskFlow couvre chaque étape du
                    cycle de vie d'une tâche.</p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @php
                    $features = [
                        [
                            'icon' =>
                                'M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2',
                            'title' => 'Kanban & Sprints',
                            'desc' =>
                                'Visualisez votre flux de travail avec des tableaux Kanban dynamiques et gérez vos sprints Agile en toute simplicité.',
                            'color' => 'electric',
                        ],
                        [
                            'icon' =>
                                'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z',
                            'title' => "Gestion d'équipes",
                            'desc' =>
                                'Rôles, permissions, départements. Organisez vos collaborateurs et attribuez les tâches selon les compétences.',
                            'color' => 'lime',
                        ],
                        [
                            'icon' =>
                                'M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9',
                            'title' => 'Alertes intelligentes',
                            'desc' =>
                                'Notifications en temps réel pour les échéances, mentions, et changements de statut. Ne ratez plus rien.',
                            'color' => 'electric',
                        ],
                        [
                            'icon' =>
                                'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
                            'title' => 'Rapports & Analytics',
                            'desc' =>
                                'Tableaux de bord détaillés sur la performance individuelle et collective. Exportez en PDF ou Excel.',
                            'color' => 'lime',
                        ],
                        [
                            'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',
                            'title' => 'Suivi du temps',
                            'desc' =>
                                'Chronométrez le temps passé sur chaque tâche. Obtenez une visibilité sur la charge de travail réelle.',
                            'color' => 'electric',
                        ],
                        [
                            'icon' =>
                                'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z',
                            'title' => 'Messagerie intégrée',
                            'desc' =>
                                'Commentez directement sur les tâches. Partagez des fichiers et mises à jour sans quitter la plateforme.',
                            'color' => 'lime',
                        ],
                    ];
                @endphp
            </div>

            @foreach ($features as $f)
                <div class="card-glass rounded-2xl p-7 cursor-pointer">
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center mb-5"
                        style="background: rgba({{ $f['color'] === 'electric' ? '0,212,255' : '200,255,0' }}, 0.12); border: 1px solid rgba({{ $f['color'] === 'electric' ? '0,212,255' : '200,255,0' }}, 0.2);">
                        <svg class="w-6 h-6 {{ $f['color'] === 'electric' ? 'text-electric' : '' }}"
                            style="{{ $f['color'] === 'lime' ? 'color: #C8FF00;' : '' }}" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="{{ $f['icon'] }}" />
                        </svg>
                    </div>
                    <h3 class="font-syne font-bold text-lg mb-2">{{ $f['title'] }}</h3>
                    <p class="text-smoke text-sm leading-relaxed">{{ $f['desc'] }}</p>
                </div>
            @endforeach
        </div>
        </div>
    </section>

    <!-- ======= DASHBOARD SECTION ======= -->
    <section id="dashboard" class="py-28 relative">
        <div class="absolute inset-0 opacity-30"
            style="background: linear-gradient(180deg, transparent, rgba(0,212,255,0.05), transparent);"></div>
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div>
                    <span class="text-lime text-xs font-syne font-bold tracking-widest uppercase"
                        style="color: #C8FF00;">Interface</span>
                    <h2 class="font-syne font-extrabold text-4xl lg:text-5xl mt-3 mb-6">
                        Un dashboard<br>pensé pour la<br><span class="text-gradient">clarté.</span>
                    </h2>
                    <p class="text-smoke leading-relaxed mb-8">
                        Retrouvez en un clic vos projets prioritaires, la charge de vos équipes et l'état d'avancement
                        global. Conçu pour les managers et les opérationnels.
                    </p>
                    <div class="space-y-4">
                        <div class="flex items-start gap-3">
                            <div class="w-5 h-5 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5"
                                style="background: rgba(0,212,255,0.2);">
                                <div class="w-2 h-2 rounded-full bg-electric"></div>
                            </div>
                            <div>
                                <div class="font-medium text-sm">Vue Projet, Équipe & Personnel</div>
                                <div class="text-smoke text-sm">Changez de perspective en un clic selon votre besoin.
                                </div>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-5 h-5 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5"
                                style="background: rgba(200,255,0,0.2);">
                                <div class="w-2 h-2 rounded-full" style="background: #C8FF00;"></div>
                            </div>
                            <div>
                                <div class="font-medium text-sm">Filtres avancés</div>
                                <div class="text-smoke text-sm">Par priorité, assigné, date, statut ou tag
                                    personnalisé.</div>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-5 h-5 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5"
                                style="background: rgba(0,212,255,0.2);">
                                <div class="w-2 h-2 rounded-full bg-electric"></div>
                            </div>
                            <div>
                                <div class="font-medium text-sm">Export automatisé</div>
                                <div class="text-smoke text-sm">Rapports hebdomadaires envoyés directement par email.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- App screenshot mockup -->
                <div class="relative">
                    <div class="absolute inset-0 rounded-3xl blur-2xl opacity-20"
                        style="background: linear-gradient(135deg, #00D4FF, #C8FF00);"></div>
                    <div class="relative card-glass rounded-3xl overflow-hidden">
                        <div class="flex items-center gap-2 px-5 py-3 border-b border-white/5">
                            <div class="w-2.5 h-2.5 rounded-full bg-red-500/70"></div>
                            <div class="w-2.5 h-2.5 rounded-full bg-yellow-500/70"></div>
                            <div class="w-2.5 h-2.5 rounded-full bg-green-500/70"></div>
                            <div class="flex-1 mx-4">
                                <div class="h-5 rounded-md text-xs text-smoke flex items-center justify-center"
                                    style="background: rgba(255,255,255,0.04);">app.taskflow.io/dashboard</div>
                            </div>
                        </div>

                        <div class="flex" style="min-height: 320px;">
                            <div class="w-14 border-r border-white/5 flex flex-col items-center py-4 gap-4">
                                <div class="w-8 h-8 rounded-lg flex items-center justify-center"
                                    style="background: rgba(0,212,255,0.2);">
                                    <svg class="w-4 h-4 text-electric" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z" />
                                    </svg>
                                </div>
                                <div
                                    class="w-8 h-8 rounded-lg flex items-center justify-center hover:bg-white/5 cursor-pointer transition-colors">
                                    <svg class="w-4 h-4 text-smoke" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2" />
                                    </svg>
                                </div>
                                <div
                                    class="w-8 h-8 rounded-lg flex items-center justify-center hover:bg-white/5 cursor-pointer transition-colors">
                                    <svg class="w-4 h-4 text-smoke" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7" />
                                    </svg>
                                </div>
                            </div>

                            <div class="flex-1 p-5">
                                <div class="flex items-center justify-between mb-4">
                                    <div class="font-syne font-bold text-sm">Projets actifs</div>
                                    <div class="tag" style="background: rgba(0,212,255,0.1); color: #00D4FF;">Q4
                                        2024</div>
                                </div>
                                <div class="space-y-3">
                                    <div class="flex items-center gap-3 p-3 rounded-xl"
                                        style="background: rgba(255,255,255,0.04);">
                                        <div class="w-2 h-2 rounded-full bg-electric flex-shrink-0"></div>
                                        <div class="flex-1 min-w-0">
                                            <div class="text-xs font-medium">Application mobile v2</div>
                                            <div class="progress-bar mt-1">
                                                <div class="progress-fill" style="width: 68%"></div>
                                            </div>
                                        </div>
                                        <div class="flex -space-x-1">
                                            <img src="https://i.pravatar.cc/20?img=3"
                                                class="w-5 h-5 rounded-full border border-ink" />
                                            <img src="https://i.pravatar.cc/20?img=7"
                                                class="w-5 h-5 rounded-full border border-ink" />
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-3 p-3 rounded-xl"
                                        style="background: rgba(255,255,255,0.04);">
                                        <div class="w-2 h-2 rounded-full flex-shrink-0" style="background: #C8FF00;">
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <div class="text-xs font-medium">Refonte site corporate</div>
                                            <div class="progress-bar mt-1">
                                                <div class="progress-fill" style="width: 91%"></div>
                                            </div>
                                        </div>
                                        <div class="flex -space-x-1">
                                            <img src="https://i.pravatar.cc/20?img=11"
                                                class="w-5 h-5 rounded-full border border-ink" />
                                            <img src="https://i.pravatar.cc/20?img=15"
                                                class="w-5 h-5 rounded-full border border-ink" />
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-3 p-3 rounded-xl"
                                        style="background: rgba(255,255,255,0.04);">
                                        <div class="w-2 h-2 rounded-full bg-orange-400 flex-shrink-0"></div>
                                        <div class="flex-1 min-w-0">
                                            <div class="text-xs font-medium">Audit sécurité SI</div>
                                            <div class="progress-bar mt-1">
                                                <div class="progress-fill" style="width: 42%"></div>
                                            </div>
                                        </div>
                                        <div class="flex -space-x-1">
                                            <img src="https://i.pravatar.cc/20?img=22"
                                                class="w-5 h-5 rounded-full border border-ink" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ======= TEAMS ======= -->
    <section id="equipes" class="py-28">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <span class="text-electric text-xs font-syne font-bold tracking-widest uppercase">Collaboration</span>
            <h2 class="font-syne font-extrabold text-4xl lg:text-5xl mt-3 mb-4">
                Vos équipes,<br><span class="text-gradient">synchronisées.</span>
            </h2>
            <p class="text-smoke max-w-md mx-auto mb-16">Que vous soyez 5 ou 500, TaskFlow s'adapte à votre
                organisation et votre façon de travailler.</p>

            <div class="grid md:grid-cols-3 gap-6">
                <div class="card-glass rounded-2xl p-8">
                    <img src="https://i.pravatar.cc/64?img=32" class="w-16 h-16 rounded-2xl mx-auto mb-4"
                        alt="PME" />
                    <h3 class="font-syne font-bold text-lg mb-2">PME & Startups</h3>
                    <p class="text-smoke text-sm mb-4">Démarrez vite, scalez facilement. Onboarding en moins de 10
                        minutes.</p>
                    <div class="tag inline-block" style="background: rgba(0,212,255,0.1); color: #00D4FF;">Gratuit
                        jusqu'à 10 users</div>
                </div>
                <div class="rounded-2xl p-8"
                    style="background: rgba(255,255,255,0.03); border: 1px solid rgba(200,255,0,0.25); backdrop-filter: blur(20px); transition: all 0.3s ease;">
                    <img src="https://i.pravatar.cc/64?img=44" class="w-16 h-16 rounded-2xl mx-auto mb-4"
                        alt="ETI" />
                    <h3 class="font-syne font-bold text-lg mb-2">ETI & Grandes entreprises</h3>
                    <p class="text-smoke text-sm mb-4">Gestion multi-départements, SSO, API et intégrations avancées.
                    </p>
                    <div class="tag inline-block" style="background: rgba(200,255,0,0.1); color: #C8FF00;">Populaire
                    </div>
                </div>
                <div class="card-glass rounded-2xl p-8">
                    <img src="https://i.pravatar.cc/64?img=55" class="w-16 h-16 rounded-2xl mx-auto mb-4"
                        alt="Agence" />
                    <h3 class="font-syne font-bold text-lg mb-2">Agences & Freelances</h3>
                    <p class="text-smoke text-sm mb-4">Gérez plusieurs clients, facturez au temps passé, livrez à
                        temps.</p>
                    <div class="tag inline-block" style="background: rgba(0,212,255,0.1); color: #00D4FF;">
                        Multi-client</div>
                </div>
            </div>
        </div>
    </section>

    <!-- ======= PRICING ======= -->
    <section id="tarifs" class="py-28 relative">
        <div class="absolute inset-0 opacity-20"
            style="background: radial-gradient(ellipse at center, rgba(0,212,255,0.1), transparent 70%);"></div>
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16">
                <span class="text-xs font-syne font-bold tracking-widest uppercase"
                    style="color: #C8FF00;">Tarifs</span>
                <h2 class="font-syne font-extrabold text-4xl lg:text-5xl mt-3">
                    Simple.<br><span class="text-gradient">Transparent.</span>
                </h2>
            </div>

            <div class="grid md:grid-cols-3 gap-6 max-w-5xl mx-auto">
                <div class="card-glass rounded-2xl p-8">
                    <div class="text-smoke text-sm font-medium mb-1">Starter</div>
                    <div class="font-syne font-extrabold text-4xl mb-1">Gratuit</div>
                    <div class="text-smoke text-xs mb-6">Pour toujours</div>
                    <ul class="space-y-3 mb-8 text-left">
                        <li class="flex items-center gap-2 text-sm"><span class="text-electric">✓</span> 10 membres
                        </li>
                        <li class="flex items-center gap-2 text-sm"><span class="text-electric">✓</span> 5 projets
                        </li>
                        <li class="flex items-center gap-2 text-sm"><span class="text-electric">✓</span> 2 GB stockage
                        </li>
                        <li class="flex items-center gap-2 text-sm text-smoke"><span>—</span> Analytics avancés</li>
                    </ul>
                    <a href="{{ route('register') }}"
                        class="block w-full py-3 rounded-xl border border-white/15 text-center text-sm font-syne font-bold hover:border-white/30 transition-all">
                        Démarrer
                    </a>
                </div>

                <div class="rounded-2xl p-8 relative"
                    style="background: linear-gradient(135deg, rgba(0,212,255,0.12), rgba(200,255,0,0.06)); border: 1px solid rgba(0,212,255,0.3);">
                    <div class="absolute -top-3 left-1/2 -translate-x-1/2">
                        <span class="btn-lime px-4 py-1 rounded-full text-xs font-syne font-bold">Le plus
                            populaire</span>
                    </div>
                    <div class="text-electric text-sm font-medium mb-1">Pro</div>
                    <div class="font-syne font-extrabold text-4xl mb-1">12 900 <span
                            class="text-lg font-normal text-smoke">FCFA</span></div>
                    <div class="text-smoke text-xs mb-6">par mois · par utilisateur</div>
                    <ul class="space-y-3 mb-8 text-left">
                        <li class="flex items-center gap-2 text-sm"><span class="text-electric">✓</span> Membres
                            illimités</li>
                        <li class="flex items-center gap-2 text-sm"><span class="text-electric">✓</span> Projets
                            illimités</li>
                        <li class="flex items-center gap-2 text-sm"><span class="text-electric">✓</span> 50 GB
                            stockage</li>
                        <li class="flex items-center gap-2 text-sm" style="color: #C8FF00;"><span>✓</span> Analytics
                            avancés</li>
                    </ul>
                    <a href="{{ route('register') }}"
                        class="btn-primary block w-full py-3 rounded-xl text-center text-sm font-syne font-bold">
                        Essai 14 jours gratuit
                    </a>
                </div>

                <div class="card-glass rounded-2xl p-8">
                    <div class="text-smoke text-sm font-medium mb-1">Enterprise</div>
                    <div class="font-syne font-extrabold text-4xl mb-1">Sur devis</div>
                    <div class="text-smoke text-xs mb-6">Personnalisable</div>
                    <ul class="space-y-3 mb-8 text-left">
                        <li class="flex items-center gap-2 text-sm" style="color: #C8FF00;"><span>✓</span> Tout dans
                            Pro</li>
                        <li class="flex items-center gap-2 text-sm" style="color: #C8FF00;"><span>✓</span> SSO / SAML
                        </li>
                        <li class="flex items-center gap-2 text-sm" style="color: #C8FF00;"><span>✓</span> SLA &
                            support dédié</li>
                        <li class="flex items-center gap-2 text-sm" style="color: #C8FF00;"><span>✓</span> Déploiement
                            on-premise</li>
                    </ul>
                    <a href="/cdn-cgi/l/email-protection#6b0804051f0a081f2b1f0a18000d07041c450204"
                        class="block w-full py-3 rounded-xl border border-white/15 text-center text-sm font-syne font-bold hover:border-white/30 transition-all">
                        Nous contacter
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- ======= CTA ======= -->
    <section class="py-20 px-6">
        <div class="max-w-4xl mx-auto text-center card-glass rounded-3xl p-16 relative overflow-hidden"
            style="border-color: rgba(0,212,255,0.2);">
            <div class="absolute inset-0 opacity-10 blur-3xl"
                style="background: radial-gradient(circle, #00D4FF, transparent);"></div>
            <div class="relative">
                <h2 class="font-syne font-extrabold text-4xl lg:text-5xl mb-4">
                    Prêt à transformer<br>votre <span class="text-gradient">productivité</span> ?
                </h2>
                <p class="text-smoke mb-10 max-w-md mx-auto">Rejoignez des milliers d'entreprises africaines qui
                    livrent leurs projets à temps grâce à TaskFlow.</p>
                <div class="flex flex-wrap justify-center gap-4">
                    <a href="{{ route('register') }}"
                        class="btn-lime px-8 py-4 rounded-xl font-syne font-extrabold text-base">
                        Démarrer gratuitement →
                    </a>
                    <a href="#"
                        class="px-8 py-4 rounded-xl border border-white/15 font-syne font-bold text-base hover:border-white/30 transition-all">
                        Parler à un expert
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- ======= FOOTER ======= -->
    <footer class="border-t border-white/5 py-12">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid md:grid-cols-4 gap-10 mb-10">
                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-8 h-8 rounded-lg flex items-center justify-center"
                            style="background: linear-gradient(135deg, #00D4FF, #0099BB);">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2m-6 9l2 2 4-4" />
                            </svg>
                        </div>
                        <span class="font-syne font-extrabold">Task<span class="text-gradient">Flow</span></span>
                    </div>
                    <p class="text-smoke text-xs leading-relaxed">La plateforme de gestion de tâches pensée pour les
                        entreprises africaines.</p>
                </div>
                <div>
                    <div class="font-syne font-bold text-sm mb-4">Produit</div>
                    <ul class="space-y-2">
                        <li><a href="#fonctionnalites"
                                class="text-smoke text-xs hover:text-white transition-colors">Fonctionnalités</a></li>
                        <li><a href="#tarifs" class="text-smoke text-xs hover:text-white transition-colors">Tarifs</a>
                        </li>
                        <li><a href="#"
                                class="text-smoke text-xs hover:text-white transition-colors">Roadmap</a></li>
                    </ul>
                </div>
                <div>
                    <div class="font-syne font-bold text-sm mb-4">Ressources</div>
                    <ul class="space-y-2">
                        <li><a href="#"
                                class="text-smoke text-xs hover:text-white transition-colors">Documentation</a></li>
                        <li><a href="#" class="text-smoke text-xs hover:text-white transition-colors">API</a>
                        </li>
                        <li><a href="#" class="text-smoke text-xs hover:text-white transition-colors">Blog</a>
                        </li>
                    </ul>
                </div>
                <div>
                    <div class="font-syne font-bold text-sm mb-4">Légal</div>
                    <ul class="space-y-2">
                        <li><a href="#"
                                class="text-smoke text-xs hover:text-white transition-colors">Confidentialité</a></li>
                        <li><a href="#" class="text-smoke text-xs hover:text-white transition-colors">CGU</a>
                        </li>
                        <li><a href="#"
                                class="text-smoke text-xs hover:text-white transition-colors">Contact</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-white/5 pt-6 flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-smoke text-xs">© {{ date('Y') }} TaskFlow. Tous droits réservés.</p>
                <p class="text-smoke text-xs">Fait avec ❤️ pour les entreprises africaines</p>
            </div>
