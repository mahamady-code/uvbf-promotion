@extends('layouts.public')
@section('title', 'L\'Institution - UVBF')

@section('content')
<div class="bg-white">
    <!-- Hero Section Institutionnelle -->
    <div class="relative bg-slate-900 py-32 overflow-hidden">
        <div class="absolute inset-0 opacity-30">
            <img src="https://images.unsplash.com/photo-1541339907198-e08756dee8ac?q=80&w=1470&auto=format&fit=crop" class="w-full h-full object-cover" alt="Campus background">
        </div>
        <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/60 to-transparent"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
            <div class="inline-flex items-center gap-3 px-6 py-2 rounded-full bg-white/10 text-white text-[10px] font-black uppercase tracking-[0.3em] mb-12 border border-white/20 backdrop-blur-sm">
                Fondements & Valeurs
            </div>
            <h1 class="text-6xl md:text-8xl font-black text-white tracking-tighter mb-8 leading-none">
                L'Université du <span class="text-[#008b38]">Futur</span>
            </h1>
            <p class="text-xl md:text-2xl text-slate-300 max-w-4xl mx-auto leading-relaxed font-medium italic">
                L'UVBF redéfinit l'enseignement supérieur en utilisant la puissance du numérique pour briser les barrières géographiques et sociales.
            </p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-32">
        <!-- Vision & Mission (Grille Épurée) -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-32 items-center mb-32">
            <div data-aos="fade-right" class="relative">
                <div class="absolute -top-10 -left-10 w-40 h-40 bg-[#006837]/10 rounded-full blur-3xl"></div>
                <img src="https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?q=80&w=1470&auto=format&fit=crop" class="rounded-[3.5rem] shadow-2xl relative z-10 border-[12px] border-white" alt="UVBF Innovation">
            </div>
            
            <div class="space-y-16" data-aos="fade-left">
                <div>
                    <div class="flex items-center gap-6 mb-8">
                        <div class="w-16 h-1 bg-[#006837]"></div>
                        <span class="text-xs font-black uppercase tracking-[0.4em] text-slate-400">Notre Engagement</span>
                    </div>
                    <h2 class="text-4xl md:text-5xl font-black text-slate-900 mb-8 tracking-tight">Transformer les défis en opportunités.</h2>
                    <div class="space-y-12">
                        <div class="group">
                            <h3 class="text-xl font-black text-slate-900 mb-4 flex items-center gap-4">
                                <span class="w-8 h-8 rounded-lg bg-emerald-50 text-[#006837] flex items-center justify-center text-sm">01</span>
                                Notre Vision
                            </h3>
                            <p class="text-slate-500 leading-relaxed font-medium text-lg">
                                Devenir le pôle d'excellence de l'économie numérique en Afrique de l'Ouest, en formant des cadres capables de transformer les défis technologiques.
                            </p>
                        </div>
                        <div class="group">
                            <h3 class="text-xl font-black text-slate-900 mb-4 flex items-center gap-4">
                                <span class="w-8 h-8 rounded-lg bg-slate-100 text-slate-900 flex items-center justify-center text-sm">02</span>
                                Notre Mission
                            </h3>
                            <p class="text-slate-500 leading-relaxed font-medium text-lg">
                                Offrir des formations de haute qualité, accessibles partout et pour tous, en s'appuyant sur les technologies les plus innovantes.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section Chiffres (Impact) -->
        <div class="bg-slate-50 rounded-[4rem] p-16 md:p-32 border border-slate-100 relative overflow-hidden">
            <div class="absolute top-0 right-0 -mt-24 -mr-24 w-96 h-96 bg-[#006837]/5 rounded-full blur-3xl"></div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-24 text-center relative z-10">
                <div data-aos="fade-up">
                    <div class="text-7xl font-black text-slate-900 mb-4 tracking-tighter">100%</div>
                    <p class="text-[10px] font-black uppercase tracking-[0.3em] text-[#006837]">Enseignement Numérique</p>
                </div>
                <div data-aos="fade-up" data-aos-delay="100">
                    <div class="text-7xl font-black text-slate-900 mb-4 tracking-tighter italic font-serif">Inclusif</div>
                    <p class="text-[10px] font-black uppercase tracking-[0.3em] text-[#006837]">Accès pour tous</p>
                </div>
                <div data-aos="fade-up" data-aos-delay="200">
                    <div class="text-7xl font-black text-slate-900 mb-4 tracking-tighter">Flexible</div>
                    <p class="text-[10px] font-black uppercase tracking-[0.3em] text-[#006837]">Apprentissage à votre rythme</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
