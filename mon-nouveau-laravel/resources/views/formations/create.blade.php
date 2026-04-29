<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('formations.index') }}" class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-slate-400 hover:text-[#006837] hover:shadow-lg transition-all border border-slate-100">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path></svg>
            </a>
            <div>
                <h2 class="font-black text-2xl text-slate-900 tracking-tighter uppercase">Nouveau Programme</h2>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mt-1">Conception académique</p>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-2xl shadow-slate-200/50 sm:rounded-[3rem] border border-slate-100 p-10 md:p-16 relative">
                <div class="absolute top-0 right-0 w-64 h-64 bg-[#006837]/5 rounded-full blur-3xl -mt-20 -mr-20"></div>
                
                <form action="{{ route('formations.store') }}" method="POST" class="relative z-10 space-y-10">
                    @csrf
                    
                    <!-- Section Titre -->
                    <div class="space-y-6">
                        <div class="flex items-center gap-4">
                            <span class="text-[10px] font-black uppercase tracking-[0.4em] text-slate-300">01. Identification</span>
                            <div class="h-px flex-1 bg-slate-50"></div>
                        </div>
                        <div>
                            <label class="block text-[11px] font-black uppercase tracking-widest text-slate-400 mb-4">Titre de la formation</label>
                            <input type="text" name="titre" required class="w-full px-8 py-5 rounded-2xl bg-slate-50 border-transparent focus:border-[#006837] focus:bg-white focus:ring-0 transition-all font-bold text-slate-900 shadow-inner" placeholder="ex: Licence en Génie Logiciel">
                        </div>
                    </div>
                    
                    <!-- Section Détails -->
                    <div class="space-y-6">
                        <div class="flex items-center gap-4">
                            <span class="text-[10px] font-black uppercase tracking-[0.4em] text-slate-300">02. Paramètres Cursus</span>
                            <div class="h-px flex-1 bg-slate-50"></div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                            <div>
                                <label class="block text-[11px] font-black uppercase tracking-widest text-slate-400 mb-4">Durée du cycle</label>
                                <input type="text" name="duree" class="w-full px-8 py-5 rounded-2xl bg-slate-50 border-transparent focus:border-[#006837] focus:bg-white focus:ring-0 transition-all font-bold text-slate-900 shadow-inner" placeholder="ex: 3 ans / 6 semestres">
                            </div>
                            <div>
                                <label class="block text-[11px] font-black uppercase tracking-widest text-slate-400 mb-4">Niveau requis</label>
                                <input type="text" name="niveau_requis" class="w-full px-8 py-5 rounded-2xl bg-slate-50 border-transparent focus:border-[#006837] focus:bg-white focus:ring-0 transition-all font-bold text-slate-900 shadow-inner" placeholder="ex: Baccalauréat Série C, D, E">
                            </div>
                        </div>
                    </div>

                    <!-- Section Description -->
                    <div class="space-y-6">
                        <div class="flex items-center gap-4">
                            <span class="text-[10px] font-black uppercase tracking-[0.4em] text-slate-300">03. Contenu Pédagogique</span>
                            <div class="h-px flex-1 bg-slate-50"></div>
                        </div>
                        <div>
                            <label class="block text-[11px] font-black uppercase tracking-widest text-slate-400 mb-4">Description détaillée</label>
                            <textarea name="description" rows="6" required class="w-full px-8 py-6 rounded-[2rem] bg-slate-50 border-transparent focus:border-[#006837] focus:bg-white focus:ring-0 transition-all font-medium text-slate-900 shadow-inner resize-none" placeholder="Décrivez les objectifs et les débouchés de cette formation..."></textarea>
                        </div>
                    </div>

                    <div class="flex justify-end gap-6 pt-10">
                        <a href="{{ route('formations.index') }}" class="px-8 py-5 text-[10px] font-black uppercase tracking-widest text-slate-400 hover:text-slate-600 transition-colors">Annuler</a>
                        <button type="submit" style="background-color: #006837;" class="px-10 py-5 rounded-2xl text-white font-black uppercase tracking-widest text-[10px] hover:scale-105 transition-all shadow-xl shadow-emerald-900/20 group flex items-center gap-4">
                            Enregistrer le programme
                            <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7-7 7"></path></svg>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
