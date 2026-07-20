@extends('layouts.app')
@section('title', 'CGU')
@section('content')
<div class="max-w-3xl mx-auto px-4 py-16">
    <h1 class="font-display text-3xl font-bold text-navy mb-2">Conditions Générales d'Utilisation</h1>
    <p class="text-xs text-gray-400 mb-8">⚠️ Brouillon — à relire par un juriste avant mise en production.</p>
    <div class="prose prose-sm text-gray-600 space-y-4">
        <h2 class="font-semibold text-gray-800">1. Objet</h2>
        <p>ImmoClair est une plateforme de mise en relation entre vendeurs et acheteurs immobiliers au Sénégal. Elle propose un service de vérification documentaire à titre indicatif.</p>
        <h2 class="font-semibold text-gray-800">2. Limitation de responsabilité</h2>
        <p>ImmoClair n'est pas une agence immobilière agréée, ni un notaire, ni un prestataire juridique. Le score de clarté est fourni à titre informatif uniquement. ImmoClair ne peut être tenu responsable des transactions réalisées entre les utilisateurs.</p>
        <h2 class="font-semibold text-gray-800">3. Obligations des vendeurs</h2>
        <p>Les vendeurs s'engagent à fournir des informations exactes, des documents authentiques, et à ne publier que des biens pour lesquels ils ont légalement qualité à vendre.</p>
        <h2 class="font-semibold text-gray-800">4. Droit applicable</h2>
        <p>Les présentes CGU sont soumises au droit sénégalais. Tout litige relève des juridictions compétentes de Dakar.</p>
    </div>
</div>
@endsection
