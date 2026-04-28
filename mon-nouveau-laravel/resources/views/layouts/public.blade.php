<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'UVBF - Université Virtuelle du Burkina Faso')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>
<body class="antialiased bg-slate-50 text-slate-800 font-sans selection:bg-emerald-500 selection:text-white">
    <!-- Mini Top Bar Fine -->
    <div class="bg-emerald-900 text-emerald-100 py-2 text-[10px] font-bold tracking-widest hidden md:block">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between">
            <div class="flex gap-6">
                <span>📞 (+226) 02 20 31 31</span>
                <span>📧 INFO@UV.BF</span>
            </div>
            <div>UNIVERSITÉ VIRTUELLE DU BURKINA FASO</div>
        </div>
    </div>

    <nav class="bg-white/90 backdrop-blur-md sticky top-0 z-50 border-b border-slate-100 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logo Officiel dans Nav Moderne -->
                <a href="{{ route('public.home') }}" class="flex items-center gap-3 group">
                    <img src="https://uv.bf/wp-content/uploads/2021/04/logo-uv-bf-300x129.png" class="h-10 w-auto" alt="Logo UVBF">
                    <div class="h-8 w-px bg-slate-200 mx-2"></div>
                    <span class="text-xl font-black text-slate-900 tracking-tighter">UVBF</span>
                </a>
                
                <!-- Menu Bureau -->
                <div class="hidden lg:flex items-center space-x-10">
                    <a href="{{ route('public.home') }}" class="{{ request()->routeIs('public.home') ? 'text-emerald-600 border-b-2 border-emerald-600' : 'text-slate-600 hover:text-emerald-600' }} font-bold text-[14px] py-1 transition-all duration-300">Accueil</a>
                    <a href="{{ route('public.about') }}" class="{{ request()->routeIs('public.about') ? 'text-emerald-600 border-b-2 border-emerald-600' : 'text-slate-600 hover:text-emerald-600' }} font-bold text-[14px] py-1 transition-all duration-300">L'UVBF</a>
                    <a href="{{ route('public.formations') }}" class="{{ request()->routeIs('public.formations') ? 'text-emerald-600 border-b-2 border-emerald-600' : 'text-slate-600 hover:text-emerald-600' }} font-bold text-[14px] py-1 transition-all duration-300">Formations</a>
                    <a href="{{ route('public.actualites') }}" class="{{ request()->routeIs('public.actualites') ? 'text-emerald-600 border-b-2 border-emerald-600' : 'text-slate-600 hover:text-emerald-600' }} font-bold text-[14px] py-1 transition-all duration-300">Actualités</a>
                </div>

                <!-- Actions -->
                <div class="hidden md:flex items-center space-x-4">
                    <a href="{{ route('login') }}" class="text-slate-500 hover:text-slate-900 font-bold text-xs uppercase tracking-widest transition">Connexion</a>
                    <a href="{{ route('preinscriptions.create') }}" class="bg-emerald-600 text-white px-6 py-3 rounded-xl font-bold text-xs uppercase tracking-widest hover:bg-emerald-700 transition shadow-lg shadow-emerald-200">Postuler</a>
                </div>

                <!-- Bouton Mobile -->
                <div class="lg:hidden flex items-center">
                    <button id="mobile-menu-btn" class="p-2 text-slate-600">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Menu Mobile -->
        <div id="mobile-menu" class="hidden lg:hidden absolute w-full bg-white border-b border-slate-100 shadow-xl pb-8 pt-4 px-6 flex flex-col space-y-4">
            <a href="{{ route('public.home') }}" class="text-slate-900 font-bold text-sm uppercase tracking-widest">Accueil</a>
            <a href="{{ route('public.about') }}" class="text-slate-900 font-bold text-sm uppercase tracking-widest">L'UVBF</a>
            <a href="{{ route('public.formations') }}" class="text-slate-900 font-bold text-sm uppercase tracking-widest">Formations</a>
            <hr class="border-slate-100">
            <a href="{{ route('preinscriptions.create') }}" class="w-full py-4 text-center font-bold text-white bg-emerald-600 rounded-xl shadow-lg">Postuler maintenant</a>
        </div>
    </nav>

    <main class="min-h-screen">
        @yield('content')
    </main>

    <footer class="bg-slate-900 text-slate-400 py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-12">
                <!-- Colonne 1: Marque -->
                <div class="col-span-1 md:col-span-1">
                    <div class="flex items-center gap-3 mb-6">
                        <img src="https://uv.bf/wp-content/uploads/2021/04/logo-uv-bf-300x129.png" class="h-8 w-auto brightness-0 invert" alt="Logo UVBF">
                        <span class="text-white text-2xl font-black tracking-tighter">UVBF</span>
                    </div>
                    <p class="text-sm leading-relaxed mb-6">
                        L'Université Virtuelle du Burkina Faso forme les futurs leaders de l'économie numérique africaine.
                    </p>
                </div>

                <!-- Colonne 2: Université -->
                <div>
                    <h4 class="text-white font-bold mb-6">Université</h4>
                    <ul class="space-y-4 text-sm">
                        <li><a href="{{ route('public.about') }}" class="hover:text-emerald-400 transition">À Propos</a></li>
                        <li><a href="{{ route('public.formations') }}" class="hover:text-emerald-400 transition">Formations</a></li>
                        <li><a href="{{ route('public.actualites') }}" class="hover:text-emerald-400 transition">Actualités</a></li>
                    </ul>
                </div>

                <!-- Colonne 3: Admission -->
                <div>
                    <h4 class="text-white font-bold mb-6">Admission</h4>
                    <ul class="space-y-4 text-sm">
                        <li><a href="{{ route('preinscriptions.create') }}" class="hover:text-emerald-400 transition">Pré-inscription</a></li>
                        <li><a href="#" class="hover:text-emerald-400 transition">Aide & FAQ</a></li>
                    </ul>
                </div>

                <!-- Colonne 4: Contact -->
                <div>
                    <h4 class="text-white font-bold mb-6">Contact</h4>
                    <ul class="space-y-4 text-sm">
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-emerald-500 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            Ouagadougou, BF
                        </li>
                    </ul>
                </div>
            </div>
            <div class="mt-16 pt-8 border-t border-slate-800 text-center text-xs">
                &copy; {{ date('Y') }} Université Virtuelle du Burkina Faso (UVBF).
            </div>
        </div>
    </footer>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000,
            once: true,
            easing: 'ease-out-cubic',
        });
        
        document.getElementById('mobile-menu-btn').addEventListener('click', function() {
            var menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });
    </script>
</body>
</html>
