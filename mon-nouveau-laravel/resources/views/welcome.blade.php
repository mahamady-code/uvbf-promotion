@extends('layouts.public')

@section('title', 'Accueil - UVBF Promotion')

@section('content')
    <!-- Hero Section -->
    <div class="bg-slate-50 relative overflow-hidden pt-12 pb-24 lg:pt-20 lg:pb-32">
        <!-- Décorations de fond -->
        <div class="absolute top-0 right-0 -mt-24 -mr-24 w-[600px] h-[600px] bg-[#006837]/5 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 left-0 -mb-24 -ml-24 w-96 h-96 bg-emerald-500/5 rounded-full blur-3xl"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="lg:grid lg:grid-cols-12 lg:gap-16 items-center">
                <div class="sm:text-center md:max-w-3xl md:mx-auto lg:col-span-7 lg:text-left" data-aos="fade-right">
                    <div class="inline-flex items-center gap-2 px-5 py-2 rounded-2xl bg-white text-[#006837] text-[11px] font-black uppercase tracking-[0.2em] mb-10 shadow-sm border border-slate-200/60">
                        <span class="relative flex h-2 w-2">
                          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[#006837] opacity-75"></span>
                          <span class="relative inline-flex rounded-full h-2 w-2 bg-[#006837]"></span>
                        </span>
                        Inscriptions 2026 Ouvertes
                    </div>
                    
                    <h1 class="text-6xl md:text-8xl font-black tracking-tighter text-slate-900 mb-8 leading-[0.9]">
                        L'Excellence <br/>
                        <span class="text-[#006837]">Numérique.</span>
                    </h1>
                    
                    <p class="mt-8 text-xl text-slate-500 font-medium leading-relaxed max-w-2xl mb-12">
                        Rejoignez l'élite technologique de l'UVBF. Une formation universitaire flexible, innovante et reconnue pour bâtir votre carrière internationale.
                    </p>
                    
                    <div class="flex flex-col sm:flex-row gap-6 sm:justify-center lg:justify-start items-center">
                        <a href="{{ route('preinscriptions.create') }}" style="background-color: #006837;" class="group w-full sm:w-auto px-10 py-5 rounded-[2rem] text-white font-black text-xs uppercase tracking-widest hover:scale-105 transition-all duration-500 shadow-2xl shadow-emerald-900/30 flex justify-center items-center gap-4">
                            Postuler maintenant
                            <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center group-hover:rotate-45 transition-transform">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7-7 7"></path></svg>
                            </div>
                        </a>
                        <a href="{{ route('public.formations') }}" class="group w-full sm:w-auto px-10 py-5 rounded-[2rem] bg-white text-slate-900 font-black text-xs uppercase tracking-widest border border-slate-200 hover:border-[#006837] hover:text-[#006837] transition-all duration-500 flex justify-center items-center gap-2 shadow-xl shadow-slate-200/50">
                            Voir le cursus
                        </a>
                    </div>
                </div>
                
                <div class="mt-16 lg:mt-0 lg:col-span-5 relative" data-aos="zoom-in" data-aos-delay="200">
                    <div class="relative mx-auto w-full rounded-[4rem] shadow-[0_50px_100px_-20px_rgba(0,0,0,0.25)] overflow-hidden border-[12px] border-white bg-white">
                        <img class="w-full aspect-[4/5] object-cover" src="https://images.unsplash.com/photo-1531482615713-2afd69097998?q=80&w=1470&auto=format&fit=crop" alt="Innovation UVBF">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#006837]/20 to-transparent"></div>
                    </div>
                    <!-- Élément flottant -->
                    <div class="absolute -bottom-8 -left-8 bg-white p-6 rounded-3xl shadow-2xl border border-slate-100 hidden md:block animate-bounce" style="animation-duration: 3s;">
                        <div class="text-[10px] font-black uppercase tracking-widest text-[#006837] mb-1">Taux d'insertion</div>
                        <div class="text-3xl font-black text-slate-900 leading-none">92%</div>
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
