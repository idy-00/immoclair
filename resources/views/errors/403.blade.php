@extends('layouts.app')
@section('title', 'Accès refusé')

@section('content')
<div class="min-h-[70vh] flex items-center justify-center px-4 py-16" style="background:#F7F4EF">
    <div class="text-center max-w-md">
        <div class="mb-6">
            <span class="font-display font-bold" style="font-size:120px; color:#E8E0D4; line-height:1">403</span>
        </div>
        <h1 class="font-display text-2xl font-bold mb-3" style="color:#1C1C1E">
            Accès refusé
        </h1>
        <p class="text-sm mb-8" style="color:#8A7968">
            Vous n'avez pas les permissions nécessaires pour accéder à cette page.
        </p>
        <div class="flex flex-col sm:flex-row gap-3 justify-center">
            <a href="{{ url()->previous() }}" class="btn-outline">
                Retour
            </a>
            <a href="{{ route('home') }}" class="btn-primary">
                Accueil
            </a>
        </div>
    </div>
</div>
@endsection
