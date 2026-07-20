@extends('layouts.app')
@section('title', 'Vérificateur')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="font-display text-2xl font-bold text-navy mb-6">Espace vérificateur</h1>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div>
            <h2 class="font-semibold text-gray-800 mb-3">Dossiers à traiter ({{ $pending->total() }})</h2>
            <div class="space-y-3">
                @forelse($pending as $property)
                <div class="card-flat p-4 flex items-center justify-between gap-3">
                    <div class="flex-1 min-w-0">
                        <div class="font-semibold text-sm text-gray-800 truncate">{{ $property->title }}</div>
                        <div class="text-xs text-gray-400">{{ $property->seller->name }} · {{ $property->getSellerTypeLabel() ?? $property->seller_type }} · {{ $property->city }}</div>
                        <div class="text-xs text-gray-300 mt-0.5">Soumis {{ $property->created_at->diffForHumans() }}</div>
                    </div>
                    <a href="{{ route('verifier.verify', $property) }}" class="btn-primary text-xs shrink-0">Vérifier</a>
                </div>
                @empty
                <div class="card-flat p-6 text-center text-gray-400 text-sm">Aucun dossier en attente. ✓</div>
                @endforelse
            </div>
        </div>

        <div>
            <h2 class="font-semibold text-gray-800 mb-3">Mes vérifications récentes</h2>
            <div class="space-y-3">
                @forelse($mine as $verification)
                <div class="card-flat p-4">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex-1 min-w-0">
                            <div class="font-semibold text-sm text-gray-800 truncate">{{ $verification->property->title }}</div>
                            <div class="text-xs text-gray-400">Score : {{ $verification->score }}/100 · {{ $verification->getStatusLabel() }}</div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $verification->level === 'eleve' ? 'clarity-high' : ($verification->level === 'moyen' ? 'clarity-medium' : 'clarity-low') }}">
                            {{ $verification->level === 'eleve' ? 'Élevé' : ($verification->level === 'moyen' ? 'Moyen' : 'Faible') }}
                        </span>
                    </div>
                </div>
                @empty
                <div class="card-flat p-6 text-center text-gray-400 text-sm">Aucune vérification effectuée.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
