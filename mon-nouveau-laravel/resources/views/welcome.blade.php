@extends('layouts.public')

@section('title', 'Accueil - UVBF Promotion')

@section('content')
    <div class="relative overflow-hidden pt-16 pb-20 lg:pt-24 lg:pb-28">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="lg:grid lg:grid-cols-12 lg:gap-8 items-center">
                <div class="sm:text-center md:max-w-2xl md:mx-auto lg:col-span-6 lg:text-left" data-aos="fade-right">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold mb-8 border border-emerald-100 shadow-sm">
                        <span class="relative flex h-3 w-3">
                          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                          <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500"></span>
                        </span>
                        CAMPAGNE D'INSCRIPTION 2026 • OUVERTE
                    </div>
                    
                    <h1 class="text-6xl md:text-7xl font-black tracking-tighter text-slate-900 mb-6 leading-[0.95]">
                        Devenez l'Architecte du <br/>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-600 via-teal-500 to-sky-600">Futur Numérique</span>
                    </h1>
                    
                    <p class="mt-6 text-lg text-slate-600 sm:text-xl lg:text-lg xl:text-xl mb-10 leading-relaxed max-w-xl">
                        Maîtrisez les technologies de pointe à l'UVBF. Notre Licence en Sciences Informatiques vous propulse au cœur de l'innovation mondiale : IA, Cyber-sécurité et Développement de haut niveau.
                    </p>
                    
                    <div class="flex flex-col sm:flex-row gap-8 sm:justify-center lg:justify-start items-center">
                        <a href="{{ route('preinscriptions.create') }}" class="group w-full sm:w-auto px-10 py-5 rounded-2xl bg-emerald-600 text-white font-bold hover:bg-emerald-500 transition-all duration-300 shadow-[0_20px_50px_rgba(16,185,129,0.3)] flex justify-center items-center gap-3">
                            Postuler maintenant
                            <svg class="w-6 h-6 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </a>
                        <a href="{{ route('public.formations') }}" class="group w-full sm:w-auto px-10 py-5 rounded-2xl bg-white text-slate-900 font-bold border-2 border-slate-200 hover:border-slate-900 transition-all duration-300 flex justify-center items-center gap-2">
                            Explorer le cursus
                        </a>
                        <a href="{{ route('public.contact') }}" class="text-slate-500 hover:text-emerald-600 font-bold text-sm transition-colors flex items-center gap-2">
                            Nous contacter
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                        </a>
                    </div>
                </div>
                
                <div class="mt-12 relative sm:max-w-lg sm:mx-auto lg:mt-0 lg:max-w-none lg:mx-0 lg:col-span-6 lg:flex lg:items-center" data-aos="zoom-in" data-aos-delay="200">
                    <div class="relative mx-auto w-full rounded-2xl shadow-2xl lg:max-w-md overflow-hidden">
                        <!-- Image récupérée depuis Unsplash pour symboliser le code et l'informatique -->
                        <img class="w-full h-full object-cover" src="https://images.unsplash.com/photo-1555066931-4365d14bab8c?q=80&w=1470&auto=format&fit=crop" alt="Programmation métier">
                        <div class="absolute inset-0 bg-gradient-to-tr from-blue-600/20 to-transparent mix-blend-multiply"></div>
                    </div>
                </div>
            </div>
        </div>

    <!-- Section Chiffres Clés -->
    <div class="bg-white py-12 border-y border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <div data-aos="fade-up" data-aos-delay="100">
                    <div class="text-4xl font-black text-slate-900 mb-1">5000+</div>
                    <div class="text-sm font-bold text-emerald-600 uppercase tracking-widest">Étudiants</div>
                </div>
                <div data-aos="fade-up" data-aos-delay="200">
                    <div class="text-4xl font-black text-slate-900 mb-1">50+</div>
                    <div class="text-sm font-bold text-emerald-600 uppercase tracking-widest">Experts</div>
                </div>
                <div data-aos="fade-up" data-aos-delay="300">
                    <div class="text-4xl font-black text-slate-900 mb-1">100%</div>
                    <div class="text-sm font-bold text-emerald-600 uppercase tracking-widest">En Ligne</div>
                </div>
                <div data-aos="fade-up" data-aos-delay="400">
                    <div class="text-4xl font-black text-slate-900 mb-1">24/7</div>
                    <div class="text-sm font-bold text-emerald-600 uppercase tracking-widest">Support</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Section Vidéo Promotionnelle -->
    <div class="bg-slate-50 py-16 sm:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight sm:text-4xl">Découvrez l'Informatique en Action</h2>
                <p class="mt-4 max-w-2xl mx-auto text-xl text-slate-500">Une vidéo inspirante sur le pouvoir du numérique et l'avenir de l'informatique au Burkina Faso.</p>
                <a href="https://www.youtube.com/channel/UCKZY8DjkR6X9HC-Z7VOHErQ" target="_blank" class="inline-flex items-center mt-4 px-6 py-2 bg-uv-green-600 text-white rounded-full font-semibold hover:bg-uv-green-700 transition">
                    Voir plus de vidéos sur notre chaîne YouTube
                    <svg class="ml-2 w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z"/></svg>
                </a>
            </div>
            
            <div class="max-w-4xl mx-auto" data-aos="fade-up" data-aos-delay="100">
                <div class="relative pb-[56.25%] h-0 overflow-hidden rounded-2xl shadow-2xl">
                    <iframe 
                        class="absolute top-0 left-0 w-full h-full" 
                        src="https://www.youtube.com/embed/ij6vhQc_lu0?rel=0" 
                        title="Vidéo promotionnelle UVBF" 
                        frameborder="0" 
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                        allowfullscreen>
                    </iframe>
                </div>
                <div class="mt-8 text-center">
                    <p class="text-slate-600 max-w-2xl mx-auto">
                        Découvrez la présentation officielle de l'Université Virtuelle du Burkina Faso et ses programmes en informatique.
                    </p>
                    <a href="https://www.youtube.com/watch?v=ij6vhQc_lu0" target="_blank" class="inline-flex items-center mt-4 px-6 py-3 bg-uv-green-600 text-white rounded-full font-semibold hover:bg-uv-green-700 transition">
                        Voir sur YouTube
                        <svg class="ml-2 w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Image 1 -->
                <div class="group relative overflow-hidden rounded-2xl shadow-lg hover:shadow-xl transition" data-aos="fade-up" data-aos-delay="100">
                    <img class="w-full h-64 object-cover group-hover:scale-105 transition-transform duration-300" src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?q=80&w=1471&auto=format&fit=crop" alt="Étudiants en cours">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                    <div class="absolute bottom-4 left-4 text-white">
                        <h3 class="text-lg font-semibold">Cours Interactifs</h3>
                        <p class="text-sm opacity-90">Apprentissage en ligne</p>
                    </div>
                </div>

                <!-- Image 2 -->
                <div class="group relative overflow-hidden rounded-2xl shadow-lg hover:shadow-xl transition" data-aos="fade-up" data-aos-delay="200">
                    <img class="w-full h-64 object-cover group-hover:scale-105 transition-transform duration-300" src="https://images.unsplash.com/photo-1516321497487-e288fb19713f?q=80&w=1470&auto=format&fit=crop" alt="Bibliothèque numérique">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                    <div class="absolute bottom-4 left-4 text-white">
                        <h3 class="text-lg font-semibold">Ressources Digitales</h3>
                        <p class="text-sm opacity-90">Bibliothèque 24/7</p>
                    </div>
                </div>

                <!-- Image 3 -->
                <div class="group relative overflow-hidden rounded-2xl shadow-lg hover:shadow-xl transition" data-aos="fade-up" data-aos-delay="300">
                    <img class="w-full h-64 object-cover group-hover:scale-105 transition-transform duration-300" src="https://images.unsplash.com/photo-1559136555-9303baea8ebd?q=80&w=1470&auto=format&fit=crop" alt="Projets étudiants">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                    <div class="absolute bottom-4 left-4 text-white">
                        <h3 class="text-lg font-semibold">Projets Innovants</h3>
                        <p class="text-sm opacity-90">Développement logiciel</p>
                    </div>
                </div>

                <!-- Image 4 -->
                <div class="group relative overflow-hidden rounded-2xl shadow-lg hover:shadow-xl transition" data-aos="fade-up" data-aos-delay="400">
                    <img class="w-full h-64 object-cover group-hover:scale-105 transition-transform duration-300" src="https://images.unsplash.com/photo-1552664730-d307ca884978?q=80&w=1470&auto=format&fit=crop" alt="Communauté étudiante">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                    <div class="absolute bottom-4 left-4 text-white">
                        <h3 class="text-lg font-semibold">Communauté Active</h3>
                        <p class="text-sm opacity-90">Échanges & Partage</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Nouvelle section d'informations sur les Sciences Informatiques -->
    <div class="bg-white py-16 sm:py-24 hidden md:block">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight sm:text-4xl">Au cœur de l'innovation numérique</h2>
                <p class="mt-4 max-w-2xl mx-auto text-xl text-slate-500">Un programme d'excellence conçu pour former les experts technologiques du Burkina Faso et de la sous-région.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Carte 1 -->
                <div class="bg-slate-50 rounded-2xl p-8 border border-slate-100 hover:shadow-lg transition">
                    <div class="w-14 h-14 bg-uv-green-100 rounded-xl flex items-center justify-center text-uv-green-600 mb-6">
                        <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Génie Logiciel & Web</h3>
                    <p class="text-slate-600">Maîtrisez les langages modernes (Python, Java, PHP/Laravel, JavaScript) pour concevoir des applications web et mobiles performantes.</p>
                </div>

                <!-- Carte 2 -->
                <div class="bg-slate-50 rounded-2xl p-8 border border-slate-100 hover:shadow-lg transition">
                    <div class="w-14 h-14 bg-uv-yellow-100 rounded-xl flex items-center justify-center text-uv-yellow-600 mb-6">
                        <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Systèmes & Bases de données</h3>
                    <p class="text-slate-600">Apprenez à structurer, sécuriser et exploiter de grandes quantités de données avec SQL, NoSQL et l'administration réseau.</p>
                </div>

                <!-- Carte 3 -->
                <div class="bg-slate-50 rounded-2xl p-8 border border-slate-100 hover:shadow-lg transition">
                    <div class="w-14 h-14 bg-uv-red-100 rounded-xl flex items-center justify-center text-uv-red-600 mb-6">
                        <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Intelligence Artificielle</h3>
                    <p class="text-slate-600">Plongez dans les algorithmes du futur : Machine Learning, traitement de données, et automatisation des processus métier complexes.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Section Témoignages -->
    <div class="bg-slate-50 py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16" data-aos="fade-up">
                <h2 class="text-3xl font-black text-slate-900 sm:text-4xl">Ils ont choisi l'UVBF</h2>
                <p class="mt-4 text-xl text-slate-500">Découvrez les retours d'expérience de nos étudiants en Licence Informatique.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Témoignage 1 -->
                <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100 hover:shadow-xl transition-all duration-300" data-aos="fade-up" data-aos-delay="100">
                    <div class="flex items-center gap-4 mb-6">
                        <img class="w-14 h-14 rounded-full object-cover" src="https://images.unsplash.com/photo-1531123897727-8f129e1688ce?q=80&w=1374&auto=format&fit=crop" alt="Étudiante UVBF">
                        <div>
                            <div class="font-bold text-slate-900">Aminata T.</div>
                            <div class="text-sm text-emerald-600">Licence 2 SIA</div>
                        </div>
                    </div>
                    <p class="text-slate-600 italic leading-relaxed">
                        "Grâce à l'UVBF, j'ai pu continuer mes études tout en restant dans ma province. Les cours en ligne sont très bien structurés."
                    </p>
                </div>

                <!-- Témoignage 2 -->
                <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100 hover:shadow-xl transition-all duration-300" data-aos="fade-up" data-aos-delay="200">
                    <div class="flex items-center gap-4 mb-6">
                        <img class="w-14 h-14 rounded-full object-cover" src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?q=80&w=1374&auto=format&fit=crop" alt="Étudiant UVBF">
                        <div>
                            <div class="font-bold text-slate-900">Moussa B.</div>
                            <div class="text-sm text-emerald-600">Licence 3 Génie Logiciel</div>
                        </div>
                    </div>
                    <p class="text-slate-600 italic leading-relaxed">
                        "L'encadrement des professeurs est exceptionnel. On n'est jamais seul face à ses difficultés malgré la distance."
                    </p>
                </div>

                <!-- Témoignage 3 -->
                <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100 hover:shadow-xl transition-all duration-300" data-aos="fade-up" data-aos-delay="300">
                    <div class="flex items-center gap-4 mb-6">
                        <img class="w-14 h-14 rounded-full object-cover" src="https://images.unsplash.com/photo-1521572267360-ee0c2909d518?q=80&w=1374&auto=format&fit=crop" alt="Étudiant UVBF">
                        <div>
                            <div class="font-bold text-slate-900">Sébastien K.</div>
                            <div class="text-sm text-emerald-600">Diplômé - Développeur Fullstack</div>
                        </div>
                    </div>
                    <p class="text-slate-600 italic leading-relaxed">
                        "J'ai trouvé un emploi en tant que développeur avant même la fin de ma licence. Le programme est très axé sur le marché du travail."
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection
