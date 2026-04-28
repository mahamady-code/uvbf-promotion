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

    <!-- 1. Top Bar UVBF (Contacts) -->
    <div class="bg-[#008b38] text-white py-3 text-[11px] font-bold tracking-widest border-b border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center">
            <div class="flex gap-8">
                <span class="flex items-center gap-2">
                    <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                    (+226) 02 20 31 31
                </span>
                <span class="flex items-center gap-2">
                    <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    INFO@UV.BF
                </span>
            </div>
            <div class="hidden sm:block opacity-90 uppercase tracking-tighter">République du Burkina Faso</div>
        </div>
    </div>

    <!-- 2. Barre de Navigation Principale -->
    <nav class="bg-white/80 backdrop-blur-xl sticky top-0 z-50 border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-24">
                <!-- Logo -->
                <a href="{{ route('public.home') }}" class="flex items-center gap-4 group">
                    <img src="{{ asset('image/logo.png') }}" class="h-14 w-auto transition-transform group-hover:scale-105" alt="UVBF Logo">
                    <div class="h-10 w-px bg-slate-200 hidden md:block"></div>
                    <span class="text-2xl font-extrabold tracking-tight text-slate-900 hidden md:block">UVBF</span>
                </a>
                
                <!-- Menu Principal -->
                <div class="hidden lg:flex items-center space-x-1">
                    <a href="{{ route('public.home') }}" class="px-4 py-2 rounded-full {{ request()->routeIs('public.home') ? 'bg-[#008b38]/10 text-[#008b38] font-bold' : 'text-slate-600 hover:text-[#008b38] font-semibold' }} transition-all text-[14px]">Accueil</a>
                    <a href="{{ route('public.about') }}" class="px-4 py-2 rounded-full {{ request()->routeIs('public.about') ? 'bg-[#008b38]/10 text-[#008b38] font-bold' : 'text-slate-600 hover:text-[#008b38] font-semibold' }} transition-all text-[14px]">L'Université</a>
                    <a href="{{ route('public.formations') }}" class="px-4 py-2 rounded-full {{ request()->routeIs('public.formations') ? 'bg-[#008b38]/10 text-[#008b38] font-bold' : 'text-slate-600 hover:text-[#008b38] font-semibold' }} transition-all text-[14px]">Formations</a>
                    <a href="{{ route('public.enseignants') }}" class="px-4 py-2 rounded-full {{ request()->routeIs('public.enseignants') ? 'bg-[#008b38]/10 text-[#008b38] font-bold' : 'text-slate-600 hover:text-[#008b38] font-semibold' }} transition-all text-[14px]">Enseignants</a>
                    <a href="{{ route('public.actualites') }}" class="px-4 py-2 rounded-full {{ request()->routeIs('public.actualites') ? 'bg-[#008b38]/10 text-[#008b38] font-bold' : 'text-slate-600 hover:text-[#008b38] font-semibold' }} transition-all text-[14px]">Actualités</a>
                    <a href="{{ route('public.contact') }}" class="px-4 py-2 rounded-full {{ request()->routeIs('public.contact') ? 'bg-[#008b38]/10 text-[#008b38] font-bold' : 'text-slate-600 hover:text-[#008b38] font-semibold' }} transition-all text-[14px]">Contact</a>
                </div>

                <!-- Actions -->
                <div class="hidden md:flex items-center gap-8">
                    <a href="{{ route('login') }}" class="text-slate-500 hover:text-[#008b38] font-bold text-sm transition-colors">Connexion</a>
                    <a href="{{ route('preinscriptions.create') }}" style="background-color: #008b38;" class="text-white px-8 py-4 rounded-2xl font-bold text-sm hover:opacity-90 transition shadow-xl shadow-emerald-900/10 flex items-center gap-3 group">
                        S'inscrire
                        <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7-7 7"></path></svg>
                    </a>
                </div>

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
