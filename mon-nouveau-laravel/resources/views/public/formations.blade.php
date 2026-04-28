@extends('layouts.public')
@section('title', 'Nos Formations - UVBF')

@section('content')
<div class="bg-slate-50 py-24 sm:py-32">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- En-tête de section -->
        <div class="mb-24" data-aos="fade-right">
            <h2 class="text-[#008b38] font-black text-xs uppercase tracking-[0.4em] mb-4">Programmes Académiques</h2>
            <h1 class="text-6xl sm:text-7xl font-black text-slate-900 tracking-tighter leading-none mb-8">
                Formations <br><span class="text-slate-400">d'Excellence.</span>
            </h1>
            <div class="w-24 h-2 bg-[#008b38] rounded-full"></div>
        </div>

        <!-- Grille de formations -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
            @forelse($formations as $f)
            <div class="group bg-white rounded-[3.5rem] p-12 border border-slate-100 shadow-sm hover:shadow-2xl transition-all duration-700 flex flex-col justify-between" data-aos="fade-up">
                <div>
                    <div class="flex items-center justify-between mb-12">
                        <div class="flex items-center gap-4">
                            <div class="w-3 h-3 bg-[#008b38] rounded-full animate-pulse"></div>
                            <span class="text-[11px] font-black text-slate-400 uppercase tracking-widest">Ouvert pour 2026</span>
                        </div>
                        <span class="text-[10px] font-black text-[#008b38] bg-[#008b38]/5 px-5 py-2 rounded-full border border-[#008b38]/10 uppercase tracking-widest">
                            {{ $f->duree ?? '3 Ans' }}
                        </span>
                    </div>
                    
                    <h3 class="text-4xl font-black text-slate-900 mb-8 leading-tight group-hover:text-[#008b38] transition-colors">
                        {{ $f->titre }}
                    </h3>
                    
                    <p class="text-xl text-slate-500 leading-relaxed font-medium mb-12">
                        {{ $f->description }}
                    </p>
                </div>

                <div class="flex items-center justify-between pt-10 border-t border-slate-50">
                    <span class="text-sm font-black text-slate-300 uppercase tracking-widest">Licence Professionnelle</span>
                    <a href="{{ route('preinscriptions.create') }}" class="flex items-center gap-4 text-slate-900 font-black uppercase text-xs tracking-widest hover:text-[#008b38] transition-all group/btn">
                        S'inscrire Maintenant
                        <div class="w-10 h-10 bg-slate-900 rounded-full flex items-center justify-center group-hover/btn:bg-[#008b38] transition-all">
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
