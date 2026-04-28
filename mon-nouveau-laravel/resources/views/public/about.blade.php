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

        <!-- Vision & Mission -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center mb-24">
            <div>
                <img src="https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?q=80&w=1470&auto=format&fit=crop" class="rounded-3xl shadow-2xl" alt="Collaboration numérique">
            </div>
            <div class="space-y-8">
                <div>
                    <h2 class="text-3xl font-bold text-slate-900 mb-4">Notre Vision</h2>
                    <p class="text-slate-600 leading-relaxed">
                        Devenir le pôle d'excellence de l'économie numérique en Afrique de l'Ouest, en formant des cadres capables de transformer les défis technologiques en opportunités de développement.
                    </p>
                </div>
                <div>
                    <h2 class="text-3xl font-bold text-slate-900 mb-4">Notre Mission</h2>
                    <p class="text-slate-600 leading-relaxed">
                        Offrir des formations de haute qualité, accessibles partout et pour tous, en s'appuyant sur les technologies de l'information et de la communication les plus innovantes.
                    </p>
                </div>
            </div>
        </div>

        <!-- Valeurs -->
        <div class="bg-emerald-900 rounded-[3rem] p-12 sm:p-20 text-white overflow-hidden relative">
            <div class="absolute top-0 right-0 -mt-20 -mr-20 w-64 h-64 bg-emerald-500/20 rounded-full blur-3xl"></div>
            <div class="relative z-10">
                <h2 class="text-3xl font-bold mb-12 text-center italic opacity-80">"L'innovation au service du savoir"</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                    <div class="text-center">
                        <div class="text-4xl font-black text-emerald-400 mb-2">100%</div>
                        <div class="text-sm uppercase tracking-widest font-bold">Numérique</div>
                    </div>
                    <div class="text-center">
                        <div class="text-4xl font-black text-emerald-400 mb-2">Flexible</div>
                        <div class="text-sm uppercase tracking-widest font-bold">Apprentissage</div>
                    </div>
                    <div class="text-center">
                        <div class="text-4xl font-black text-emerald-400 mb-2">Inclusif</div>
                        <div class="text-sm uppercase tracking-widest font-bold">Accès pour tous</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
