<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'UVBF - Université Virtuelle du Burkina Faso')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>
    <body class="antialiased bg-slate-50 text-slate-800 font-sans selection:bg-uv-green-500 selection:text-white">
    <nav class="bg-white/90 backdrop-blur-md sticky top-0 z-50 border-b border-slate-100 shadow-sm relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <a href="{{ url('/') }}" class="flex items-center gap-4 hover:opacity-80 transition">
                    <img src="{{ asset('logo.png') }}" class="h-12 w-auto object-contain" alt="Logo UVBF">
                    <span class="hidden md:block text-2xl font-black tracking-tight text-slate-900">UVBF</span>
                </a>
                
                <!-- Menu Bureau -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('public.about') }}" class="text-slate-600 hover:text-uv-green-600 font-semibold text-sm tracking-wide transition">L'UVBF</a>
                    <a href="{{ route('public.formations') }}" class="text-slate-600 hover:text-uv-green-600 font-semibold text-sm tracking-wide transition">Formations</a>
                    <a href="{{ route('public.debouches') }}" class="text-slate-600 hover:text-uv-green-600 font-semibold text-sm tracking-wide transition">Débouchés</a>
                    <a href="{{ route('public.enseignants') }}" class="text-slate-600 hover:text-uv-green-600 font-semibold text-sm tracking-wide transition">L'Équipe</a>
                    <a href="{{ route('public.actualites') }}" class="text-slate-600 hover:text-uv-green-600 font-semibold text-sm tracking-wide transition">Actualités</a>
                    <a href="{{ route('public.contact') }}" class="text-slate-600 hover:text-uv-green-600 font-semibold text-sm tracking-wide transition">Contact</a>
                    <div class="h-6 w-px bg-slate-200"></div>
                    @auth
                        <a href="{{ url('/dashboard') }}" class="px-5 py-2.5 rounded-full bg-green-600 text-white font-medium text-sm hover:bg-green-700 transition shadow-lg shadow-green-200 flex items-center gap-2">Mon espace</a>
                    @else
                        <a href="{{ route('login') }}" class="text-uv-green-600 font-semibold text-sm hover:text-uv-green-800 transition">Connexion</a>
                        <a href="{{ route('register') }}" class="text-uv-green-600 font-semibold text-sm hover:text-uv-green-800 transition">Créer un compte</a>
                    @endauth
                </div>

                <!-- Bouton Mobile -->
                <div class="md:hidden flex items-center">
                    <button id="mobile-menu-btn" class="text-slate-600 hover:text-uv-green-600 focus:outline-none p-2">
                        <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Menu Mobile (Caché par défaut) -->
        <div id="mobile-menu" class="hidden md:hidden absolute w-full bg-white border-b border-slate-100 shadow-xl pb-6 pt-2 px-4 flex flex-col space-y-4">
            <a href="{{ route('public.about') }}" class="text-slate-600 font-bold block px-2 py-1 hover:text-uv-green-600">L'UVBF</a>
            <a href="{{ route('public.formations') }}" class="text-slate-600 font-bold block px-2 py-1 hover:text-uv-green-600">Formations</a>
            <a href="{{ route('public.debouches') }}" class="text-slate-600 font-bold block px-2 py-1 hover:text-uv-green-600">Débouchés</a>
            <a href="{{ route('public.enseignants') }}" class="text-slate-600 font-bold block px-2 py-1 hover:text-uv-green-600">L'Équipe</a>
            <a href="{{ route('public.actualites') }}" class="text-slate-600 font-bold block px-2 py-1 hover:text-uv-green-600">Actualités</a>
            <a href="{{ route('public.contact') }}" class="text-slate-600 font-bold block px-2 py-1 hover:text-blue-600">Contact</a>
            <hr class="my-2 border-slate-100">
            @auth
                <a href="{{ url('/dashboard') }}" class="w-full text-center py-3 rounded-full bg-green-600 text-white font-bold block">Mon espace</a>
            @else
                <a href="{{ route('login') }}" class="w-full text-center py-3 rounded-full bg-blue-50 text-blue-800 font-bold block">Connexion</a>
                <a href="{{ route('register') }}" class="w-full text-center py-3 rounded-full bg-slate-100 text-slate-900 font-bold block">Créer un compte</a>
            @endauth
        </div>
    </nav>
    <main class="min-h-screen">
        @yield('content')
    </main>
    <footer class="bg-slate-900 text-slate-400 py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12">
                <!-- Colonne 1: Marque -->
                <div class="col-span-1 md:col-span-1">
                    <div class="flex items-center gap-3 mb-6">
                        <img src="{{ asset('logo.png') }}" class="h-10 w-auto brightness-0 invert" alt="Logo UVBF">
                        <span class="text-white text-2xl font-black tracking-tighter">UVBF</span>
                    </div>
                    <p class="text-sm leading-relaxed mb-6">
                        L'Université Virtuelle du Burkina Faso forme les futurs leaders de l'économie numérique africaine grâce à un enseignement flexible et de haute qualité.
                    </p>
                    <div class="flex gap-4">
                        <!-- Icônes réseaux sociaux simplifiées -->
                        <a href="#" class="hover:text-emerald-400 transition"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg></a>
                        <a href="#" class="hover:text-emerald-400 transition"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.918 4.918 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.84 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg></a>
                    </div>
                </div>

                <!-- Colonne 2: Liens Rapides -->
                <div>
                    <h4 class="text-white font-bold mb-6">Université</h4>
                    <ul class="space-y-4 text-sm">
                        <li><a href="{{ route('public.about') }}" class="hover:text-emerald-400 transition">À Propos</a></li>
                        <li><a href="{{ route('public.formations') }}" class="hover:text-emerald-400 transition">Formations</a></li>
                        <li><a href="{{ route('public.enseignants') }}" class="hover:text-emerald-400 transition">Enseignants</a></li>
                        <li><a href="{{ route('public.actualites') }}" class="hover:text-emerald-400 transition">Actualités</a></li>
                    </ul>
                </div>

                <!-- Colonne 3: Admission -->
                <div>
                    <h4 class="text-white font-bold mb-6">Admission</h4>
                    <ul class="space-y-4 text-sm">
                        <li><a href="{{ route('preinscriptions.create') }}" class="hover:text-emerald-400 transition">Pré-inscription</a></li>
                        <li><a href="{{ route('public.debouches') }}" class="hover:text-emerald-400 transition">Débouchés</a></li>
                        <li><a href="#" class="hover:text-emerald-400 transition">Aide & FAQ</a></li>
                        <li><a href="#" class="hover:text-emerald-400 transition">Bourses d'études</a></li>
                    </ul>
                </div>

                <!-- Colonne 4: Contact -->
                <div>
                    <h4 class="text-white font-bold mb-6">Contact</h4>
                    <ul class="space-y-4 text-sm">
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-emerald-500 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            Ouagadougou, Burkina Faso
                        </li>
                        <li class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            contact@uvbf.bf
                        </li>
                    </ul>
                </div>
            </div>
            <div class="mt-16 pt-8 border-t border-slate-800 text-center text-xs">
                &copy; {{ date('Y') }} Université Virtuelle du Burkina Faso (UVBF). Tous droits réservés.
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
