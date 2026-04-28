<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-2xl text-slate-900 tracking-tighter uppercase">Nouveau Profil Enseignant</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-2xl shadow-slate-200/50 sm:rounded-[2.5rem] border border-slate-100 overflow-hidden">
                <div class="p-10 text-gray-900">
                    <form action="{{ route('enseignants.store') }}" method="POST" class="space-y-8">
                        @csrf
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <!-- Prénom -->
                            <div>
                                <label class="block text-[11px] font-black uppercase tracking-widest text-slate-400 mb-3">Prénom</label>
                                <input type="text" name="prenom" required class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-transparent focus:border-[#006837] focus:bg-white focus:ring-0 transition-all font-medium text-slate-900" placeholder="Ex: Marc">
                            </div>
                            
                            <!-- Nom -->
                            <div>
                                <label class="block text-[11px] font-black uppercase tracking-widest text-slate-400 mb-3">Nom de famille</label>
                                <input type="text" name="nom" required class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-transparent focus:border-[#006837] focus:bg-white focus:ring-0 transition-all font-medium text-slate-900" placeholder="Ex: Ouedraogo">
                            </div>
                        </div>

                        <!-- Spécialité -->
                        <div>
                            <label class="block text-[11px] font-black uppercase tracking-widest text-slate-400 mb-3">Discipline d'enseignement</label>
                            <input type="text" name="specialite" required class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-transparent focus:border-[#006837] focus:bg-white focus:ring-0 transition-all font-medium text-slate-900" placeholder="Ex: Intelligence Artificielle, Réseaux, Droit...">
                        </div>

                        <!-- Email -->
                        <div>
                            <label class="block text-[11px] font-black uppercase tracking-widest text-slate-400 mb-3">Adresse Email Professionnelle</label>
                            <input type="email" name="email" class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-transparent focus:border-[#006837] focus:bg-white focus:ring-0 transition-all font-medium text-slate-900" placeholder="m.ouedraogo@uvbf.bf">
                        </div>

                        <div class="pt-6 flex justify-end items-center gap-6">
                            <a href="{{ route('enseignants.index') }}" class="text-sm font-bold text-slate-400 hover:text-slate-600 transition-colors">Annuler</a>
                            <button type="submit" style="background-color: #006837;" class="text-white px-10 py-4 rounded-2xl font-black uppercase tracking-widest text-xs hover:opacity-90 transition-all shadow-xl shadow-emerald-900/10 flex items-center gap-3 group">
                                Enregistrer le profil
                                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
