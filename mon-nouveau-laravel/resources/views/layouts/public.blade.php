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
<body class="antialiased bg-white text-slate-900 selection:bg-emerald-500 selection:text-white">
    <!-- 1. Barre Verte Officielle (Style UVBF) -->
    <div style="background-color: #006837;" class="py-6 text-white border-b-4 border-[#004a26]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center gap-8">
            <!-- Logo et Slogan -->
            <div class="flex items-center gap-6">
                <div class="bg-white p-2 rounded shadow-sm">
                    <img src="{{ asset('image/logo.png') }}" class="h-16 w-auto" alt="Logo UVBF">
                </div>
                <div class="flex flex-col">
                    <span class="text-3xl font-bold tracking-tight">UV-BF</span>
                    <span class="text-sm font-medium opacity-90">Une formation universitaire de qualité pour tous !</span>
                </div>
            </div>

            <!-- Contacts Rapides -->
            <div class="flex items-center gap-12 text-[11px] font-bold">
                <div class="flex flex-col">
                    <span class="uppercase opacity-80 mb-1">Téléphone</span>
                    <span class="text-sm text-yellow-400 leading-none tracking-tight">(+226) 02 20 31 31 / (+226) 50 54 35 35</span>
                </div>
                <div class="flex flex-col">
                    <span class="uppercase opacity-80 mb-1">E-mail</span>
                    <span class="text-sm text-yellow-400 leading-none tracking-tight">info@uv.bf</span>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. Menu de Navigation Moderne (Style Académique Premium) -->
    <nav class="bg-slate-50/95 backdrop-blur-md border-b border-slate-200/60 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Liens de Navigation (Desktop) -->
                <div class="hidden md:flex items-center space-x-1">
                    <a href="{{ route('public.home') }}" class="px-4 py-2.5 rounded-xl {{ request()->routeIs('public.home') ? 'bg-[#006837] text-white font-bold shadow-lg shadow-emerald-900/20' : 'text-slate-600 hover:bg-slate-200/50 hover:text-[#006837] font-semibold' }} transition-all text-[13px]">Accueil</a>
                    <a href="{{ route('public.about') }}" class="px-4 py-2.5 rounded-xl {{ request()->routeIs('public.about') ? 'bg-[#006837] text-white font-bold shadow-lg shadow-emerald-900/20' : 'text-slate-600 hover:bg-slate-200/50 hover:text-[#006837] font-semibold' }} transition-all text-[13px]">L'Université</a>
                    <a href="{{ route('public.formations') }}" class="px-4 py-2.5 rounded-xl {{ request()->routeIs('public.formations') ? 'bg-[#006837] text-white font-bold shadow-lg shadow-emerald-900/20' : 'text-slate-600 hover:bg-slate-200/50 hover:text-[#006837] font-semibold' }} transition-all text-[13px]">Formations</a>
                    <a href="{{ route('public.enseignants') }}" class="px-4 py-2.5 rounded-xl {{ request()->routeIs('public.enseignants') ? 'bg-[#006837] text-white font-bold shadow-lg shadow-emerald-900/20' : 'text-slate-600 hover:bg-slate-200/50 hover:text-[#006837] font-semibold' }} transition-all text-[13px]">Enseignants</a>
                    <a href="{{ route('public.actualites') }}" class="px-4 py-2.5 rounded-xl {{ request()->routeIs('public.actualites') ? 'bg-[#006837] text-white font-bold shadow-lg shadow-emerald-900/20' : 'text-slate-600 hover:bg-slate-200/50 hover:text-[#006837] font-semibold' }} transition-all text-[13px]">Actualités</a>
                    <a href="{{ route('public.contact') }}" class="px-4 py-2.5 rounded-xl {{ request()->routeIs('public.contact') ? 'bg-[#006837] text-white font-bold shadow-lg shadow-emerald-900/20' : 'text-slate-600 hover:bg-slate-200/50 hover:text-[#006837] font-semibold' }} transition-all text-[13px]">Contact</a>
                </div>

                <!-- Logo Mobile (Visible uniquement sur mobile dans la nav) -->
                <div class="md:hidden flex items-center">
                    <span class="text-xl font-black text-[#006837] tracking-tighter">UVBF</span>
                </div>

                <!-- Bouton Menu Mobile -->
                <div class="md:hidden flex items-center">
                    <button id="mobile-menu-btn" class="p-2 rounded-xl bg-slate-200/50 text-[#006837]">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
                    </button>
                </div>

                <!-- Actions (Desktop Discret) -->
                <div class="hidden lg:flex items-center">
                    <div class="h-8 w-[1px] bg-slate-200 mx-6"></div>
                    <span class="text-[10px] font-black uppercase tracking-widest text-slate-400">Portail Officiel</span>
                </div>
            </div>
        </div>

        <!-- Menu Mobile Drawer (Caché par défaut) -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-b border-slate-200 animate-in slide-in-from-top duration-300">
            <div class="px-4 pt-2 pb-6 space-y-1">
                <a href="{{ route('public.home') }}" class="block px-4 py-3 rounded-xl font-bold text-slate-700 hover:bg-slate-50">Accueil</a>
                <a href="{{ route('public.about') }}" class="block px-4 py-3 rounded-xl font-bold text-slate-700 hover:bg-slate-50">L'Université</a>
                <a href="{{ route('public.formations') }}" class="block px-4 py-3 rounded-xl font-bold text-slate-700 hover:bg-slate-50">Formations</a>
                <a href="{{ route('public.enseignants') }}" class="block px-4 py-3 rounded-xl font-bold text-slate-700 hover:bg-slate-50">Enseignants</a>
                <a href="{{ route('public.actualites') }}" class="block px-4 py-3 rounded-xl font-bold text-slate-700 hover:bg-slate-50">Actualités</a>
                <a href="{{ route('public.contact') }}" class="block px-4 py-3 rounded-xl font-bold text-slate-700 hover:bg-slate-50 text-[#006837]">Contact</a>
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
