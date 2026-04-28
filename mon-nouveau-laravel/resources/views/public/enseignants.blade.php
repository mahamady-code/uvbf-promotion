@extends('layouts.public')
@section('title', 'Corps Professoral - UVBF')

@section('content')
<div class="bg-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-20" data-aos="fade-up">
            <h1 class="text-5xl font-black text-slate-900 tracking-tighter mb-4 leading-none">Nos Experts</h1>
            <p class="text-lg text-slate-500 max-w-2xl mx-auto font-medium">Un encadrement de haut niveau par des spécialistes du monde entier.</p>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10">
            @forelse($enseignants as $p)
            <div class="bg-white rounded-[2.5rem] p-10 text-center shadow-sm border border-slate-100 hover:shadow-2xl transition-all duration-500 group" data-aos="fade-up">
                <div class="w-28 h-28 bg-gradient-to-tr from-[#008b38]/5 to-[#008b38]/10 rounded-full mx-auto mb-8 border-4 border-white shadow-xl flex items-center justify-center text-[#008b38] font-black text-4xl group-hover:scale-110 transition-transform">
                    {{ substr($p->prenom, 0, 1) }}{{ substr($p->nom, 0, 1) }}
                </div>
                <h3 class="text-2xl font-bold text-slate-900 mb-2 group-hover:text-[#008b38] transition-colors">{{ $p->prenom }} {{ $p->nom }}</h3>
                <p class="text-[#008b38] font-bold text-sm uppercase tracking-widest mb-6">{{ $p->specialite }}</p>
                <div class="h-px w-12 bg-slate-100 mx-auto mb-6"></div>
                @if($p->email)
                    <a href="mailto:{{ $p->email }}" class="inline-flex items-center gap-2 text-xs font-bold text-slate-400 hover:text-[#008b38] transition-colors uppercase tracking-widest">
                        Contacter
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    </a>
                @endif
            </div>
            @empty
                <div class="col-span-full text-center text-slate-400 italic py-24 border-4 border-dashed border-slate-50 rounded-[3rem]">
                    La liste des enseignants est en cours de mise à jour.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
