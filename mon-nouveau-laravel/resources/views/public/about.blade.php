@extends('layouts.public')

@section('title', 'À Propos - UVBF Promotion')

@section('content')
<div class="bg-white py-16 sm:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- En-tête -->
        <div class="text-center mb-20">
            <h1 class="text-4xl font-black text-slate-900 sm:text-6xl tracking-tight mb-6">
                L'Université du <span class="text-emerald-600">Futur</span>
            </h1>
            <p class="text-xl text-slate-600 max-w-3xl mx-auto leading-relaxed">
                L'Université Virtuelle du Burkina Faso (UVBF) redéfinit l'enseignement supérieur en utilisant la puissance du numérique pour briser les barrières géographiques et sociales.
            </p>
        </div>

        <!-- Vision & Mission avec fond stylisé -->
        <div class="relative py-20 px-8 rounded-[3rem] bg-gradient-to-br from-emerald-50 via-white to-sky-50 border border-emerald-100/50 mb-24 overflow-hidden">
            <div class="absolute -top-24 -left-24 w-96 h-96 bg-emerald-200/20 rounded-full blur-3xl"></div>
            
            <div class="relative z-10 grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div>
                    <img src="https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?q=80&w=1470&auto=format&fit=crop" class="rounded-3xl shadow-2xl border-8 border-white" alt="Collaboration numérique">
                </div>
                <div class="space-y-10">
                    <div class="bg-white/60 backdrop-blur-md p-8 rounded-3xl border border-white shadow-sm hover:shadow-md transition-shadow">
                        <div class="inline-flex items-center justify-center w-12 h-12 bg-emerald-600 text-white rounded-xl mb-6 shadow-lg shadow-emerald-200">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </div>
                        <h2 class="text-3xl font-black text-slate-900 mb-4">Notre Vision</h2>
                        <p class="text-slate-600 leading-relaxed text-lg italic">
                            "Devenir le pôle d'excellence de l'économie numérique en Afrique de l'Ouest, en formant des cadres capables de transformer les défis technologiques en opportunités de développement."
                        </p>
                    </div>

                    <div class="bg-white/60 backdrop-blur-md p-8 rounded-3xl border border-white shadow-sm hover:shadow-md transition-shadow">
                        <div class="inline-flex items-center justify-center w-12 h-12 bg-sky-600 text-white rounded-xl mb-6 shadow-lg shadow-sky-200">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </div>
                        <h2 class="text-3xl font-black text-slate-900 mb-4">Notre Mission</h2>
                        <p class="text-slate-600 leading-relaxed text-lg italic">
                            "Offrir des formations de haute qualité, accessibles partout et pour tous, en s'appuyant sur les technologies de l'information et de la communication les plus innovantes."
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Valeurs -->
        <div class="bg-emerald-900 rounded-[3rem] p-12 sm:p-20 text-white overflow-hidden relative">
            <div class="absolute top-0 right-0 -mt-20 -mr-20 w-64 h-64 bg-emerald-500/20 rounded-full blur-3xl"></div>
            <div class="relative z-10">
                <h2 class="text-3xl font-bold mb-12 text-center italic opacity-80">"L'innovation au service du savoir"</h2>
                <div class="grid grid-cols-3 gap-4 sm:gap-12">
                    <div class="text-center">
                        <div class="text-2xl sm:text-4xl font-black text-emerald-400 mb-2">100%</div>
                        <div class="text-[10px] sm:text-sm uppercase tracking-widest font-bold">Numérique</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl sm:text-4xl font-black text-emerald-400 mb-2">Flexible</div>
                        <div class="text-[10px] sm:text-sm uppercase tracking-widest font-bold">Apprentissage</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl sm:text-4xl font-black text-emerald-400 mb-2">Inclusif</div>
                        <div class="text-[10px] sm:text-sm uppercase tracking-widest font-bold">Accès pour tous</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
