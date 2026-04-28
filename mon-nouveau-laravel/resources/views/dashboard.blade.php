<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tableau de bord - UVBF Administratif') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-6">
                <!-- Formations -->
                <div class="bg-white rounded-xl shadow-sm border-b-4 border-blue-500 overflow-hidden p-6 transform transition hover:-translate-y-1 hover:shadow-md">
                    <div class="text-sm font-semibold text-gray-500 uppercase">Formations</div>
                    <div class="mt-2 text-4xl font-extrabold text-gray-900">{{ $stats['formations'] }}</div>
                </div>

                <!-- Enseignants -->
                <div class="bg-white rounded-xl shadow-sm border-b-4 border-indigo-500 overflow-hidden p-6 transform transition hover:-translate-y-1 hover:shadow-md">
                    <div class="text-sm font-semibold text-gray-500 uppercase">Enseignants</div>
                    <div class="mt-2 text-4xl font-extrabold text-gray-900">{{ $stats['enseignants'] }}</div>
                </div>

                <!-- Actualités -->
                <div class="bg-white rounded-xl shadow-sm border-b-4 border-emerald-500 overflow-hidden p-6 transform transition hover:-translate-y-1 hover:shadow-md">
                    <div class="text-sm font-semibold text-gray-500 uppercase">Actualités</div>
                    <div class="mt-2 text-4xl font-extrabold text-gray-900">{{ $stats['actualites'] }}</div>
                </div>

                <!-- Débouchés -->
                <div class="bg-white rounded-xl shadow-sm border-b-4 border-amber-500 overflow-hidden p-6 transform transition hover:-translate-y-1 hover:shadow-md">
                    <div class="text-sm font-semibold text-gray-500 uppercase">Débouchés</div>
                    <div class="mt-2 text-4xl font-extrabold text-gray-900">{{ $stats['debouches'] }}</div>
                </div>

                <!-- Préinscriptions -->
                <div class="bg-white rounded-xl shadow-sm border-b-4 border-rose-500 overflow-hidden p-6 transform transition hover:-translate-y-1 hover:shadow-md">
                    <div class="text-sm font-semibold text-gray-500 uppercase">Préinscrits</div>
                    <div class="mt-2 text-4xl font-extrabold text-rose-600">{{ $stats['preinscriptions'] }}</div>
                </div>
            </div>

            <div class="mt-8 bg-white overflow-hidden shadow-sm sm:rounded-xl">
                <div class="p-6 text-gray-900 border-b border-gray-100">
                    <h3 class="text-lg font-bold mb-2">Bienvenue {{ Auth::user()->name }} 👋</h3>
                    <p class="text-gray-600">Vous êtes connecté au système de gestion de votre site vitrine de l'UVBF. Utilisez le menu supérieur pour ajouter ou modifier des informations destinées au site public.</p>
                </div>
                
                <div class="p-8 bg-gray-50 flex gap-8">
                    <!-- Graphique -->
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200 w-full lg:w-1/2 flex flex-col items-center">
                        <h4 class="text-gray-800 font-bold mb-6 w-full text-left">Répartition des Préinscriptions</h4>
                        
                        @if(count($chartValues) > 0)
                            <div class="w-64 h-64">
                                <canvas id="preinscriptionsChart"></canvas>
                            </div>
                        @else
                            <div class="flex items-center justify-center h-full text-gray-400 italic">
                                Aucune préinscription pour l'instant.
                            </div>
                        @endif
                    </div>
                    
                    <!-- Espace pour de futurs widgets -->
                    <div class="hidden lg:block w-1/2 bg-blue-50 rounded-2xl border border-blue-100 p-8 flex flex-col justify-center items-center text-center">
                        <div class="w-16 h-16 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center mb-4">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </div>
                        <h4 class="text-blue-900 font-bold text-lg mb-2">Système 100% Opérationnel</h4>
                        <p class="text-blue-700">Votre plateforme UVBF est prête à accueillir les étudiants. Utilisez l'onglet "Préinscriptions" en haut pour gérer les dossiers envoyés.</p>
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
