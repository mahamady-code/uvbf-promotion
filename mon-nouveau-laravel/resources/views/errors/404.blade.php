@extends('layouts.public')
@section('title', 'Page introuvable - UVBF')

@section('content')
<div class="min-h-[70vh] flex items-center justify-center bg-slate-50 px-4">
    <div class="text-center max-w-xl mx-auto">
        <!-- Illustration 404 -->
        <div class="mb-8 relative inline-block">
            <div class="text-9xl font-black text-slate-200 tracking-tighter">404</div>
            <div class="absolute inset-0 flex items-center justify-center">
                <div class="w-24 h-24 bg-white rounded-full flex items-center justify-center shadow-xl border-4 border-[#006837]/10">
                    <svg class="w-10 h-10 text-[#006837]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <h1 class="text-3xl font-black text-slate-900 mb-4">Oups ! Page introuvable.</h1>
        <p class="text-slate-500 font-medium mb-10 leading-relaxed">
            Il semble que la page que vous recherchez n'existe pas, a été déplacée ou est temporairement indisponible.
        </p>

        <a href="{{ route('public.home') }}" class="inline-flex items-center gap-3 px-8 py-4 rounded-2xl bg-[#006837] text-white font-bold hover:bg-[#004a26] transition-all shadow-lg shadow-emerald-900/20 group">
            <svg class="w-5 h-5 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Retour à l'accueil
        </a>
    </div>
</div>
@endsection
