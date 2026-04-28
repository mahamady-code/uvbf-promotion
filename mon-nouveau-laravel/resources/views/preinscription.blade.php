<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Préinscription - UVBF Sciences Informatiques</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 font-sans">
    
    <nav class="bg-white shadow border-b border-slate-100 p-6">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <a href="{{ url('/') }}" class="text-2xl font-extrabold text-blue-700">&larr; Retour à l'accueil</a>
        </div>
    </nav>

    <div class="max-w-3xl mx-auto py-16 px-4">
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 p-10 text-white text-center">
                <h1 class="text-3xl font-extrabold mb-2">Formulaire de Pré-inscription</h1>
                <p class="text-blue-100">Rejoignez l'élite technologique de demain à l'UVBF.</p>
            </div>
            
            <div class="p-10">
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-6 py-4 rounded-xl mb-6 font-semibold flex items-center gap-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('preinscriptions.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Prénom</label>
                            <input type="text" name="prenom" required class="w-full rounded-lg border-slate-300 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Nom de famille</label>
                            <input type="text" name="nom" required class="w-full rounded-lg border-slate-300 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Adresse Email</label>
                            <input type="email" name="email" required class="w-full rounded-lg border-slate-300 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Numéro de Téléphone</label>
                            <input type="tel" name="telephone" required class="w-full rounded-lg border-slate-300 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Dernier Diplôme Obtenu (ex: Baccalauréat C, Licence FR)</label>
                        <input type="text" name="diplome" required class="w-full rounded-lg border-slate-300 focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Choix de la Formation</label>
                        <select name="formation_id" required class="w-full rounded-lg border-slate-300 focus:ring-blue-500 focus:border-blue-500">
                            <option value="" disabled selected>Sélectionnez une option...</option>
                            @foreach($formations as $f)
                                <option value="{{ $f->id }}">{{ $f->titre }} @if($f->niveau_requis)(Niveau: {{ $f->niveau_requis }})@endif</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Joindre un document (CV, CNI, ou Attestation de réussite) - Optionnel (Max 5Mo)</label>
                        <input type="file" name="fichier_joint" accept=".pdf,.png,.jpg,.jpeg" class="w-full rounded-lg border-slate-300 py-2">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Message supplémentaire (Optionnel)</label>
                        <textarea name="message" rows="4" class="w-full rounded-lg border-slate-300 focus:ring-blue-500 focus:border-blue-500"></textarea>
                    </div>

                    <button type="submit" class="w-full py-4 bg-blue-600 text-white rounded-xl font-bold hover:bg-blue-700 transition shadow-lg shadow-blue-200">
                        Soumettre ma candidature
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
