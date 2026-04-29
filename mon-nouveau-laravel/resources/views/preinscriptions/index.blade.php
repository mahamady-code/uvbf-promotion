<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-8">
            <div>
                <h2 class="font-black text-2xl text-slate-900 tracking-tighter uppercase">Dossiers Candidats</h2>
                <p class="text-xs text-slate-400 font-bold uppercase tracking-widest mt-1">Gestion des admissions 2026</p>
            </div>
            
            <div class="flex flex-wrap items-center gap-6 w-full md:w-auto">
                <form method="GET" action="{{ route('preinscriptions.index') }}" class="relative flex-1 md:w-80 group">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Rechercher un dossier..." class="w-full pl-12 pr-4 py-3 rounded-2xl bg-white border-slate-200 focus:border-[#006837] focus:ring-0 text-sm font-bold transition-all shadow-sm">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-[#006837]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    @if(request('search'))
                        <a href="{{ route('preinscriptions.index') }}" class="absolute inset-y-0 right-0 pr-4 flex items-center text-rose-500 hover:text-rose-600">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </a>
                    @endif
                </form>

                <a href="{{ route('preinscriptions.export.csv') }}" class="px-6 py-3 bg-emerald-600 hover:bg-emerald-700 text-white rounded-2xl shadow-lg shadow-emerald-900/10 font-bold text-xs uppercase tracking-widest flex items-center gap-3 transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 17v-2a4 4 0 014-4h4m-4-4l4 4-4 4m5-10v12a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h12a2 2 0 012 2z"></path></svg>
                    Excel (CSV)
                </a>

                <a href="{{ route('preinscriptions.export') }}" target="_blank" class="px-6 py-3 bg-rose-600 hover:bg-rose-700 text-white rounded-2xl shadow-lg shadow-rose-900/10 font-bold text-xs uppercase tracking-widest flex items-center gap-3 transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    Exporter PDF
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-2xl shadow-slate-200/50 sm:rounded-[2.5rem] border border-slate-100">
                <div class="p-8 text-gray-900">
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-left">
                            <thead>
                                <tr class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 border-b border-slate-100">
                                    <th class="px-6 py-5">Candidat</th>
                                    <th class="px-6 py-5">Filière Demandée</th>
                                    <th class="px-6 py-5">Contact & Statut</th>
                                    <th class="px-6 py-5 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @forelse($preinscriptions as $dossier)
                                    <tr class="hover:bg-slate-50/50 transition-colors group">
                                        <td class="px-6 py-6">
                                            <div class="flex items-center gap-4">
                                                <div class="w-12 h-12 bg-slate-100 rounded-2xl flex items-center justify-center text-[#006837] font-black text-xl border border-slate-200 group-hover:bg-[#006837] group-hover:text-white transition-all">
                                                    {{ substr($dossier->prenom, 0, 1) }}{{ substr($dossier->nom, 0, 1) }}
                                                </div>
                                                <div>
                                                    <div class="text-base font-black text-slate-900">{{ $dossier->prenom }} {{ $dossier->nom }}</div>
                                                    <div class="text-[10px] font-black text-slate-400 uppercase tracking-widest mt-1">{{ $dossier->diplome }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-6">
                                            <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold bg-emerald-50 text-[#006837] border border-emerald-100 uppercase tracking-wider">
                                                {{ $dossier->formation->titre ?? 'Inconnue' }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-6">
                                            <div class="flex flex-col">
                                                <span class="text-sm font-bold text-slate-600">{{ $dossier->email }}</span>
                                                <span class="text-xs text-slate-400 font-medium italic">Reçu le {{ $dossier->created_at->format('d/m/Y') }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-6 text-right">
                                            <div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-all transform translate-x-4 group-hover:translate-x-0">
                                                @if($dossier->fichier_joint)
                                                    <a href="{{ asset('storage/' . $dossier->fichier_joint) }}" target="_blank" class="w-10 h-10 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center hover:bg-blue-600 hover:text-white transition-all shadow-sm" title="Voir les pièces">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                                                    </a>
                                                @endif
                                                
                                                <a href="{{ route('preinscriptions.print', $dossier) }}" target="_blank" class="w-10 h-10 bg-slate-100 text-slate-600 rounded-xl flex items-center justify-center hover:bg-slate-800 hover:text-white transition-all shadow-sm" title="Imprimer la fiche">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                                                </a>

                                                <form id="delete-form-{{ $dossier->id }}" action="{{ route('preinscriptions.destroy', $dossier) }}" method="POST">
                                                    @csrf @method('DELETE')
                                                    <button type="button" onclick="confirmDelete(event, 'delete-form-{{ $dossier->id }}')" class="w-10 h-10 bg-rose-50 text-rose-600 rounded-xl flex items-center justify-center hover:bg-rose-600 hover:text-white transition-all shadow-sm">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-20 text-center">
                                            <div class="flex flex-col items-center">
                                                <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mb-4 text-slate-200">
                                                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                                                </div>
                                                <p class="text-slate-500 font-bold tracking-tight italic">Aucun dossier reçu pour le moment.</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
