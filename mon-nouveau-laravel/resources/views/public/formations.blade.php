@extends('layouts.public')
@section('title', 'Nos Formations - UVBF')

@section('content')
<div class="bg-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-20" data-aos="fade-up">
            <h1 class="text-5xl font-black text-slate-900 tracking-tighter mb-4 leading-none">Nos Formations</h1>
            <p class="text-lg text-slate-500 max-w-2xl mx-auto font-medium">Programmes d'excellence pour les futurs bâtisseurs de l'économie numérique.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($formations as $f)
            <div class="bg-white rounded-[2.5rem] p-10 shadow-sm border border-slate-100 hover:shadow-2xl hover:-translate-y-2 transition-all duration-500 flex flex-col h-full group" data-aos="fade-up">
                <div class="flex items-start justify-between mb-8">
                    <div class="w-14 h-14 bg-[#008b38]/10 text-[#008b38] rounded-2xl flex items-center justify-center transition-colors group-hover:bg-[#008b38] group-hover:text-white">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    </div>
                    <div class="flex flex-col items-end gap-2">
                        @if($f->duree) <span class="text-[10px] font-black text-[#008b38] bg-[#008b38]/10 px-3 py-1 rounded-full uppercase tracking-widest">{{ $f->duree }}</span> @endif
                        <span class="text-[10px] font-black text-slate-400 border border-slate-100 px-3 py-1 rounded-full uppercase tracking-widest">Licence SIA</span>
                    </div>
                </div>
                <h3 class="text-2xl font-bold text-slate-900 mb-4 leading-tight group-hover:text-[#008b38] transition-colors">{{ $f->titre }}</h3>
                <p class="text-slate-500 leading-relaxed mb-10 flex-grow text-[15px] italic">
                    {{ $f->description }}
                </p>
                <div class="pt-8 border-t border-slate-50 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 bg-[#008b38] rounded-full animate-pulse"></span>
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Session 2026 ouverte</span>
                    </div>
                    <a href="{{ route('preinscriptions.create') }}" class="text-[#008b38] font-bold text-sm hover:underline">S'inscrire</a>
                </div>
            </div>
            @empty
                <div class="col-span-full text-center text-slate-400 italic py-24 border-4 border-dashed border-slate-50 rounded-[3rem]">
                    Les filières académiques seront bientôt disponibles.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
