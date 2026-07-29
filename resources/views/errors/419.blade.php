@extends('layouts.app')
@section('title', 'Session expirée')

@section('content')
<div class="min-h-[70vh] flex items-center justify-center px-4 py-16" style="background:#F7F4EF">
    <div class="text-center max-w-md">
        <div class="mb-6">
            <span class="font-display font-bold" style="font-size:120px; color:#FEF3E2; line-height:1">419</span>
        </div>
        <h1 class="font-display text-2xl font-bold mb-3" style="color:#1C1C1E">
            Session expirée
        </h1>
        <p class="text-sm mb-8" style="color:#8A7968">
            Votre session a expiré. Veuillez actualiser la page et réessayer.
        </p>
        <div class="flex flex-col sm:flex-row gap-3 justify-center">
            <button onclick="window.location.reload()" class="btn-primary">
                Actualiser la page
            </button>
            <a href="{{ route('home') }}" class="btn-outline">
                Accueil
            </a>
        </div>
    </div>
</div>
@endsection
