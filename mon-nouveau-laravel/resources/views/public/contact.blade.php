@extends('layouts.public')
@section('title', 'Contact - UVBF')

@section('content')
<div class="bg-white relative overflow-hidden pt-24 pb-32">
    <!-- Effets de lumière -->
    <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-[#006837]/5 rounded-full blur-[120px] -mr-48 -mt-24"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <div class="inline-flex items-center gap-3 px-6 py-2 rounded-full bg-slate-50 text-slate-900 text-[10px] font-black uppercase tracking-[0.3em] mb-12 border border-slate-200 shadow-sm">
            Contact & Assistance
        </div>
        <h1 class="text-6xl md:text-8xl font-black text-slate-900 tracking-tighter mb-8 leading-none">
            Restons <span class="text-[#006837] italic font-serif">Connectés.</span>
        </h1>
        <p class="text-xl md:text-2xl text-slate-500 max-w-3xl mx-auto leading-relaxed font-medium italic">
            Notre équipe est à votre écoute pour vous accompagner dans votre parcours académique.
        </p>
    </div>
</div>

<div class="py-24 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-[3.5rem] shadow-2xl shadow-slate-200/50 overflow-hidden mt-[-140px] grid grid-cols-1 lg:grid-cols-2 relative z-20 border border-slate-100">
            
            <!-- Coordonnées (Côté Sombre) -->
            <div class="bg-slate-900 text-white p-12 md:p-20 flex flex-col justify-center relative overflow-hidden">
                <div class="absolute bottom-0 left-0 w-64 h-64 bg-[#006837]/20 rounded-full blur-3xl"></div>
                <h3 class="text-3xl font-black mb-16 tracking-tight relative z-10 leading-tight">Coordonnées de l'Université</h3>
                
                <div class="space-y-12 relative z-10">
                    <!-- Localisation -->
                    <div class="flex items-start gap-8 group">
                        <div class="w-14 h-14 bg-white/5 border border-white/10 rounded-2xl flex items-center justify-center transition-all group-hover:bg-[#006837] group-hover:border-[#006837] group-hover:rotate-6">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <div>
                            <p class="text-[10px] font-black uppercase tracking-widest text-slate-500 mb-3">Siège National</p>
                            <p class="text-xl font-bold leading-relaxed">Ouagadougou, Burkina Faso<br><span class="text-slate-400 font-medium">Siège Social de l'UVBF</span></p>
                        </div>
                    </div>
                    
                    <!-- Téléphone -->
                    <div class="flex items-start gap-8 group">
                        <div class="w-14 h-14 bg-white/5 border border-white/10 rounded-2xl flex items-center justify-center transition-all group-hover:bg-[#006837] group-hover:border-[#006837] group-hover:rotate-6">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        </div>
                        <div>
                            <p class="text-[10px] font-black uppercase tracking-widest text-slate-500 mb-3">Support & Admissions</p>
                            <p class="text-xl font-black text-yellow-400 leading-none tracking-tight">+(226) 02 20 31 31</p>
                        </div>
                    </div>
                    
                    <!-- Email -->
                    <div class="flex items-start gap-8 group">
                        <div class="w-14 h-14 bg-white/5 border border-white/10 rounded-2xl flex items-center justify-center transition-all group-hover:bg-[#006837] group-hover:border-[#006837] group-hover:rotate-6">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        </div>
                        <div>
                            <p class="text-[10px] font-black uppercase tracking-widest text-slate-500 mb-3">Questions Générales</p>
                            <p class="text-xl font-bold hover:text-[#006837] transition-colors">contact@uvbf.bf</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Formulaire (Côté Clair) -->
            <div class="p-12 md:p-20 flex flex-col justify-center">
                <h3 class="text-3xl font-black text-slate-900 mb-12 tracking-tight">Nous écrire</h3>
                <form action="mailto:contact@uvbf.bf" method="post" enctype="text/plain" class="space-y-8">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">
                        <div>
                            <label class="block text-[11px] font-black uppercase tracking-widest text-slate-400 mb-3">Nom complet</label>
                            <input type="text" name="nom" class="w-full px-6 py-4 rounded-2xl bg-slate-50 border border-transparent focus:border-[#006837] focus:bg-white focus:ring-0 transition-all font-medium text-slate-900" placeholder="Jean Traoré" required>
                        </div>
                        <div>
                            <label class="block text-[11px] font-black uppercase tracking-widest text-slate-400 mb-3">Objet</label>
                            <div class="relative">
                                <select name="sujet" class="w-full px-6 py-4 rounded-2xl bg-slate-50 border border-transparent focus:border-[#006837] focus:bg-white focus:ring-0 transition-all font-medium text-slate-900 appearance-none">
                                    <option>Inscriptions & Admissions</option>
                                    <option>Problème Technique</option>
                                    <option>Autre demande</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none text-slate-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div>
                        <label class="block text-[11px] font-black uppercase tracking-widest text-slate-400 mb-3">Votre message</label>
                        <textarea name="message" rows="4" class="w-full px-6 py-4 rounded-2xl bg-slate-50 border border-transparent focus:border-[#006837] focus:bg-white focus:ring-0 transition-all font-medium text-slate-900 resize-none" placeholder="Comment pouvons-nous vous aider ?" required></textarea>
                    </div>
                    <button type="submit" style="background-color: #006837;" class="w-full text-white font-black uppercase tracking-[0.2em] text-xs py-5 px-8 rounded-2xl transition-all shadow-xl shadow-emerald-900/10 hover:opacity-90 group flex items-center justify-center gap-4">
                        Envoyer ma demande
                        <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center group-hover:translate-x-2 transition-transform">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7-7 7"></path></svg>
                        </div>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
