@extends('layouts.public')
@section('title', 'Nos Formations - UVBF')

@section('content')
<div class="max-w-7xl mx-auto py-20 px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-16" data-aos="fade-up">
        <h1 class="text-4xl font-black text-slate-900 sm:text-6xl tracking-tight mb-4">Nos Formations d'Excellence</h1>
        <p class="text-xl text-slate-600 max-w-3xl mx-auto leading-relaxed">Découvrez nos programmes académiques conçus pour former les futurs bâtisseurs du numérique.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
        @forelse($formations as $f)
        <div class="bg-white rounded-3xl p-10 shadow-sm border border-slate-100 hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 flex flex-col h-full" data-aos="fade-up">
            <div class="w-14 h-14 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center mb-8">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
            </div>
            <h3 class="text-2xl font-black text-slate-900 mb-4">{{ $f->titre }}</h3>
            <div class="flex flex-wrap gap-3 mb-6">
                @if($f->duree) <span class="px-3 py-1 bg-emerald-50 text-emerald-700 rounded-full text-xs font-bold uppercase tracking-wider">{{ $f->duree }}</span> @endif
                @if($f->niveau_requis) <span class="px-3 py-1 bg-slate-100 text-slate-600 rounded-full text-xs font-bold uppercase tracking-wider">{{ $f->niveau_requis }}</span> @endif
            </div>
            <p class="text-slate-600 leading-relaxed mb-8 flex-grow">{{ $f->description }}</p>
            <a href="{{ route('preinscriptions.create') }}" class="w-full text-center py-4 bg-slate-900 text-white rounded-2xl font-bold hover:bg-emerald-600 transition-colors duration-300">
                S'inscrire à cette filière
            </a>
        </div>
        @empty
            <div class="col-span-1 md:col-span-3 text-center text-slate-400 italic py-20 border-2 border-dashed border-slate-100 rounded-3xl">
                Les formations seront bientôt annoncées.
            </div>
        @endforelse
    </div>
</div>
@endsection
