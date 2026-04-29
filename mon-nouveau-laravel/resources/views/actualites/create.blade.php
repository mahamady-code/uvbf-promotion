<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('actualites.index') }}" class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-slate-400 hover:text-[#006837] hover:shadow-lg transition-all border border-slate-100">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path></svg>
            </a>
            <div>
                <h2 class="font-black text-2xl text-slate-900 tracking-tighter uppercase">Rédiger un Article</h2>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mt-1">Éditorial institutionnel</p>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-2xl shadow-slate-200/50 sm:rounded-[3rem] border border-slate-100 p-10 md:p-16 relative">
                <div class="absolute top-0 right-0 w-64 h-64 bg-emerald-500/5 rounded-full blur-3xl -mt-20 -mr-20"></div>
                
                <form action="{{ route('actualites.store') }}" method="POST" class="relative z-10 space-y-12">
                    @csrf
                    
                    <!-- Section Header -->
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-10">
                        <div class="md:col-span-8">
                            <label class="block text-[11px] font-black uppercase tracking-widest text-slate-400 mb-4">Titre de l'événement</label>
                            <input type="text" name="titre" required class="w-full px-8 py-5 rounded-2xl bg-slate-50 border-transparent focus:border-[#006837] focus:bg-white focus:ring-0 transition-all font-bold text-slate-900 shadow-inner" placeholder="ex: Cérémonie de remise des diplômes 2026">
                        </div>
                        <div class="md:col-span-4">
                            <label class="block text-[11px] font-black uppercase tracking-widest text-slate-400 mb-4">Date de publication</label>
                            <input type="date" name="date_publication" class="w-full px-8 py-5 rounded-2xl bg-slate-50 border-transparent focus:border-[#006837] focus:bg-white focus:ring-0 transition-all font-bold text-slate-900 shadow-inner">
                        </div>
                    </div>

                    <!-- Section Content -->
                    <div class="space-y-6">
                        <label class="block text-[11px] font-black uppercase tracking-widest text-slate-400 mb-2">Contenu de l'article</label>
                        <div class="prose-editor">
                            <textarea id="editor" name="contenu" class="hidden"></textarea>
                        </div>
                    </div>

                    <div class="flex justify-end gap-6 pt-10">
                        <a href="{{ route('actualites.index') }}" class="px-8 py-5 text-[10px] font-black uppercase tracking-widest text-slate-400 hover:text-slate-600 transition-colors font-bold">Annuler</a>
                        <button type="submit" style="background-color: #006837;" class="px-10 py-5 rounded-2xl text-white font-black uppercase tracking-widest text-[10px] hover:scale-105 transition-all shadow-xl shadow-emerald-900/20 group flex items-center gap-4">
                            Publier l'article
                            <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7-7 7"></path></svg>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- CKEditor 5 Script & Style Customization -->
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
    <style>
        .ck-editor__animated_border { border-radius: 1.5rem !important; overflow: hidden; }
        .ck-editor__editable { 
            min-height: 400px !important; 
            border-radius: 0 0 1.5rem 1.5rem !important; 
            background-color: #f8fafc !important; 
            border: none !important;
            padding: 2rem !important;
            font-family: 'Outfit', sans-serif !important;
            font-weight: 500 !important;
        }
        .ck-toolbar { 
            border-radius: 1.5rem 1.5rem 0 0 !important; 
            background-color: white !important; 
            border: 1px solid #f1f5f9 !important;
            padding: 0.5rem !important;
        }
        .ck.ck-editor__main>.ck-editor__editable.ck-focused {
            background-color: white !important;
            box-shadow: inset 0 2px 4px 0 rgba(0, 0, 0, 0.05) !important;
            transition: all 0.3s ease !important;
        }
    </style>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            ClassicEditor
                .create(document.querySelector('#editor'), {
                    toolbar: [ 'heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote', '|', 'undo', 'redo' ],
                    placeholder: 'Racontez l\'histoire de l\'UVBF ici...'
                })
                .catch(error => {
                    console.error(error);
                });
        });
    </script>
</x-app-layout>
