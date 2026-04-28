@extends('layouts.public')

@section('title', 'Accueil - UVBF Promotion')

@section('content')
    <!-- Hero Section Prestige -->
    <div class="bg-white relative overflow-hidden pt-12 pb-24 lg:pt-20 lg:pb-32">
        <!-- Effets de lumière (Mesh Gradients) -->
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full opacity-30 pointer-events-none">
            <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-emerald-100 rounded-full blur-[120px] -mr-48 -mt-24"></div>
            <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-slate-100 rounded-full blur-[120px] -ml-48 -mb-24"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center max-w-4xl mx-auto mb-16" data-aos="fade-up">
                <div class="inline-flex items-center gap-3 px-6 py-2.5 rounded-full bg-slate-50 text-slate-900 text-[10px] font-black uppercase tracking-[0.3em] mb-12 border border-slate-200 shadow-sm">
                    <span class="w-2 h-2 rounded-full bg-[#006837] animate-pulse"></span>
                    Université Virtuelle du Burkina Faso
                </div>
                
                <h1 class="text-6xl md:text-9xl font-black tracking-tight text-slate-900 mb-10 leading-[0.85]">
                    L'Avenir est <br/>
                    <span class="text-[#006837] italic font-serif">Maintenant.</span>
                </h1>
                
                <p class="text-xl md:text-2xl text-slate-500 font-medium leading-relaxed max-w-3xl mx-auto mb-14">
                    Propulsez votre carrière avec une formation de classe mondiale, 100% numérique et adaptée aux défis de demain.
                </p>
                
                <div class="flex flex-col sm:flex-row gap-6 justify-center items-center">
                    <a href="{{ route('preinscriptions.create') }}" style="background-color: #006837;" class="group px-12 py-6 rounded-2xl text-white font-black text-xs uppercase tracking-widest hover:scale-105 transition-all duration-500 shadow-2xl shadow-emerald-900/30 flex items-center gap-6">
                        Candidature 2026
                        <svg class="w-5 h-5 group-hover:translate-x-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </a>
                    <a href="{{ route('public.formations') }}" class="px-12 py-6 rounded-2xl bg-white text-slate-900 font-black text-xs uppercase tracking-widest border border-slate-200 hover:border-[#006837] transition-all duration-500 shadow-xl shadow-slate-100/50">
                        Découvrir les programmes
                    </a>
                </div>
            </div>

            <!-- Image de présentation (Plus large et centrée) -->
            <div class="relative mt-20" data-aos="fade-up" data-aos-delay="300">
                <div class="relative mx-auto max-w-6xl rounded-[3.5rem] shadow-[0_60px_100px_-20px_rgba(0,0,0,0.15)] overflow-hidden border-[16px] border-white bg-slate-100">
                    <img class="w-full aspect-[21/9] object-cover brightness-95" src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?q=80&w=1470&auto=format&fit=crop" alt="Étudiants connectés">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                </div>
                
                <!-- Statistiques flottantes -->
                <div class="absolute -top-10 -left-10 bg-[#006837] p-8 rounded-[2.5rem] shadow-2xl text-white hidden lg:block transform -rotate-3 hover:rotate-0 transition-transform cursor-default">
                    <div class="text-[10px] font-black uppercase tracking-widest opacity-60 mb-2">Diplômés</div>
                    <div class="text-4xl font-black tracking-tighter leading-none">+12,500</div>
                </div>
                
                <div class="absolute -bottom-10 -right-10 bg-white p-8 rounded-[2.5rem] shadow-2xl border border-slate-100 hidden lg:block transform rotate-3 hover:rotate-0 transition-transform cursor-default">
                    <div class="text-[10px] font-black uppercase tracking-widest text-[#006837] mb-2">Connectivité</div>
                    <div class="text-4xl font-black text-slate-900 tracking-tighter leading-none">100%</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Section Chiffres Clés (Style Prestige) -->
    <div class="bg-white py-24 border-y border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-16 text-center">
                <div data-aos="fade-up" data-aos-delay="100">
                    <div class="text-6xl font-black text-slate-900 mb-3 tracking-tighter italic font-serif">5k+</div>
                    <div class="text-[10px] font-black text-slate-400 uppercase tracking-[0.3em]">Étudiants Actifs</div>
                </div>
                <div data-aos="fade-up" data-aos-delay="200">
                    <div class="text-6xl font-black text-slate-900 mb-3 tracking-tighter italic font-serif">60+</div>
                    <div class="text-[10px] font-black text-slate-400 uppercase tracking-[0.3em]">Experts & Docteurs</div>
                </div>
                <div data-aos="fade-up" data-aos-delay="300">
                    <div class="text-6xl font-black text-slate-900 mb-3 tracking-tighter italic font-serif">100%</div>
                    <div class="text-[10px] font-black text-slate-400 uppercase tracking-[0.3em]">Digital & Flexible</div>
                </div>
                <div data-aos="fade-up" data-aos-delay="400">
                    <div class="text-6xl font-black text-slate-900 mb-3 tracking-tighter italic font-serif">24/7</div>
                    <div class="text-[10px] font-black text-slate-400 uppercase tracking-[0.3em]">Accès Ressources</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Vidéo & Excellence (Style Épuré) -->
    <div class="bg-slate-50 py-32">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-24 items-center">
                <div data-aos="fade-right">
                    <div class="w-16 h-1 bg-[#006837] mb-8"></div>
                    <h2 class="text-5xl font-black text-slate-900 tracking-tight mb-10 leading-tight">Au cœur de <br/> l'excellence numérique</h2>
                    <p class="text-xl text-slate-500 mb-12 leading-relaxed font-medium">
                        L'UVBF forge les talents de demain. Découvrez comment nos programmes transforment la passion pour la technologie en carrières de classe mondiale.
                    </p>
                    <div class="space-y-6 mb-12">
                        <div class="flex items-center gap-5">
                            <div class="w-12 h-12 rounded-2xl bg-white text-[#006837] flex items-center justify-center shadow-sm">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <span class="font-bold text-slate-800">Diplômes certifiés et reconnus</span>
                        </div>
                        <div class="flex items-center gap-5">
                            <div class="w-12 h-12 rounded-2xl bg-white text-[#006837] flex items-center justify-center shadow-sm">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <span class="font-bold text-slate-800">Accompagnement personnalisé</span>
                        </div>
                    </div>
                    <a href="https://www.youtube.com/channel/UCKZY8DjkR6X9HC-Z7VOHErQ" target="_blank" class="inline-flex items-center gap-4 text-[#006837] font-black text-xs uppercase tracking-widest hover:gap-6 transition-all">
                        Découvrir la vie à l'UVBF
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </a>
                </div>
                <div class="relative" data-aos="fade-left">
                    <div class="relative pb-[56.25%] h-0 rounded-[3rem] shadow-[0_40px_80px_-15px_rgba(0,0,0,0.2)] overflow-hidden border-[12px] border-white">
                        <iframe class="absolute top-0 left-0 w-full h-full" src="https://www.youtube.com/embed/ij6vhQc_lu0?rel=0" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Galerie Inspiration -->
    <div class="bg-white py-32">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
                @php
                    $images = [
                        'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?q=80&w=1471&auto=format&fit=crop',
                        'https://images.unsplash.com/photo-1516321497487-e288fb19713f?q=80&w=1470&auto=format&fit=crop',
                        'https://images.unsplash.com/photo-1559136555-9303baea8ebd?q=80&w=1470&auto=format&fit=crop',
                        'https://images.unsplash.com/photo-1552664730-d307ca884978?q=80&w=1470&auto=format&fit=crop'
                    ];
                    $labels = ['Excellence', 'Innovation', 'Réussite', 'Communauté'];
                @endphp
                @foreach($images as $index => $img)
                    <div class="group relative rounded-[2.5rem] overflow-hidden h-96 shadow-xl hover:shadow-2xl transition-all duration-500" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                        <img class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-700 group-hover:scale-110" src="{{ $img }}" alt="Gallery image">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex items-end p-10">
                            <p class="text-white font-black text-xs uppercase tracking-[0.4em]">{{ $labels[$index] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
