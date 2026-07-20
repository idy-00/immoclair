@extends('layouts.app')
@section('title', 'Politique de confidentialité')
@section('content')
<div class="max-w-3xl mx-auto px-4 py-16">
    <h1 class="font-display text-3xl font-bold text-navy mb-2">Politique de confidentialité</h1>
    <p class="text-xs text-gray-400 mb-8">⚠️ Brouillon — à relire par un juriste avant mise en production.</p>
    <div class="prose prose-sm text-gray-600 space-y-4">
        <h2 class="font-semibold text-gray-800">Données collectées</h2>
        <p>Nous collectons les données nécessaires à l'identification des utilisateurs (nom, email, téléphone, pièce d'identité pour les vendeurs) et au fonctionnement du service (annonces, documents soumis, messages).</p>
        <h2 class="font-semibold text-gray-800">Confidentialité des documents</h2>
        <p>Les documents sensibles (titres fonciers, pièces d'identité) sont accessibles uniquement aux vérificateurs ImmoClair et aux administrateurs. Ils ne sont jamais communiqués aux acheteurs sous forme brute.</p>
        <h2 class="font-semibold text-gray-800">Vos droits</h2>
        <p>Conformément à la loi sénégalaise sur la protection des données personnelles, vous disposez d'un droit d'accès, de rectification et de suppression de vos données. Contactez-nous à privacy@immoclair.sn.</p>
    </div>
</div>
@endsection
