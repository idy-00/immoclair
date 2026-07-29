@extends('layouts.app')
@section('title', 'Page introuvable')

@section('content')
<div class="min-h-[70vh] flex items-center justify-center px-4 py-16" style="background:#F7F4EF">
    <div class="text-center max-w-md">
        <div class="mb-6">
            <span class="font-display font-bold" style="font-size:120px; color:#E8E0D4; line-height:1">404</span>
        </div>
        <h1 class="font-display text-2xl font-bold mb-3" style="color:#1C1C1E">
            Page introuvable
        </h1>
        <p class="text-sm mb-8" style="color:#8A7968">
            La page que vous recherchez n'existe pas ou a été déplacée.
        </p>
        <div class="flex flex-col sm:flex-row gap-3 justify-center">
            <a href="{{ route('home') }}" class="btn-primary">
                Retour à l'accueil
            </a>
            <a href="{{ route('properties.index') }}" class="btn-outline">
                Voir les biens
            </a>
        </div>
    </div>
</div>
@endsection
