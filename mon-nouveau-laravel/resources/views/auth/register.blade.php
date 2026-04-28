<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-2xl text-slate-900 tracking-tighter uppercase">Gestion des Accès Administratifs</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-2xl shadow-slate-200/50 sm:rounded-[2.5rem] border border-slate-100 overflow-hidden">
                <div class="p-10 text-gray-900">
                    <div class="mb-10">
                        <h3 class="text-xl font-black text-slate-900 mb-2">Créer un nouveau compte</h3>
                        <p class="text-sm text-slate-500 font-medium">L'utilisateur recevra ses accès pour se connecter à cet espace de gestion.</p>
                    </div>

                    <form method="POST" action="{{ route('register') }}" class="space-y-8">
                        @csrf

                        <!-- Name -->
                        <div>
                            <label class="block text-[11px] font-black uppercase tracking-widest text-slate-400 mb-3">Nom complet de l'agent</label>
                            <input id="name" type="text" name="name" :value="old('name')" required autofocus class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-transparent focus:border-[#006837] focus:bg-white focus:ring-0 transition-all font-medium text-slate-900" placeholder="Ex: Adama Koné">
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <!-- Email Address -->
                        <div>
                            <label class="block text-[11px] font-black uppercase tracking-widest text-slate-400 mb-3">Identifiant Email</label>
                            <input id="email" type="email" name="email" :value="old('email')" required class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-transparent focus:border-[#006837] focus:bg-white focus:ring-0 transition-all font-medium text-slate-900" placeholder="a.kone@uvbf.bf">
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <!-- Password -->
                            <div>
                                <label class="block text-[11px] font-black uppercase tracking-widest text-slate-400 mb-3">Mot de passe</label>
                                <input id="password" type="password" name="password" required class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-transparent focus:border-[#006837] focus:bg-white focus:ring-0 transition-all font-medium text-slate-900">
                                <x-input-error :messages="$errors->get('password')" class="mt-2" />
                            </div>

                            <!-- Confirm Password -->
                            <div>
                                <label class="block text-[11px] font-black uppercase tracking-widest text-slate-400 mb-3">Confirmer</label>
                                <input id="password_confirmation" type="password" name="password_confirmation" required class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-transparent focus:border-[#006837] focus:bg-white focus:ring-0 transition-all font-medium text-slate-900">
                                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                            </div>
                        </div>

                        <div class="pt-6 flex justify-end items-center">
                            <button type="submit" style="background-color: #006837;" class="w-full md:w-auto text-white px-10 py-4 rounded-2xl font-black uppercase tracking-widest text-xs hover:opacity-90 transition-all shadow-xl shadow-emerald-900/10 flex items-center justify-center gap-3 group">
                                Créer l'accès administratif
                                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
