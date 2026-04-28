@extends('layouts.public')
@section('title', 'Corps Professoral - UVBF')

@section('content')
<div class="bg-white">
    <!-- En-tête de section Prestige -->
    <div class="relative bg-slate-900 py-24 overflow-hidden border-b border-[#006837]/20">
        <div class="absolute inset-0 opacity-20">
            <img src="https://images.unsplash.com/photo-1524178232363-1fb280714553?q=80&w=1470&auto=format&fit=crop" class="w-full h-full object-cover" alt="Library">
        </div>
        <div class="absolute inset-0 bg-gradient-to-t from-slate-900 to-transparent"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
            <div class="inline-flex items-center gap-3 px-6 py-2 rounded-full bg-white/10 text-white text-[10px] font-black uppercase tracking-[0.3em] mb-8 border border-white/20 backdrop-blur-sm">
                Excellence Académique
            </div>
            <h1 class="text-5xl md:text-7xl font-black text-white tracking-tighter mb-6 leading-none">
                La <span class="text-[#006837]">Faculté.</span>
            </h1>
            <p class="text-xl text-slate-400 max-w-2xl mx-auto font-medium italic">
                Un encadrement de haut niveau par des experts et chercheurs de renommée internationale.
            </p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-12">
            @forelse($enseignants as $p)
            <div class="group bg-white rounded-[3rem] p-12 text-center shadow-sm border border-slate-100 hover:shadow-[0_40px_80px_-15px_rgba(0,0,0,0.1)] transition-all duration-700 relative overflow-hidden" data-aos="fade-up">
                <div class="absolute top-0 left-0 w-full h-2 bg-[#006837] opacity-0 group-hover:opacity-100 transition-opacity"></div>
                
                <div class="w-32 h-32 bg-slate-50 rounded-[2.5rem] mx-auto mb-10 border border-slate-100 shadow-inner flex items-center justify-center text-[#006837] font-black text-4xl group-hover:bg-[#006837] group-hover:text-white transition-all duration-500 transform group-hover:rotate-6">
                    {{ substr($p->prenom, 0, 1) }}{{ substr($p->nom, 0, 1) }}
                </div>
                
                <h3 class="text-2xl font-black text-slate-900 mb-2 tracking-tight group-hover:text-[#006837] transition-colors leading-none">
                    {{ $p->prenom }} {{ $p->nom }}
                </h3>
                
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-8 italic">
                    {{ $p->specialite }}
                </p>
                
                <div class="pt-8 border-t border-slate-50">
                    @if($p->email)
                        <a href="mailto:{{ $p->email }}" class="inline-flex items-center gap-3 text-[10px] font-black text-slate-400 hover:text-[#006837] transition-colors uppercase tracking-[0.2em]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            Contacter
                        </a>
                    @endif
                </div>
            </div>
            @empty
            <div class="col-span-full py-32 text-center bg-slate-50 rounded-[4rem] border-2 border-dashed border-slate-200">
                <div class="w-24 h-24 bg-white rounded-full flex items-center justify-center mx-auto mb-8 shadow-sm text-slate-200">
                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
                <p class="text-2xl font-bold text-slate-400 italic">La liste de la faculté est en cours de mise à jour.</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
