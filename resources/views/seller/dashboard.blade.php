@extends('layouts.app')
@section('title', 'Tableau de bord vendeur')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="font-display text-2xl font-bold text-navy">Mon espace vendeur</h1>
            <p class="text-gray-500 text-sm mt-0.5">{{ auth()->user()->getSellerTypeLabel() }} · {{ auth()->user()->company_name }}</p>
        </div>
        <a href="{{ route('seller.properties.create') }}" class="btn-primary">+ Nouveau bien</a>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-8">
        @foreach([
            ['label'=>'Total biens','value'=>$stats['total'],'color'=>'text-navy'],
            ['label'=>'Publiés','value'=>$stats['published'],'color'=>'text-green-600'],
            ['label'=>'En attente','value'=>$stats['pending'],'color'=>'text-amber-600'],
            ['label'=>'Vues totales','value'=>$stats['views'],'color'=>'text-stone'],
            ['label'=>'Visites en attente','value'=>$stats['visits_pending'],'color'=>'text-purple-600'],
            ['label'=>'Réservations','value'=>$stats['reservations_pending'],'color'=>'text-red-600'],
        ] as $stat)
        <div class="card-flat p-4 text-center">
            <div class="text-2xl font-bold {{ $stat['color'] }}">{{ $stat['value'] }}</div>
            <div class="text-xs text-gray-400 mt-0.5">{{ $stat['label'] }}</div>
        </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Recent properties --}}
        <div class="lg:col-span-2">
            <div class="flex items-center justify-between mb-3">
                <h2 class="font-semibold text-gray-800">Mes annonces récentes</h2>
                <a href="{{ route('seller.properties.index') }}" class="text-xs text-navy hover:underline">Tout voir →</a>
            </div>
            <div class="space-y-3">
                @forelse($recentProperties as $property)
                <div class="card-flat p-4 flex items-center gap-4">
                    @if($property->coverPhoto)
                        <img src="{{ asset('storage/' . $property->coverPhoto->file_path) }}"
                             class="w-16 h-12 rounded-lg object-cover shrink-0">
                    @else
                        <div class="w-16 h-12 rounded-lg bg-gray-100 shrink-0 flex items-center justify-center text-gray-300">📷</div>
                    @endif
                    <div class="flex-1 min-w-0">
                        <div class="font-semibold text-sm text-gray-800 truncate">{{ $property->title }}</div>
                        <div class="text-xs text-gray-400">{{ $property->city }} · {{ $property->formatted_price }}</div>
                    </div>
                    <div class="shrink-0 text-right">
                        <span class="text-xs px-2 py-1 rounded-full
                            {{ $property->status === 'published' ? 'bg-green-100 text-green-700' :
                               ($property->status === 'pending' ? 'bg-amber-100 text-amber-700' :
                               ($property->status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-500')) }}">
                            {{ ucfirst($property->status) }}
                        </span>
                        <div class="mt-1">
                            <a href="{{ route('seller.properties.show', $property) }}" class="text-xs text-navy hover:underline">Détails →</a>
                        </div>
                    </div>
                </div>
                @empty
                <div class="card-flat p-8 text-center text-gray-400">
                    <div class="text-3xl mb-2">🏠</div>
                    <p class="text-sm">Aucun bien publié pour le moment.</p>
                    <a href="{{ route('seller.properties.create') }}" class="btn-primary mt-4 inline-block text-sm">Publier mon premier bien</a>
                </div>
                @endforelse
            </div>
        </div>

        {{-- Pending visits --}}
        <div>
            <h2 class="font-semibold text-gray-800 mb-3">Visites en attente</h2>
            <div class="space-y-3">
                @forelse($pendingVisits as $visit)
                <div class="card-flat p-4">
                    <div class="font-semibold text-xs text-gray-700 truncate mb-1">{{ $visit->property->title }}</div>
                    <div class="text-xs text-gray-400 mb-2">
                        {{ $visit->buyer->name }} · {{ $visit->getVisitTypeLabel() }}<br>
                        {{ $visit->preferred_date->format('d/m/Y H:i') }}
                    </div>
                    <form action="{{ route('visits.respond', $visit) }}" method="POST" class="flex gap-2">
                        @csrf
                        <input type="hidden" name="action" value="confirm">
                        <input type="hidden" name="confirmed_date" value="{{ $visit->preferred_date->format('Y-m-d\TH:i') }}">
                        <button type="submit" class="flex-1 bg-green-600 text-white text-xs py-1.5 rounded-lg hover:bg-green-700">Confirmer</button>
                    </form>
                </div>
                @empty
                <div class="card-flat p-4 text-center text-gray-400 text-xs">Aucune visite en attente</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
