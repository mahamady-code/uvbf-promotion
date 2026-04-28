@extends('layouts.public')
@section('title', 'Journal & Actualités - UVBF')

@section('content')
<div class="bg-white">
    <!-- En-tête de section Prestige -->
    <div class="relative bg-slate-50 py-24 overflow-hidden border-b border-slate-100">
        <div class="absolute top-0 left-0 w-[500px] h-[500px] bg-[#006837]/5 rounded-full blur-[120px] -ml-48 -mt-24"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
            <div class="inline-flex items-center gap-3 px-6 py-2 rounded-full bg-white text-slate-900 text-[10px] font-black uppercase tracking-[0.3em] mb-8 border border-slate-200/60 shadow-sm">
                Communication Officielle
            </div>
            <h1 class="text-5xl md:text-7xl font-black text-slate-900 tracking-tighter mb-6 leading-none">
                Le <span class="text-[#006837]">Journal.</span>
            </h1>
            <p class="text-xl text-slate-500 max-w-2xl mx-auto font-medium italic">
                Suivez les temps forts, les innovations et les succès de notre communauté universitaire.
            </p>
        </div>
    </div>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
        <div class="space-y-24">
            @forelse($actualites as $actu)
            <div class="group relative" data-aos="fade-up">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-12 items-start">
                    <!-- Date & Badge -->
                    <div class="md:col-span-3 flex flex-col pt-2">
                        <span class="text-xs font-black text-[#006837] uppercase tracking-[0.4em] mb-4">
                            {{ \Carbon\Carbon::parse($actu->date_publication ?? $actu->created_at)->translatedFormat('d M. Y') }}
                        </span>
                        <div class="h-1 w-12 bg-[#006837] group-hover:w-20 transition-all duration-500"></div>
                    </div>
                    
                    <!-- Contenu -->
                    <div class="md:col-span-9">
                        <h3 class="text-3xl md:text-5xl font-black text-slate-900 mb-8 tracking-tight leading-tight group-hover:text-[#006837] transition-colors">
                            {{ $actu->titre }}
                        </h3>
                        <div class="prose prose-slate prose-lg text-slate-500 max-w-none leading-relaxed font-medium mb-10 italic">
                            {!! $actu->contenu !!}
                        </div>
                        <div class="flex items-center gap-6">
                            <span class="text-[10px] font-black text-slate-300 uppercase tracking-widest">UVBF News</span>
                        </div>
                    </div>
                </div>
                <!-- Séparateur -->
                <div class="mt-24 h-px w-full bg-slate-100"></div>
            </div>
            @empty
            <div class="py-32 text-center bg-slate-50 rounded-[4rem] border-2 border-dashed border-slate-200">
                <div class="w-24 h-24 bg-white rounded-full flex items-center justify-center mx-auto mb-8 shadow-sm">
                    <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                </div>
                <p class="text-2xl font-bold text-slate-400 italic">Le journal est actuellement vide.</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
