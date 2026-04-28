<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-black text-2xl text-slate-900 tracking-tighter uppercase">Corps Professoral</h2>
            <a href="{{ route('enseignants.create') }}" style="background-color: #006837;" class="text-white px-6 py-3 rounded-2xl shadow-lg shadow-emerald-900/10 hover:opacity-90 transition-all font-bold text-sm flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                Nouvel Enseignant
            </a>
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
                                    <th class="px-6 py-5">Profil Enseignant</th>
                                    <th class="px-6 py-5">Spécialité</th>
                                    <th class="px-6 py-5">Contact</th>
                                    <th class="px-6 py-5 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @forelse($enseignants as $enseignant)
                                    <tr class="hover:bg-slate-50/50 transition-colors group">
                                        <td class="px-6 py-6">
                                            <div class="flex items-center gap-4">
                                                <div class="w-12 h-12 bg-slate-100 rounded-2xl flex items-center justify-center text-[#006837] font-black text-xl border border-slate-200 group-hover:bg-[#006837] group-hover:text-white transition-all">
                                                    {{ substr($enseignant->prenom, 0, 1) }}{{ substr($enseignant->nom, 0, 1) }}
                                                </div>
                                                <div>
                                                    <div class="text-base font-black text-slate-900">{{ $enseignant->prenom }} {{ $enseignant->nom }}</div>
                                                    <div class="text-xs text-slate-500 font-medium italic">Enseignant Chercheur</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-6">
                                            <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold bg-emerald-50 text-[#006837] border border-emerald-100 uppercase tracking-wider">
                                                {{ $enseignant->specialite }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-6">
                                            <div class="text-sm font-bold text-slate-600">{{ $enseignant->email ?? 'Non renseigné' }}</div>
                                        </td>
                                        <td class="px-6 py-6 text-right">
                                            <div class="flex justify-end gap-3 opacity-0 group-hover:opacity-100 transition-opacity">
                                                <a href="{{ route('enseignants.edit', $enseignant) }}" class="p-2 text-slate-400 hover:text-blue-600 transition-colors">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                                </a>
                                                <form action="{{ route('enseignants.destroy', $enseignant) }}" method="POST" class="inline">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" onclick="return confirm('Voulez-vous vraiment supprimer ce profil ?')" class="p-2 text-slate-400 hover:text-red-600 transition-colors">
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
                                                <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mb-4">
                                                    <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                                </div>
                                                <p class="text-slate-500 font-bold tracking-tight">Aucun enseignant enregistré pour le moment.</p>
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
