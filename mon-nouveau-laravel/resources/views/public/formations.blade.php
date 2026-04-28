@extends('layouts.public')
@section('title', 'Programmes & Cursus - UVBF')

@section('content')
<div class="bg-white">
    <!-- En-tête de section Prestige -->
    <div class="relative bg-slate-50 py-24 overflow-hidden border-b border-slate-100">
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-[#006837]/5 rounded-full blur-[120px] -mr-48 -mt-24"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="mb-12" data-aos="fade-right">
                <div class="inline-flex items-center gap-3 px-5 py-2 rounded-2xl bg-white text-[#006837] text-[10px] font-black uppercase tracking-[0.3em] mb-10 shadow-sm border border-slate-200/60">
                    Savoir & Innovation
                </div>
                <h1 class="text-5xl sm:text-7xl font-black text-slate-900 tracking-tighter leading-none mb-8">
                    Formations <br><span class="text-[#006837] italic font-serif">d'Excellence.</span>
                </h1>
                <p class="text-xl text-slate-500 max-w-3xl leading-relaxed font-medium">
                    Découvrez nos programmes rigoureux conçus pour former les experts du numérique de demain.
                </p>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
        <!-- Grille de formations -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            @forelse($formations as $f)
            <div class="group bg-white rounded-[3.5rem] p-12 border border-slate-100 shadow-sm hover:shadow-[0_40px_80px_-15px_rgba(0,0,0,0.1)] transition-all duration-700 flex flex-col justify-between relative overflow-hidden" data-aos="fade-up">
                <div class="absolute top-0 right-0 w-32 h-32 bg-[#006837]/5 rounded-full blur-2xl -mt-10 -mr-10 group-hover:bg-[#006837]/10 transition-colors"></div>
                
                <div class="relative z-10">
                    <div class="flex items-center justify-between mb-12">
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] flex items-center gap-2">
                            <span class="w-2 h-2 bg-[#006837] rounded-full"></span>
                            Licence Professionnelle
                        </span>
                        <span class="text-[10px] font-black text-[#006837] bg-emerald-50 px-5 py-2 rounded-xl border border-emerald-100 uppercase tracking-widest">
                            {{ $f->duree ?? '3 Ans' }}
                        </span>
                    </div>
                    
                    <h3 class="text-3xl md:text-4xl font-black text-slate-900 mb-6 tracking-tight group-hover:text-[#006837] transition-colors leading-tight">
                        {{ $f->titre }}
                    </h3>
                    
                    <p class="text-lg text-slate-500 leading-relaxed font-medium mb-12 italic">
                        {{ $f->description }}
                    </p>
                </div>

                <div class="flex items-center justify-between pt-10 border-t border-slate-50 relative z-10">
                    <div class="flex flex-col">
                        <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Mode</span>
                        <span class="text-sm font-bold text-slate-900">100% Digital</span>
                    </div>
                    <a href="{{ route('preinscriptions.create') }}" style="background-color: #006837;" class="flex items-center gap-6 text-white font-black uppercase text-xs tracking-widest hover:scale-105 transition-all group px-8 py-4 rounded-[2rem] shadow-xl shadow-emerald-900/20">
                        Postuler
                        <svg class="w-5 h-5 group-hover:translate-x-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7-7 7"></path></svg>
                    </a>
                </div>
            </div>
            @empty
            <div class="col-span-full py-32 text-center bg-slate-50 rounded-[4rem] border-2 border-dashed border-slate-200">
                <div class="w-24 h-24 bg-white rounded-full flex items-center justify-center mx-auto mb-8 shadow-sm">
                    <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                </div>
                <p class="text-2xl font-bold text-slate-400 italic">Nos programmes sont en cours d'actualisation.</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
