@extends('layouts.public')
@section('title', 'Nos Formations - UVBF')

@section('content')
<div class="max-w-7xl mx-auto py-16 px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-12" data-aos="fade-up">
        <h1 class="text-3xl font-black text-slate-900 sm:text-5xl tracking-tight mb-3">Nos Formations</h1>
        <p class="text-lg text-slate-500 max-w-2xl mx-auto leading-relaxed">Programmes d'excellence pour les bâtisseurs du numérique.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($formations as $f)
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col h-full" data-aos="fade-up">
            <div class="flex items-start justify-between mb-6">
                <div class="w-10 h-10 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                </div>
                <div class="flex flex-col items-end gap-1">
                    @if($f->duree) <span class="text-[10px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-md tracking-wider uppercase">{{ $f->duree }}</span> @endif
                    @if($f->niveau_requis) <span class="text-[10px] font-bold text-slate-400 border border-slate-100 px-2 py-0.5 rounded-md tracking-wider uppercase">BAC +{{ $f->niveau_requis }}</span> @endif
                </div>
            </div>
            <h3 class="text-xl font-bold text-slate-900 mb-3 leading-tight">{{ $f->titre }}</h3>
            <p class="text-sm text-slate-500 leading-relaxed mb-6 flex-grow line-clamp-3 italic">
                {{ $f->description }}
            </p>
            <div class="mb-4 flex items-center gap-2">
                <span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></span>
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-tight">Session 2026-2027 ouverte</span>
            </div>
            <a href="{{ route('preinscriptions.create') }}" class="group w-full py-3 bg-slate-50 text-slate-900 rounded-xl font-bold text-xs uppercase tracking-widest hover:bg-emerald-600 hover:text-white transition-all duration-300 flex justify-center items-center gap-2">
                S'inscrire
                <svg class="w-4 h-4 opacity-0 group-hover:opacity-100 group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7-7 7"></path></svg>
            </a>
        </div>
        @empty
            <div class="col-span-full text-center text-slate-400 italic py-16 border-2 border-dashed border-slate-100 rounded-2xl">
                Les formations seront bientôt annoncées.
            </div>
        @endforelse
    </div>
</div>
@endsection
