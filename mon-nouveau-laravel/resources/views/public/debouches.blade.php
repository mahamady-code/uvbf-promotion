@extends('layouts.public')
@section('title', 'Débouchés Professionnels - UVBF')

@section('content')
<div class="bg-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-20" data-aos="fade-up">
            <h1 class="text-5xl font-black text-slate-900 tracking-tighter mb-4 leading-none">Votre Carrière</h1>
            <p class="text-lg text-slate-500 max-w-2xl mx-auto font-medium">Nos diplômés s'insèrent immédiatement dans le marché mondial du numérique.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-10 max-w-5xl mx-auto">
            @forelse($debouches as $deb)
            <div class="bg-gradient-to-br from-white to-slate-50 rounded-[2.5rem] p-12 shadow-sm border border-slate-100 hover:shadow-2xl transition-all duration-500 group" data-aos="fade-up">
                <div class="flex items-center gap-6 mb-8">
                    <div class="w-14 h-14 bg-[#008b38]/10 text-[#008b38] rounded-2xl flex items-center justify-center group-hover:bg-[#008b38] group-hover:text-white transition-colors">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    </div>
                    <h3 class="text-2xl font-black text-slate-900 group-hover:text-[#008b38] transition-colors leading-tight">{{ $deb->titre }}</h3>
                </div>
                <p class="text-slate-600 leading-relaxed text-lg italic">{{ $deb->description }}</p>
            </div>
            @empty
                <div class="col-span-2 text-center text-slate-400 italic py-24 border-4 border-dashed border-slate-50 rounded-[3rem]">
                    Les perspectives de carrière seront détaillées très prochainement.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
