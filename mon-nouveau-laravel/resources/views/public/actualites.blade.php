@extends('layouts.public')
@section('title', 'Actualités - UVBF')

@section('content')
<div class="bg-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-20" data-aos="fade-up">
            <h1 class="text-5xl font-black text-slate-900 tracking-tighter mb-4 leading-none">Journal de l'UVBF</h1>
            <p class="text-lg text-slate-500 max-w-2xl mx-auto font-medium">Suivez les temps forts et les innovations de notre communauté universitaire.</p>
        </div>
        
        <div class="space-y-12 max-w-5xl mx-auto">
            @forelse($actualites as $actu)
            <div class="bg-white rounded-[2.5rem] p-10 shadow-sm border border-slate-100 flex flex-col md:flex-row gap-10 hover:shadow-2xl transition-all duration-500 group" data-aos="fade-up">
                <div class="md:w-1/4 flex flex-col justify-center border-l-4 border-transparent group-hover:border-[#008b38] pl-6 transition-all">
                    <div class="text-xs font-black text-[#008b38] uppercase tracking-[0.3em] mb-3">
                        {{ \Carbon\Carbon::parse($actu->date_publication ?? $actu->created_at)->translatedFormat('d M. Y') }}
                    </div>
                    <div class="w-16 h-1.5 bg-[#008b38]/10 rounded-full group-hover:w-24 group-hover:bg-[#008b38] transition-all duration-500"></div>
                </div>
                <div class="md:w-3/4">
                    <h3 class="text-3xl font-black text-slate-900 mb-6 group-hover:text-[#008b38] transition-colors leading-tight">{{ $actu->titre }}</h3>
                    <div class="prose prose-slate text-slate-600 max-w-none leading-relaxed text-lg italic">
                        {!! $actu->contenu !!}
                    </div>
                </div>
            </div>
            @empty
                <div class="text-center text-slate-400 italic py-24 bg-slate-50 rounded-[3rem] border-4 border-dashed border-white">
                    Le journal est actuellement vide. Revenez bientôt pour les dernières nouvelles !
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
