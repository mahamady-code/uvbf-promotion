@extends('layouts.public')
@section('title', 'Contact - UVBF')

@section('content')
<div class="bg-emerald-600 py-24 sm:py-32 relative overflow-hidden">
    <div class="absolute top-0 right-0 -mt-20 -mr-20 w-96 h-96 bg-white/10 rounded-full blur-3xl"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-white relative z-10">
        <h1 class="text-5xl font-black tracking-tighter sm:text-7xl mb-6">Restons Connectés</h1>
        <p class="text-xl text-emerald-50 max-w-2xl mx-auto font-medium opacity-90">Une question ? Un projet ? Le service administratif de l'UVBF est à votre entière disposition.</p>
    </div>
</div>

<div class="py-24 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-[3rem] shadow-2xl overflow-hidden mt-[-120px] grid grid-cols-1 lg:grid-cols-2 relative z-20">
            
            <!-- Coordonnées -->
            <div class="bg-slate-900 text-white p-12 md:p-20 flex flex-col justify-center relative overflow-hidden">
                <div class="absolute bottom-0 left-0 w-64 h-64 bg-emerald-500/10 rounded-full blur-3xl"></div>
                <h3 class="text-3xl font-black mb-12 tracking-tight relative z-10">Direction des Admissions</h3>
                
                <div class="space-y-10 relative z-10">
                    <div class="flex items-start gap-6">
                        <div class="bg-emerald-500 p-4 rounded-2xl shadow-lg shadow-emerald-500/20">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <div>
                            <p class="font-black text-xs uppercase tracking-widest text-emerald-500 mb-2">Localisation</p>
                            <p class="text-white text-lg font-medium leading-relaxed">Siège National de l'UVBF<br>Ouagadougou, Burkina Faso</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start gap-6">
                        <div class="bg-emerald-500 p-4 rounded-2xl shadow-lg shadow-emerald-500/20">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        </div>
                        <div>
                            <p class="font-black text-xs uppercase tracking-widest text-emerald-500 mb-2">Assistance</p>
                            <p class="text-white text-lg font-bold">+(226) 02 20 31 31</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start gap-6">
                        <div class="bg-emerald-500 p-4 rounded-2xl shadow-lg shadow-emerald-500/20">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        </div>
                        <div>
                            <p class="font-black text-xs uppercase tracking-widest text-emerald-500 mb-2">Courriel</p>
                            <p class="text-white text-lg font-bold">contact@uvbf.bf</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Message Rapide -->
            <div class="p-12 md:p-20 flex flex-col justify-center">
                <h3 class="text-3xl font-black text-slate-900 mb-8 tracking-tight">Message Rapide</h3>
                <form action="mailto:contact@uvbf.bf" method="post" enctype="text/plain" class="space-y-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2">Nom Complet</label>
                            <input type="text" name="nom" class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-transparent focus:bg-white focus:ring-2 focus:ring-emerald-500 transition-all font-medium text-slate-900" placeholder="Ex: Jean Traoré" required>
                        </div>
                        <div>
                            <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2">Sujet</label>
                            <select name="sujet" class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-transparent focus:bg-white focus:ring-2 focus:ring-emerald-500 transition-all font-medium text-slate-900 appearance-none">
                                <option>Information Générale</option>
                                <option>Problème Technique</option>
                                <option>Candidature</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2">Votre Message</label>
                        <textarea name="message" rows="5" class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-transparent focus:bg-white focus:ring-2 focus:ring-emerald-500 transition-all font-medium text-slate-900" placeholder="Comment pouvons-nous vous aider ?" required></textarea>
                    </div>
                    <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-black uppercase tracking-[0.2em] text-xs py-5 px-8 rounded-2xl transition-all shadow-xl shadow-emerald-100 group flex items-center justify-center gap-3">
                        Envoyer mon message
                        <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7-7 7"></path></svg>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
