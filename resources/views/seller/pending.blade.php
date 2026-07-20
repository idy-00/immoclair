@extends('layouts.app')
@section('title', 'Compte en attente')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-16 text-center">
    <div class="text-5xl mb-4">⏳</div>
    <h1 class="font-display text-2xl font-bold text-navy mb-3">Votre compte est en cours de validation</h1>
    <p class="text-gray-500 mb-6 leading-relaxed">
        Notre équipe examine votre dossier vendeur. Vous recevrez une notification dès que votre compte sera activé.
        Ce processus prend généralement 24 à 48 heures ouvrées.
    </p>
    <div class="card-flat p-6 text-left mb-6">
        <h2 class="font-semibold text-gray-800 mb-3">Documents à préparer selon votre profil :</h2>
        @switch(auth()->user()->seller_type)
            @case('promoteur')
                <ul class="text-sm text-gray-600 space-y-1 list-disc list-inside">
                    <li>Registre de commerce</li><li>NINEA</li><li>Pièce d'identité du représentant légal</li>
                </ul> @break
            @case('agence')
                <ul class="text-sm text-gray-600 space-y-1 list-disc list-inside">
                    <li>Document légal de l'agence</li><li>Mandat de vente signé</li><li>Pièce d'identité du propriétaire</li>
                </ul> @break
            @case('mandataire')
                <ul class="text-sm text-gray-600 space-y-1 list-disc list-inside">
                    <li>Pièce d'identité du mandataire</li><li>Pièce d'identité du propriétaire réel</li><li>Mandat ou procuration valide</li>
                </ul> @break
            @case('heritier')
                <ul class="text-sm text-gray-600 space-y-1 list-disc list-inside">
                    <li>Certificat d'hérédité ou acte de notoriété</li><li>Accord écrit des ayants droit</li>
                </ul> @break
            @default
                <ul class="text-sm text-gray-600 space-y-1 list-disc list-inside">
                    <li>Pièce d'identité nationale</li><li>Numéro de téléphone et email vérifiés</li><li>Document de propriété pour chaque bien</li>
                </ul>
        @endswitch
    </div>
    <div class="flex justify-center gap-3">
        <a href="{{ route('seller.documents.index') }}" class="btn-primary">Soumettre mes documents</a>
        <a href="{{ route('home') }}" class="btn-outline">Retour à l'accueil</a>
    </div>
</div>
@endsection
