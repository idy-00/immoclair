@extends('layouts.app')
@section('title', 'Mes favoris')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="font-display text-2xl font-bold text-navy">Mes favoris</h1>
            <p class="text-gray-500 text-sm mt-0.5">{{ $properties->total() }} bien(s) sauvegardé(s)</p>
        </div>
        <a href="{{ route('buyer.dashboard') }}" class="text-sm text-navy hover:underline">← Retour au tableau de bord</a>
    </div>

    @if($properties->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($properties as $property)
            @include('components.property-card', ['property' => $property])
        @endforeach
    </div>

    <div class="mt-8">
        {{ $properties->links() }}
    </div>
    @else
    <div class="card-flat p-12 text-center">
        <div class="text-4xl mb-3">❤️</div>
        <h2 class="font-semibold text-lg text-gray-700 mb-2">Aucun favori pour le moment</h2>
        <p class="text-gray-400 text-sm mb-4">Parcourez les biens et cliquez sur le cœur pour les sauvegarder ici.</p>
        <a href="{{ route('properties.index') }}" class="btn-primary inline-block">Explorer les biens</a>
    </div>
    @endif
</div>
@endsection
