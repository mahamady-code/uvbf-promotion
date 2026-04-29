<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tableau de bord - UVBF Administratif') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Header Welcome Card -->
            <div class="bg-slate-900 rounded-[2.5rem] p-10 md:p-16 mb-10 relative overflow-hidden shadow-2xl">
                <div class="absolute top-0 right-0 w-96 h-96 bg-[#006837]/20 rounded-full blur-[100px] -mr-20 -mt-20"></div>
                <div class="relative z-10 flex flex-col md:flex-row justify-between items-center gap-10">
                    <div class="text-center md:text-left">
                        <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-emerald-500/10 text-emerald-400 text-[10px] font-black uppercase tracking-widest mb-6 border border-emerald-500/20">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                            Système Connecté
                        </div>
                        <h1 class="text-4xl md:text-6xl font-black text-white tracking-tight mb-4">
                            Bienvenue, <span class="text-[#008b38] italic font-serif">{{ explode(' ', Auth::user()->name)[0] }}</span>.
                        </h1>
                        <p class="text-slate-400 text-lg font-medium max-w-xl italic">
                            Gérez l'avenir numérique de l'UVBF depuis votre centre de contrôle privé.
                        </p>
                    </div>
                    <div class="flex gap-4">
                        <a href="{{ route('public.home') }}" target="_blank" class="px-8 py-4 bg-white/5 border border-white/10 rounded-2xl text-white font-bold text-xs uppercase tracking-widest hover:bg-white/10 transition-all flex items-center gap-3">
                            Voir le site
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">
                <!-- Formations -->
                <div class="bg-white rounded-[2rem] p-8 border border-slate-100 shadow-sm hover:shadow-xl transition-all group overflow-hidden relative">
                    <div class="absolute bottom-0 right-0 w-24 h-24 bg-blue-500/5 rounded-full blur-2xl -mb-10 -mr-10 group-hover:bg-blue-500/10 transition-colors"></div>
                    <div class="flex justify-between items-start mb-6">
                        <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                        </div>
                        <span class="text-[10px] font-black text-slate-300 uppercase tracking-widest">Académique</span>
                    </div>
                    <div class="text-4xl font-black text-slate-900 tracking-tighter mb-1">{{ $stats['formations'] }}</div>
                    <div class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Programmes Actifs</div>
                </div>

                <!-- Enseignants -->
                <div class="bg-white rounded-[2rem] p-8 border border-slate-100 shadow-sm hover:shadow-xl transition-all group overflow-hidden relative">
                    <div class="absolute bottom-0 right-0 w-24 h-24 bg-indigo-500/5 rounded-full blur-2xl -mb-10 -mr-10 group-hover:bg-indigo-500/10 transition-colors"></div>
                    <div class="flex justify-between items-start mb-6">
                        <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </div>
                        <span class="text-[10px] font-black text-slate-300 uppercase tracking-widest">Faculté</span>
                    </div>
                    <div class="text-4xl font-black text-slate-900 tracking-tighter mb-1">{{ $stats['enseignants'] }}</div>
                    <div class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Experts inscrits</div>
                </div>

                <!-- Actualités -->
                <div class="bg-white rounded-[2rem] p-8 border border-slate-100 shadow-sm hover:shadow-xl transition-all group overflow-hidden relative">
                    <div class="absolute bottom-0 right-0 w-24 h-24 bg-emerald-500/5 rounded-full blur-2xl -mb-10 -mr-10 group-hover:bg-emerald-500/10 transition-colors"></div>
                    <div class="flex justify-between items-start mb-6">
                        <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                        </div>
                        <span class="text-[10px] font-black text-slate-300 uppercase tracking-widest">Journal</span>
                    </div>
                    <div class="text-4xl font-black text-slate-900 tracking-tighter mb-1">{{ $stats['actualites'] }}</div>
                    <div class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Articles Publiés</div>
                </div>

                <!-- Inscriptions (Plus large/accentué) -->
                <div class="bg-emerald-600 rounded-[2rem] p-8 text-white shadow-xl shadow-emerald-900/20 hover:scale-[1.02] transition-all overflow-hidden relative">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full blur-2xl -mt-10 -mr-10"></div>
                    <div class="flex justify-between items-start mb-6 relative z-10">
                        <div class="w-12 h-12 bg-white/20 backdrop-blur-md text-white rounded-2xl flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <span class="text-[10px] font-black uppercase tracking-widest opacity-60">Admission</span>
                    </div>
                    <div class="text-4xl font-black tracking-tighter mb-1 relative z-10">{{ $stats['preinscriptions'] }}</div>
                    <div class="text-[10px] font-black uppercase tracking-widest opacity-60 relative z-10">Dossiers Reçus</div>
                </div>
            </div>

            <!-- Content Area -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Data Visualizer -->
                <div class="lg:col-span-2 bg-white rounded-[2.5rem] p-10 border border-slate-100 shadow-sm flex flex-col h-[500px]">
                    <div class="flex justify-between items-center mb-10">
                        <h4 class="text-xl font-black text-slate-900 tracking-tight">Répartition des Candidatures</h4>
                        <div class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Mise à jour en temps réel</div>
                    </div>
                    
                    @if(count($chartValues) > 0)
                        <div class="flex-1 relative">
                            <canvas id="preinscriptionsChart"></canvas>
                        </div>
                    @else
                        <div class="flex-1 flex flex-col items-center justify-center text-center space-y-4">
                            <div class="w-16 h-16 bg-slate-50 text-slate-200 rounded-full flex items-center justify-center">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                            </div>
                            <p class="text-slate-400 font-bold italic">Aucune donnée disponible pour l'instant.</p>
                        </div>
                    @endif
                </div>

                <!-- Quick Actions / Status -->
                <div class="bg-slate-50 rounded-[2.5rem] p-10 border border-slate-100 flex flex-col justify-between overflow-hidden relative">
                    <div class="absolute top-0 right-0 w-64 h-64 bg-[#006837]/5 rounded-full blur-3xl -mt-20 -mr-20"></div>
                    
                    <div class="relative z-10">
                        <div class="w-16 h-1 bg-[#006837] mb-8"></div>
                        <h4 class="text-2xl font-black text-slate-900 mb-6 tracking-tight">Actions Rapides</h4>
                        
                        <div class="space-y-4">
                            <a href="{{ route('preinscriptions.index') }}" class="w-full p-6 bg-white rounded-2xl border border-slate-100 flex items-center justify-between group hover:border-emerald-500 transition-all">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                                    </div>
                                    <span class="font-bold text-slate-700 text-sm">Voir les dossiers</span>
                                </div>
                                <svg class="w-4 h-4 text-slate-300 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path></svg>
                            </a>
                            
                            <a href="{{ route('formations.create') }}" class="w-full p-6 bg-white rounded-2xl border border-slate-100 flex items-center justify-between group hover:border-blue-500 transition-all">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                                    </div>
                                    <span class="font-bold text-slate-700 text-sm">Nouveau programme</span>
                                </div>
                                <svg class="w-4 h-4 text-slate-300 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path></svg>
                            </a>
                        </div>
                    </div>
                    
                    <div class="pt-10 relative z-10">
                        <div class="bg-emerald-900 rounded-2xl p-6 text-white text-center">
                            <div class="text-[10px] font-black uppercase tracking-widest opacity-60 mb-1">Status du Serveur</div>
                            <div class="text-sm font-bold flex items-center justify-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                                100% Opérationnel
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Injection du script Chart.js -->
            @if(count($chartValues) > 0)
                <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const ctx = document.getElementById('preinscriptionsChart').getContext('2d');
                        new Chart(ctx, {
                            type: 'doughnut',
                            data: {
                                labels: {!! json_encode($chartLabels) !!},
                                datasets: [{
                                    data: {!! json_encode($chartValues) !!},
                                    backgroundColor: [
                                        '#10b981', // emerald
                                        '#3b82f6', // blue
                                        '#f59e0b', // amber
                                        '#8b5cf6', // purple
                                        '#f43f5e'  // rose
                                    ],
                                    borderWidth: 0,
                                    hoverOffset: 4
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: {
                                    legend: {
                                        position: 'bottom',
                                        labels: {
                                            padding: 20,
                                            usePointStyle: true,
                                        }
                                    }
                                },
                                cutout: '70%'
                            }
                        });
                    });
                </script>
            @endif
        </div>
    </div>
</x-app-layout>
