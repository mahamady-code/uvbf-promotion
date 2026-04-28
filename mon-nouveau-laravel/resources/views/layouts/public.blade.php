<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'UVBF - Université Virtuelle du Burkina Faso')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="antialiased bg-white text-slate-900 selection:bg-emerald-500 selection:text-white">

    <!-- 1. Top Bar Fine (Contacts) -->
    <div class="bg-slate-900 text-slate-400 py-3 text-[11px] font-bold tracking-widest border-b border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center">
            <div class="flex gap-8">
                <span class="flex items-center gap-2">
                    <svg class="w-3 h-3 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                    (+226) 02 20 31 31
                </span>
                <span class="flex items-center gap-2">
                    <svg class="w-3 h-3 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    INFO@UV.BF
                </span>
            </div>
            <div class="hidden sm:block opacity-70 uppercase tracking-tighter">République du Burkina Faso</div>
        </div>
    </div>

    <!-- 2. Barre de Navigation Principale -->
    <nav class="bg-white/80 backdrop-blur-xl sticky top-0 z-50 border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-24">
                <!-- Logo -->
                <a href="{{ route('public.home') }}" class="flex items-center gap-4 group">
                    <img src="https://uv.bf/wp-content/uploads/2021/04/logo-uv-bf-300x129.png" class="h-12 w-auto transition-transform group-hover:scale-105" alt="Logo UVBF">
                    <div class="h-10 w-px bg-slate-200 hidden md:block"></div>
                    <span class="text-2xl font-extrabold tracking-tight text-slate-900 hidden md:block">UVBF</span>
                </a>
                
                <!-- Menu Principal -->
                <div class="hidden lg:flex items-center space-x-1">
                    <a href="{{ route('public.home') }}" class="px-4 py-2 rounded-full {{ request()->routeIs('public.home') ? 'bg-emerald-50 text-emerald-700 font-bold' : 'text-slate-600 hover:text-emerald-600 font-semibold' }} transition-all text-[14px]">Accueil</a>
                    <a href="{{ route('public.about') }}" class="px-4 py-2 rounded-full {{ request()->routeIs('public.about') ? 'bg-emerald-50 text-emerald-700 font-bold' : 'text-slate-600 hover:text-emerald-600 font-semibold' }} transition-all text-[14px]">L'Université</a>
                    <a href="{{ route('public.formations') }}" class="px-4 py-2 rounded-full {{ request()->routeIs('public.formations') ? 'bg-emerald-50 text-emerald-700 font-bold' : 'text-slate-600 hover:text-emerald-600 font-semibold' }} transition-all text-[14px]">Formations</a>
                    <a href="{{ route('public.enseignants') }}" class="px-4 py-2 rounded-full {{ request()->routeIs('public.enseignants') ? 'bg-emerald-50 text-emerald-700 font-bold' : 'text-slate-600 hover:text-emerald-600 font-semibold' }} transition-all text-[14px]">Enseignants</a>
                    <a href="{{ route('public.actualites') }}" class="px-4 py-2 rounded-full {{ request()->routeIs('public.actualites') ? 'bg-emerald-50 text-emerald-700 font-bold' : 'text-slate-600 hover:text-emerald-600 font-semibold' }} transition-all text-[14px]">Actualités</a>
                    <a href="{{ route('public.contact') }}" class="px-4 py-2 rounded-full {{ request()->routeIs('public.contact') ? 'bg-emerald-50 text-emerald-700 font-bold' : 'text-slate-600 hover:text-emerald-600 font-semibold' }} transition-all text-[14px]">Contact</a>
                </div>

                <!-- Bouton Action -->
                <div class="hidden md:block">
                    <a href="{{ route('preinscriptions.create') }}" class="bg-emerald-600 text-white px-8 py-4 rounded-2xl font-bold text-sm hover:bg-emerald-700 transition shadow-xl shadow-emerald-100 flex items-center gap-3 group">
                        S'inscrire
                        <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7-7 7"></path></svg>
                    </a>
                </div>

                <!-- Mobile Trigger -->
                <button id="mobile-menu-btn" class="lg:hidden p-3 bg-slate-50 rounded-xl text-slate-600 focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
            </div>
        </div>

        <!-- Menu Mobile -->
        <div id="mobile-menu" class="hidden bg-white border-b border-slate-100 p-6 space-y-2 lg:!hidden">
            <a href="{{ route('public.home') }}" class="block p-4 rounded-xl font-bold {{ request()->routeIs('public.home') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-900' }}">Accueil</a>
            <a href="{{ route('public.about') }}" class="block p-4 rounded-xl font-bold {{ request()->routeIs('public.about') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-900' }}">L'Université</a>
            <a href="{{ route('public.formations') }}" class="block p-4 rounded-xl font-bold {{ request()->routeIs('public.formations') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-900' }}">Nos Formations</a>
            <a href="{{ route('public.actualites') }}" class="block p-4 rounded-xl font-bold {{ request()->routeIs('public.actualites') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-900' }}">Actualités</a>
            <a href="{{ route('public.contact') }}" class="block p-4 rounded-xl font-bold {{ request()->routeIs('public.contact') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-900' }}">Contact</a>
            <a href="{{ route('preinscriptions.create') }}" class="block p-4 rounded-xl font-bold text-white bg-emerald-600 text-center shadow-lg">S'inscrire maintenant</a>
        </div>
    </nav>

    <main class="min-h-screen">
        @yield('content')
    </main>

    <!-- Footer Stylisé -->
    <footer class="bg-slate-900 text-slate-400 py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-16">
                <div class="col-span-1 md:col-span-1">
                    <img src="https://uv.bf/wp-content/uploads/2021/04/logo-uv-bf-300x129.png" class="h-12 w-auto brightness-0 invert mb-8" alt="Logo UVBF">
                    <p class="text-sm leading-relaxed">
                        L'Université Virtuelle du Burkina Faso forme les leaders de demain grâce à la puissance du numérique.
                    </p>
                </div>
                <div>
                    <h4 class="text-white font-bold mb-8 uppercase tracking-widest text-[10px]">Navigation</h4>
                    <ul class="space-y-4 text-sm font-medium">
                        <li><a href="{{ route('public.about') }}" class="hover:text-emerald-400 transition">Notre Université</a></li>
                        <li><a href="{{ route('public.formations') }}" class="hover:text-emerald-400 transition">Nos Formations</a></li>
                        <li><a href="{{ route('public.enseignants') }}" class="hover:text-emerald-400 transition">Corps Professoral</a></li>
                        <li><a href="{{ route('public.actualites') }}" class="hover:text-emerald-400 transition">Actualités</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-bold mb-8 uppercase tracking-widest text-[10px]">Admission</h4>
                    <ul class="space-y-4 text-sm font-medium">
                        <li><a href="{{ route('preinscriptions.create') }}" class="hover:text-emerald-400 transition">Pré-inscription</a></li>
                        <li><a href="{{ route('public.debouches') }}" class="hover:text-emerald-400 transition">Débouchés</a></li>
                        <li><a href="#" class="hover:text-emerald-400 transition">Aide & Support</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-bold mb-8 uppercase tracking-widest text-[10px]">Nous contacter</h4>
                    <p class="text-sm leading-relaxed mb-4">Ouagadougou, Burkina Faso</p>
                    <p class="text-emerald-500 font-bold text-sm">contact@uvbf.bf</p>
                    <p class="text-white font-bold text-sm mt-2">+(226) 02 20 31 31</p>
                </div>
            </div>
            <div class="mt-20 pt-10 border-t border-slate-800 text-center text-[10px] font-bold tracking-widest uppercase opacity-40">
                &copy; {{ date('Y') }} Université Virtuelle du Burkina Faso (UVBF). Tous droits réservés.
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
