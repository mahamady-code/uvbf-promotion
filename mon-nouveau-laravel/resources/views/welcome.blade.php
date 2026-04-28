@extends('layouts.public')

@section('title', 'Accueil - UVBF Promotion')

@section('content')
    <!-- Hero Section -->
    <div class="relative overflow-hidden pt-16 pb-20 lg:pt-24 lg:pb-28">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="lg:grid lg:grid-cols-12 lg:gap-16 items-center">
                <div class="sm:text-center md:max-w-2xl md:mx-auto lg:col-span-6 lg:text-left" data-aos="fade-right">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[#008b38]/10 text-[#008b38] text-xs font-bold mb-8 border border-[#008b38]/20 shadow-sm">
                        <span class="relative flex h-3 w-3">
                          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[#008b38] opacity-75"></span>
                          <span class="relative inline-flex rounded-full h-3 w-3 bg-[#008b38]"></span>
                        </span>
                        CAMPAGNE D'INSCRIPTION 2026 • OUVERTE
                    </div>
                    
                    <h1 class="text-6xl md:text-7xl font-black tracking-tighter text-slate-900 mb-6 leading-[0.95]">
                        Devenez l'Architecte du <br/>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#008b38] via-[#00a844] to-[#008b38]">Futur Numérique</span>
                    </h1>
                    
                    <p class="mt-6 text-lg text-slate-600 sm:text-xl lg:text-lg xl:text-xl mb-10 leading-relaxed max-w-xl">
                        Maîtrisez les technologies de pointe à l'UVBF. Notre Licence en Sciences Informatiques vous propulse au cœur de l'innovation : IA, Cyber-sécurité et Développement de haut niveau.
                    </p>
                    
                    <div class="flex flex-col sm:flex-row gap-5 sm:justify-center lg:justify-start items-center">
                        <a href="{{ route('preinscriptions.create') }}" style="background-color: #006837;" class="group w-full sm:w-auto px-8 py-4 rounded-2xl text-white font-bold hover:opacity-90 transition-all duration-300 shadow-xl shadow-emerald-900/20 flex justify-center items-center gap-4">
                            <span class="text-sm uppercase tracking-wider">Postuler maintenant</span>
                            <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center group-hover:rotate-12 transition-transform">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            </div>
                        </a>
                        <a href="{{ route('public.formations') }}" class="group w-full sm:w-auto px-8 py-4 rounded-2xl bg-white text-slate-900 font-bold border-2 border-slate-100 hover:border-[#006837] hover:text-[#006837] transition-all duration-300 flex justify-center items-center gap-2 shadow-sm hover:shadow-md">
                            <span class="text-sm uppercase tracking-wider">Voir le cursus</span>
                        </a>
                    </div>
                </div>
                
                <div class="mt-12 relative sm:max-w-lg sm:mx-auto lg:mt-0 lg:max-w-none lg:mx-0 lg:col-span-6 lg:flex lg:items-center" data-aos="zoom-in">
                    <div class="relative mx-auto w-full rounded-[3rem] shadow-2xl overflow-hidden border-8 border-white">
                        <img class="w-full h-full object-cover" src="https://images.unsplash.com/photo-1555066931-4365d14bab8c?q=80&w=1470&auto=format&fit=crop" alt="Programmation métier">
                        <div class="absolute inset-0 bg-gradient-to-tr from-[#008b38]/10 to-transparent"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Section Chiffres Clés -->
    <div class="bg-white py-20 border-y border-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-12 text-center">
                <div data-aos="fade-up" data-aos-delay="100">
                    <div class="text-5xl font-black text-slate-900 mb-2 tracking-tighter">5000+</div>
                    <div class="text-[10px] font-bold text-[#008b38] uppercase tracking-[0.2em]">Étudiants</div>
                </div>
                <div data-aos="fade-up" data-aos-delay="200">
                    <div class="text-5xl font-black text-slate-900 mb-2 tracking-tighter">50+</div>
                    <div class="text-[10px] font-bold text-[#008b38] uppercase tracking-[0.2em]">Experts</div>
                </div>
                <div data-aos="fade-up" data-aos-delay="300">
                    <div class="text-5xl font-black text-slate-900 mb-2 tracking-tighter">100%</div>
                    <div class="text-[10px] font-bold text-[#008b38] uppercase tracking-[0.2em]">En Ligne</div>
                </div>
                <div data-aos="fade-up" data-aos-delay="400">
                    <div class="text-5xl font-black text-slate-900 mb-2 tracking-tighter">24/7</div>
                    <div class="text-[10px] font-bold text-[#008b38] uppercase tracking-[0.2em]">Support</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Vidéo & Innovation -->
    <div class="bg-slate-50 py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-20 items-center">
                <div data-aos="fade-right">
                    <h2 class="text-4xl font-black text-slate-900 tracking-tight mb-6">Au cœur de l'excellence numérique</h2>
                    <p class="text-lg text-slate-600 mb-8 leading-relaxed">
                        L'UVBF ne se contente pas d'enseigner ; elle forge les talents. Découvrez comment nos programmes transforment la passion pour la technologie en carrières de classe mondiale.
                    </p>
                    <div class="space-y-4 mb-10">
                        <div class="flex items-center gap-4">
                            <div class="w-6 h-6 rounded-full bg-[#008b38]/10 text-[#008b38] flex items-center justify-center">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"></path></svg>
                            </div>
                            <span class="font-bold text-slate-800 text-sm">Apprentissage flexible et immersif</span>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="w-6 h-6 rounded-full bg-[#008b38]/10 text-[#008b38] flex items-center justify-center">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"></path></svg>
                            </div>
                            <span class="font-bold text-slate-800 text-sm">Diplômes reconnus internationalement</span>
                        </div>
                    </div>
                    <a href="https://www.youtube.com/channel/UCKZY8DjkR6X9HC-Z7VOHErQ" target="_blank" class="inline-flex items-center gap-3 text-[#008b38] font-bold hover:gap-4 transition-all">
                        Découvrir notre chaîne YouTube
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </a>
                </div>
                <div class="relative" data-aos="fade-left">
                    <div class="relative pb-[56.25%] h-0 rounded-[2rem] shadow-2xl overflow-hidden border-8 border-white">
                        <iframe class="absolute top-0 left-0 w-full h-full" src="https://www.youtube.com/embed/ij6vhQc_lu0?rel=0" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Section Grille d'images -->
    <div class="bg-white py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="group relative rounded-3xl overflow-hidden h-72 shadow-xl" data-aos="fade-up">
                    <img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?q=80&w=1471&auto=format&fit=crop" alt="Campus">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent flex items-end p-6">
                        <p class="text-white font-bold">Campus Digital</p>
                    </div>
                </div>
                <div class="group relative rounded-3xl overflow-hidden h-72 shadow-xl" data-aos="fade-up" data-aos-delay="100">
                    <img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" src="https://images.unsplash.com/photo-1516321497487-e288fb19713f?q=80&w=1470&auto=format&fit=crop" alt="Ressources">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent flex items-end p-6">
                        <p class="text-white font-bold">Ressources 24/7</p>
                    </div>
                </div>
                <div class="group relative rounded-3xl overflow-hidden h-72 shadow-xl" data-aos="fade-up" data-aos-delay="200">
                    <img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" src="https://images.unsplash.com/photo-1559136555-9303baea8ebd?q=80&w=1470&auto=format&fit=crop" alt="Innovation">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent flex items-end p-6">
                        <p class="text-white font-bold">Innovation</p>
                    </div>
                </div>
                <div class="group relative rounded-3xl overflow-hidden h-72 shadow-xl" data-aos="fade-up" data-aos-delay="300">
                    <img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" src="https://images.unsplash.com/photo-1552664730-d307ca884978?q=80&w=1470&auto=format&fit=crop" alt="Communauté">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent flex items-end p-6">
                        <p class="text-white font-bold">Communauté</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
