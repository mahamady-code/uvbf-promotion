@extends('layouts.public')
@section('title', 'Nos Formations - UVBF')

@section('content')
<div class="bg-slate-50 py-24 sm:py-32">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- En-tête de section -->
        <div class="mb-16" data-aos="fade-right">
            <h2 class="text-[#008b38] font-black text-[10px] uppercase tracking-[0.4em] mb-4">Programmes Académiques</h2>
            <h1 class="text-4xl sm:text-5xl font-black text-slate-900 tracking-tighter leading-tight mb-6">
                Formations <br><span class="text-slate-400">d'Excellence.</span>
            </h1>
            <div class="w-16 h-1.5 bg-[#008b38] rounded-full"></div>
        </div>

        <!-- Grille de formations -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($formations as $f)
            <div class="group bg-white rounded-[2.5rem] p-10 border border-slate-100 shadow-sm hover:shadow-xl transition-all duration-700 flex flex-col justify-between" data-aos="fade-up">
                <div>
                    <div class="flex items-center justify-between mb-8">
                        <div class="flex items-center gap-3">
                            <div class="w-2.5 h-2.5 bg-[#008b38] rounded-full animate-pulse"></div>
                            <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Session 2026</span>
                        </div>
                        <span class="text-[9px] font-black text-[#008b38] bg-[#008b38]/5 px-4 py-1.5 rounded-full border border-[#008b38]/10 uppercase tracking-widest">
                            {{ $f->duree ?? '3 Ans' }}
                        </span>
                    </div>
                    
                    <h3 class="text-2xl font-black text-slate-900 mb-4 leading-tight group-hover:text-[#008b38] transition-colors">
                        {{ $f->titre }}
                    </h3>
                    
                    <p class="text-[15px] text-slate-500 leading-relaxed font-medium mb-8">
                        {{ $f->description }}
                    </p>
                </div>

                <div class="flex items-center justify-between pt-10 border-t border-slate-50">
                    <span class="text-sm font-black text-slate-300 uppercase tracking-widest">Licence Professionnelle</span>
                    <a href="{{ route('preinscriptions.create') }}" style="background-color: #008b38;" class="flex items-center gap-4 text-white font-black uppercase text-xs tracking-widest hover:opacity-90 transition-all group/btn px-6 py-3 rounded-2xl shadow-lg shadow-emerald-900/10">
                        S'inscrire Maintenant
                        <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center transition-all">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7-7 7"></path></svg>
                        </div>
                    </a>
                </div>
            </div>
            @empty
            <div class="col-span-full py-32 text-center bg-white rounded-[4rem] border-2 border-dashed border-slate-100">
                <p class="text-2xl font-bold text-slate-300">Aucune formation disponible pour le moment.</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
    </div>
</div>
@endsection
