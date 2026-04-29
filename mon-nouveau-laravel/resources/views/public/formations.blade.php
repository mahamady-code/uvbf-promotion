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
                <h1 class="text-4xl sm:text-6xl md:text-7xl font-black text-slate-900 tracking-tighter leading-none mb-6 md:mb-8">
                    Formations <br><span class="text-[#006837] italic font-serif">d'Excellence.</span>
                </h1>
                <p class="text-xl text-slate-500 max-w-3xl leading-relaxed font-medium">
                    Découvrez nos programmes rigoureux conçus pour former les experts du numérique de demain.
                </p>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
        <!-- Barre de recherche interactive -->
        <div class="max-w-2xl mx-auto mb-20 relative group" data-aos="fade-up">
            <input type="text" id="formation-search" placeholder="Rechercher une filière..." class="w-full px-6 py-4 md:px-10 md:py-6 rounded-3xl md:rounded-[2rem] border-slate-100 bg-slate-50 focus:bg-white focus:border-[#006837] focus:ring-4 focus:ring-emerald-500/5 transition-all font-bold text-slate-900 shadow-sm placeholder:text-slate-400 placeholder:font-medium italic text-sm md:text-base">
            <div class="absolute inset-y-0 right-6 flex items-center pointer-events-none text-slate-300 group-focus-within:text-[#006837] transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
        </div>

        <!-- Grille de formations -->
        <div id="formations-grid" class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            @forelse($formations as $f)
            <div class="group bg-white rounded-3xl md:rounded-[3.5rem] p-6 sm:p-8 md:p-12 border border-slate-100 shadow-sm hover:shadow-[0_40px_80px_-15px_rgba(0,0,0,0.1)] transition-all duration-700 flex flex-col justify-between relative overflow-hidden" data-aos="fade-up">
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
                    
                    <h3 class="text-2xl sm:text-3xl md:text-4xl font-black text-slate-900 mb-4 md:mb-6 tracking-tight group-hover:text-[#006837] transition-colors leading-tight">
                        {{ $f->titre }}
                    </h3>
                    
                    <p class="text-base md:text-lg text-slate-500 leading-relaxed font-medium mb-8 md:mb-12 italic">
                        {{ $f->description }}
                    </p>
                </div>

                <div class="flex items-center justify-between pt-10 border-t border-slate-50 relative z-10">
                    <div class="flex flex-col">
                        <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Mode</span>
                        <span class="text-sm font-bold text-slate-900">100% Digital</span>
                    </div>
                    <a href="{{ route('preinscriptions.create') }}" class="text-[10px] font-black text-[#006837] uppercase tracking-widest hover:underline decoration-2 underline-offset-8">
                        S'inscrire &rsaquo;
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

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('formation-search');
        const formationsGrid = document.getElementById('formations-grid');
        const cards = formationsGrid.querySelectorAll('.group');

        searchInput.addEventListener('input', function(e) {
            const term = e.target.value.toLowerCase();
            
            cards.forEach(card => {
                const title = card.querySelector('h3').textContent.toLowerCase();
                const description = card.querySelector('p').textContent.toLowerCase();
                
                if (title.includes(term) || description.includes(term)) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });
</script>
@endsection
