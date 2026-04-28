@extends('layouts.public')
@section('title', 'Pré-inscription - UVBF')

@section('content')
<div class="bg-white relative overflow-hidden pt-24 pb-32">
    <!-- Effets de lumière -->
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full opacity-30 pointer-events-none">
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-emerald-50 rounded-full blur-[120px] -mr-48 -mt-24"></div>
        <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-slate-50 rounded-full blur-[120px] -ml-48 -mb-24"></div>
    </div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <div class="inline-flex items-center gap-3 px-6 py-2 rounded-full bg-slate-50 text-slate-900 text-[10px] font-black uppercase tracking-[0.3em] mb-12 border border-slate-200 shadow-sm">
            Candidature 2026
        </div>
        <h1 class="text-6xl md:text-8xl font-black text-slate-900 tracking-tighter mb-8 leading-none">
            Rejoignez <span class="text-[#006837] italic font-serif">l'Élite.</span>
        </h1>
        <p class="text-xl md:text-2xl text-slate-500 max-w-3xl mx-auto leading-relaxed font-medium italic">
            Complétez votre dossier pour intégrer l'excellence numérique du Burkina Faso.
        </p>
    </div>
</div>

<div class="py-24 bg-slate-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-[3.5rem] shadow-2xl shadow-slate-200/50 overflow-hidden mt-[-140px] relative z-20 border border-slate-100 p-12 md:p-20">
            
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-100 text-[#006837] px-8 py-6 rounded-[2rem] mb-12 font-bold flex items-center gap-5 shadow-sm animate-bounce">
                    <div class="w-10 h-10 bg-[#006837] text-white rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('preinscriptions.store') }}" method="POST" enctype="multipart/form-data" class="space-y-12">
                @csrf
                
                <!-- Section État Civil -->
                <div class="space-y-8">
                    <div class="flex items-center gap-4 mb-10">
                        <span class="text-[10px] font-black uppercase tracking-[0.4em] text-slate-400">01. Informations Personnelles</span>
                        <div class="h-px flex-1 bg-slate-100"></div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                        <div>
                            <label class="block text-[11px] font-black uppercase tracking-widest text-slate-400 mb-4">Prénom</label>
                            <input type="text" name="prenom" required class="w-full px-8 py-5 rounded-2xl bg-slate-50 border-transparent focus:border-[#006837] focus:bg-white focus:ring-0 transition-all font-bold text-slate-900 shadow-inner" placeholder="Votre prénom">
                        </div>
                        <div>
                            <label class="block text-[11px] font-black uppercase tracking-widest text-slate-400 mb-4">Nom de famille</label>
                            <input type="text" name="nom" required class="w-full px-8 py-5 rounded-2xl bg-slate-50 border-transparent focus:border-[#006837] focus:bg-white focus:ring-0 transition-all font-bold text-slate-900 shadow-inner" placeholder="Votre nom">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                        <div>
                            <label class="block text-[11px] font-black uppercase tracking-widest text-slate-400 mb-4">Adresse Email</label>
                            <input type="email" name="email" required class="w-full px-8 py-5 rounded-2xl bg-slate-50 border-transparent focus:border-[#006837] focus:bg-white focus:ring-0 transition-all font-bold text-slate-900 shadow-inner" placeholder="email@exemple.com">
                        </div>
                        <div>
                            <label class="block text-[11px] font-black uppercase tracking-widest text-slate-400 mb-4">Téléphone</label>
                            <input type="tel" name="telephone" required class="w-full px-8 py-5 rounded-2xl bg-slate-50 border-transparent focus:border-[#006837] focus:bg-white focus:ring-0 transition-all font-bold text-slate-900 shadow-inner" placeholder="+226 .. .. .. ..">
                        </div>
                    </div>
                </div>

                <!-- Section Académique -->
                <div class="space-y-8 pt-8">
                    <div class="flex items-center gap-4 mb-10">
                        <span class="text-[10px] font-black uppercase tracking-[0.4em] text-slate-400">02. Parcours & Choix</span>
                        <div class="h-px flex-1 bg-slate-100"></div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-black uppercase tracking-widest text-slate-400 mb-4">Dernier Diplôme Obtenu</label>
                        <input type="text" name="diplome" required class="w-full px-8 py-5 rounded-2xl bg-slate-50 border-transparent focus:border-[#006837] focus:bg-white focus:ring-0 transition-all font-bold text-slate-900 shadow-inner" placeholder="ex: Baccalauréat Série D">
                    </div>

                    <div>
                        <label class="block text-[11px] font-black uppercase tracking-widest text-slate-400 mb-4">Choix de la Formation</label>
                        <div class="relative">
                            <select name="formation_id" required class="w-full px-8 py-5 rounded-2xl bg-slate-50 border-transparent focus:border-[#006837] focus:bg-white focus:ring-0 transition-all font-bold text-slate-900 appearance-none shadow-inner">
                                <option value="" disabled selected>Sélectionnez un programme</option>
                                @foreach($formations as $f)
                                    <option value="{{ $f->id }}">{{ $f->titre }}</option>
                                @endforeach
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center px-6 pointer-events-none text-[#006837]">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Documents -->
                <div class="space-y-8 pt-8">
                    <div class="flex items-center gap-4 mb-10">
                        <span class="text-[10px] font-black uppercase tracking-[0.4em] text-slate-400">03. Pièces Jointes</span>
                        <div class="h-px flex-1 bg-slate-100"></div>
                    </div>

                    <div class="relative group">
                        <label class="block text-[11px] font-black uppercase tracking-widest text-slate-400 mb-4">Justificatif (PDF, JPG, PNG)</label>
                        <div class="w-full border-2 border-dashed border-slate-200 rounded-[2rem] p-12 text-center group-hover:border-[#006837] transition-all bg-slate-50">
                            <input type="file" name="fichier_joint" accept=".pdf,.png,.jpg,.jpeg" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                            <div class="space-y-3">
                                <svg class="w-12 h-12 text-slate-300 mx-auto group-hover:text-[#006837] transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                                <p class="text-sm font-bold text-slate-400 group-hover:text-slate-600">Cliquez ou glissez votre fichier ici</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="pt-12">
                    <button type="submit" style="background-color: #006837;" class="w-full py-6 rounded-[2rem] text-white font-black uppercase tracking-[0.3em] text-xs hover:scale-[1.02] transition-all shadow-2xl shadow-emerald-900/30 group flex items-center justify-center gap-6">
                        Soumettre ma Candidature
                        <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center group-hover:translate-x-2 transition-transform">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7-7 7"></path></svg>
                        </div>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
