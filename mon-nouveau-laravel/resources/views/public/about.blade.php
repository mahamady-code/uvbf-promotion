@extends('layouts.public')
@section('title', 'À Propos - UVBF Promotion')

@section('content')
<div class="bg-white py-20 sm:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- En-tête -->
        <div class="text-center mb-24">
            <h1 class="text-5xl font-black text-slate-900 sm:text-7xl tracking-tighter mb-8 leading-none">
                L'Université du <span class="text-emerald-600">Futur</span>
            </h1>
            <p class="text-xl text-slate-500 max-w-3xl mx-auto leading-relaxed font-medium">
                L'Université Virtuelle du Burkina Faso (UVBF) redéfinit l'enseignement supérieur en utilisant la puissance du numérique pour briser les barrières géographiques et sociales.
            </p>
        </div>

        <!-- Vision & Mission -->
        <div class="relative py-24 px-12 rounded-[4rem] bg-gradient-to-br from-emerald-50/50 via-white to-slate-50 border border-slate-100 mb-24 overflow-hidden">
            <div class="absolute -top-24 -left-24 w-96 h-96 bg-emerald-200/20 rounded-full blur-3xl"></div>
            
            <div class="relative z-10 grid grid-cols-1 lg:grid-cols-2 gap-20 items-center">
                <div data-aos="fade-right">
                    <img src="https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?q=80&w=1470&auto=format&fit=crop" class="rounded-[3rem] shadow-2xl border-8 border-white" alt="Collaboration">
                </div>
                <div class="space-y-12" data-aos="fade-left">
                    <div class="bg-white p-10 rounded-[2.5rem] border border-slate-100 shadow-sm hover:shadow-xl transition-all duration-500">
                        <div class="w-14 h-14 bg-emerald-600 text-white rounded-2xl flex items-center justify-center mb-8 shadow-lg shadow-emerald-200">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </div>
                        <h2 class="text-3xl font-black text-slate-900 mb-4">Notre Vision</h2>
                        <p class="text-slate-600 leading-relaxed text-lg italic font-medium">
                            "Devenir le pôle d'excellence de l'économie numérique en Afrique de l'Ouest, en formant des cadres capables de transformer les défis technologiques en opportunités de développement."
                        </p>
                    </div>

                    <div class="bg-white p-10 rounded-[2.5rem] border border-slate-100 shadow-sm hover:shadow-xl transition-all duration-500">
                        <div class="w-14 h-14 bg-emerald-900 text-white rounded-2xl flex items-center justify-center mb-8 shadow-lg shadow-slate-200">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </div>
                        <h2 class="text-3xl font-black text-slate-900 mb-4">Notre Mission</h2>
                        <p class="text-slate-600 leading-relaxed text-lg italic font-medium">
                            "Offrir des formations de haute qualité, accessibles partout et pour tous, en s'appuyant sur les technologies de l'information les plus innovantes."
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Valeurs -->
        <div class="bg-slate-900 rounded-[4rem] p-16 sm:p-24 text-white relative overflow-hidden">
            <div class="absolute top-0 right-0 -mt-20 -mr-20 w-96 h-96 bg-emerald-500/10 rounded-full blur-3xl"></div>
            <div class="relative z-10 text-center">
                <h2 class="text-2xl font-bold mb-16 italic opacity-50 uppercase tracking-[0.3em]">L'innovation au service du savoir</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-16">
                    <div>
                        <div class="text-6xl font-black text-emerald-500 mb-4 tracking-tighter">100%</div>
                        <div class="text-xs uppercase tracking-widest font-black opacity-60">Numérique</div>
                    </div>
                    <div>
                        <div class="text-6xl font-black text-emerald-500 mb-4 tracking-tighter">Flexible</div>
                        <div class="text-xs uppercase tracking-widest font-black opacity-60">Apprentissage</div>
                    </div>
                    <div>
                        <div class="text-6xl font-black text-emerald-500 mb-4 tracking-tighter">Inclusif</div>
                        <div class="text-xs uppercase tracking-widest font-black opacity-60">Accès pour tous</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
