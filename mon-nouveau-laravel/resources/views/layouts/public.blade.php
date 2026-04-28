<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'UVBF - Université Virtuelle du Burkina Faso')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; }
    </style>
</head>
<body class="antialiased bg-white text-slate-900 selection:bg-[#006837] selection:text-white">
    <!-- 1. Barre Institutionnelle UVBF (Style Prestige) -->
    <div style="background-color: #006837;" class="py-4 text-white relative z-[60]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center">
            <div class="flex items-center gap-12">
                <!-- Logo & Identité -->
                <div class="flex items-center gap-5">
                    <div class="bg-white p-2 rounded-xl shadow-xl">
                        <img src="{{ asset('image/logo.png') }}" class="h-14 w-auto" alt="Logo UVBF">
                    </div>
                    <div class="flex flex-col">
                        <span class="text-2xl font-black tracking-tighter leading-none">UV-BF</span>
                        <span class="text-[9px] font-black uppercase tracking-[0.2em] opacity-70">Burkina Faso</span>
                    </div>
                </div>
                
                <!-- Slogan (Desktop) -->
                <div class="hidden lg:block h-8 w-px bg-white/20 mx-2"></div>
                <p class="hidden lg:block text-[11px] font-black uppercase tracking-widest opacity-60">L'excellence numérique pour tous</p>
            </div>

            <!-- Liens d'accès rapides -->
            <div class="flex items-center gap-8">
                <a href="mailto:info@uv.bf" class="hidden md:flex items-center gap-2 text-[10px] font-black uppercase tracking-widest hover:text-yellow-400 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    info@uv.bf
                </a>
                <div class="h-4 w-px bg-white/20"></div>
                <span class="text-[10px] font-black uppercase tracking-widest text-yellow-400">+(226) 02 20 31 31</span>
            </div>
        </div>
    </div>

    <!-- 2. Menu de Navigation Prestige (Sticky) -->
    <nav class="bg-white/95 backdrop-blur-md border-b border-slate-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Liens de Navigation -->
                <div class="hidden md:flex items-center space-x-1">
                    @php
                        $links = [
                            'public.home' => 'Accueil',
                            'public.about' => 'L\'Institution',
                            'public.formations' => 'Formations',
                            'public.enseignants' => 'Faculté',
                            'public.actualites' => 'Journal',
                            'public.contact' => 'Contact'
                        ];
                    @endphp
                    @foreach($links as $route => $label)
                    <a href="{{ route($route) }}" class="relative group px-5 py-2 text-[12px] font-black uppercase tracking-[0.15em] {{ request()->routeIs($route) ? 'text-[#006837]' : 'text-slate-500 hover:text-slate-900' }} transition-colors">
                        {{ $label }}
                        <span class="absolute bottom-0 left-5 right-5 h-0.5 bg-[#006837] transform {{ request()->routeIs($route) ? 'scale-x-100' : 'scale-x-0 group-hover:scale-x-100' }} transition-transform duration-500"></span>
                    </a>
                    @endforeach
                </div>

                <!-- Actions (Desktop Discret) -->
                <div class="hidden lg:flex items-center">
                    <div class="h-8 w-[1px] bg-slate-100 mx-6"></div>
                    <div class="flex flex-col text-right">
                        <span class="text-[9px] font-black uppercase tracking-[0.2em] text-slate-400">Portail Officiel</span>
                        <span class="text-[10px] font-black text-[#006837]">2026 • Session Ouverte</span>
                    </div>
                </div>

                <!-- Bouton Menu Mobile -->
                <div class="md:hidden flex items-center">
                    <button id="mobile-menu-btn" class="p-3 rounded-2xl bg-slate-50 text-slate-900 border border-slate-100 shadow-sm">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Menu Mobile Drawer -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-slate-100 py-6">
            <div class="px-6 space-y-4">
                @foreach($links as $route => $label)
                <a href="{{ route($route) }}" class="block text-sm font-black uppercase tracking-widest {{ request()->routeIs($route) ? 'text-[#006837]' : 'text-slate-500' }}">{{ $label }}</a>
                @endforeach
                <a href="{{ route('preinscriptions.create') }}" class="block text-center py-4 bg-[#006837] text-white rounded-2xl font-black text-[10px] uppercase tracking-widest mt-8">Candidature</a>
            </div>
        </div>
    </nav>

    <main class="min-h-screen">
        @yield('content')
    </main>

    <!-- Footer Officiel UVBF -->
    <footer class="bg-slate-900 text-slate-400 py-16 border-t-8 border-[#008b38]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Bandeau Valeurs Horizontal -->
            <div class="flex flex-wrap justify-center gap-6 sm:gap-12 mb-16 pb-12 border-b border-slate-800 text-center">
                <div class="group">
                    <div class="text-[#008b38] font-black text-xs uppercase tracking-widest mb-1">NUMÉRIQUE</div>
                    <div class="h-1 w-0 group-hover:w-full bg-[#008b38] transition-all mx-auto"></div>
                </div>
                <div class="group">
                    <div class="text-white font-black text-xs uppercase tracking-widest mb-1">Flexible</div>
                    <div class="h-1 w-0 group-hover:w-full bg-white transition-all mx-auto"></div>
                </div>
                <div class="group">
                    <div class="text-[#008b38] font-black text-xs uppercase tracking-widest mb-1">APPRENTISSAGE</div>
                    <div class="h-1 w-0 group-hover:w-full bg-[#008b38] transition-all mx-auto"></div>
                </div>
                <div class="group">
                    <div class="text-white font-black text-xs uppercase tracking-widest mb-1">Inclusif</div>
                    <div class="h-1 w-0 group-hover:w-full bg-white transition-all mx-auto"></div>
                </div>
                <div class="group">
                    <div class="text-[#008b38] font-black text-xs uppercase tracking-widest mb-1">ACCÈS POUR TOUS</div>
                    <div class="h-1 w-0 group-hover:w-full bg-[#008b38] transition-all mx-auto"></div>
                </div>
            </div>

            <!-- Grille Principale Horizontale -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 items-start mb-16">
                <!-- Description UVBF -->
                <div class="space-y-6">
                    <img src="{{ asset('image/logo.png') }}" class="h-16 w-auto brightness-0 invert" alt="Logo UVBF">
                    <div class="text-white font-black text-3xl">UVBF</div>
                    <p class="text-[13px] leading-relaxed text-slate-300">
                        L'Université Virtuelle du Burkina Faso forme les futurs leaders de l'économie numérique africaine grâce à un enseignement flexible et de haute qualité.
                    </p>
                    <div class="flex flex-col gap-2 text-[11px] font-bold">
                        <span class="text-slate-500 uppercase tracking-widest">Ouagadougou, Burkina Faso</span>
                        <span class="text-[#008b38]">contact@uvbf.bf</span>
                    </div>
                </div>

                <!-- Liens Université -->
                <div>
                    <h4 class="text-white font-black mb-8 text-sm uppercase tracking-widest">Université</h4>
                    <ul class="space-y-4 text-[13px]">
                        <li><a href="{{ route('public.about') }}" class="hover:text-[#008b38] transition-colors flex items-center gap-2"><span>&rsaquo;</span> À Propos</a></li>
                        <li><a href="{{ route('public.formations') }}" class="hover:text-[#008b38] transition-colors flex items-center gap-2"><span>&rsaquo;</span> Formations</a></li>
                        <li><a href="{{ route('public.enseignants') }}" class="hover:text-[#008b38] transition-colors flex items-center gap-2"><span>&rsaquo;</span> Enseignants</a></li>
                        <li><a href="{{ route('public.actualites') }}" class="hover:text-[#008b38] transition-colors flex items-center gap-2"><span>&rsaquo;</span> Actualités</a></li>
                    </ul>
                </div>

                <!-- Liens Admission -->
                <div>
                    <h4 class="text-white font-black mb-8 text-sm uppercase tracking-widest">Admission</h4>
                    <ul class="space-y-4 text-[13px]">
                        <li><a href="{{ route('preinscriptions.create') }}" class="hover:text-[#008b38] transition-colors flex items-center gap-2"><span>&rsaquo;</span> Pré-inscription</a></li>
                        <li><a href="{{ route('public.debouches') }}" class="hover:text-[#008b38] transition-colors flex items-center gap-2"><span>&rsaquo;</span> Débouchés</a></li>
                        <li><a href="#" class="hover:text-[#008b38] transition-colors flex items-center gap-2"><span>&rsaquo;</span> Aide & FAQ</a></li>
                        <li><a href="#" class="hover:text-[#008b38] transition-colors flex items-center gap-2"><span>&rsaquo;</span> Bourses d'études</a></li>
                        <li><a href="{{ route('public.contact') }}" class="hover:text-[#008b38] transition-colors flex items-center gap-2"><span>&rsaquo;</span> Contact</a></li>
                    </ul>
                </div>

                <!-- Besoin d'aide -->
                <div class="bg-slate-800/40 p-8 rounded-[2.5rem] border border-slate-700/50">
                    <h4 class="text-white font-black mb-4 text-xs uppercase tracking-[0.2em]">Besoin d'aide ?</h4>
                    <p class="text-[12px] text-slate-400 mb-8 leading-relaxed italic">
                        Nos conseillers vous accompagnent dans votre projet académique.
                    </p>
                    <a href="{{ route('public.contact') }}" class="inline-flex items-center justify-center w-full py-4 bg-[#008b38] text-white rounded-2xl font-bold text-xs hover:bg-[#006e2c] transition-all shadow-lg shadow-emerald-900/20 group">
                        Nous écrire
                        <svg class="w-4 h-4 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7-7 7"></path></svg>
                    </a>
                </div>
            </div>

            <!-- Copyright Final -->
            <div class="pt-10 border-t border-slate-800 text-center">
                <p class="text-[10px] font-bold tracking-[0.3em] uppercase opacity-40">
                    &copy; {{ date('Y') }} Université Virtuelle du Burkina Faso (UVBF). Excellence Numérique pour Tous.
                </p>
            </div>
        </div>
    </footer>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 1000, once: true });
        document.getElementById('mobile-menu-btn').addEventListener('click', function() {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });
    </script>
</body>
</html>
