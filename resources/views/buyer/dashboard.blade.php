@extends('layouts.app')
@section('title', 'Mon espace acheteur')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="font-display text-2xl font-bold text-navy">Mon espace acheteur</h1>
            <p class="text-gray-500 text-sm mt-0.5">Bienvenue, {{ auth()->user()->name }}</p>
        </div>
        <a href="{{ route('properties.index') }}" class="btn-primary text-sm">Explorer les biens →</a>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-8">
        @foreach([
            ['label'=>'Favoris','value'=>$stats['favorites'],'color'=>'text-red-500','icon'=>'❤️'],
            ['label'=>'Visites en attente','value'=>$stats['visits_pending'],'color'=>'text-amber-600','icon'=>'⏳'],
            ['label'=>'Visites confirmées','value'=>$stats['visits_confirmed'],'color'=>'text-green-600','icon'=>'✅'],
            ['label'=>'Réservations','value'=>$stats['reservations'],'color'=>'text-navy','icon'=>'📋'],
            ['label'=>'Signalements','value'=>$stats['reports'],'color'=>'text-gray-500','icon'=>'🚨'],
        ] as $stat)
        <div class="card-flat p-4 text-center">
            <div class="text-lg mb-1">{{ $stat['icon'] }}</div>
            <div class="text-2xl font-bold {{ $stat['color'] }}">{{ $stat['value'] }}</div>
            <div class="text-xs text-gray-400 mt-0.5">{{ $stat['label'] }}</div>
        </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Recent visits --}}
        <div>
            <h2 class="font-semibold text-gray-800 mb-3">Mes demandes de visite</h2>
            <div class="space-y-2">
                @forelse($recentVisits as $visit)
                <div class="card-flat p-4 flex items-center gap-3">
                    <div class="flex-1 min-w-0">
                        <div class="font-semibold text-sm text-gray-800 truncate">{{ $visit->property->title ?? 'Bien supprimé' }}</div>
                        <div class="text-xs text-gray-400">
                            {{ $visit->getVisitTypeLabel() }} · {{ $visit->preferred_date->format('d/m/Y') }}
                        </div>
                    </div>
                    <span class="text-xs px-2 py-1 rounded-full shrink-0
                        {{ $visit->status === 'confirmed' ? 'bg-green-100 text-green-700' :
                           ($visit->status === 'pending' ? 'bg-amber-100 text-amber-700' :
                           'bg-red-100 text-red-700') }}">
                        {{ $visit->status === 'confirmed' ? 'Confirmée' : ($visit->status === 'pending' ? 'En attente' : 'Refusée') }}
                    </span>
                </div>
                @empty
                <div class="card-flat p-6 text-center text-gray-400 text-sm">
                    Aucune demande de visite pour le moment.
                </div>
                @endforelse
            </div>
        </div>

        {{-- Recent reservations --}}
        <div>
            <h2 class="font-semibold text-gray-800 mb-3">Mes réservations</h2>
            <div class="space-y-2">
                @forelse($recentReservations as $reservation)
                <div class="card-flat p-4 flex items-center gap-3">
                    <div class="flex-1 min-w-0">
                        <div class="font-semibold text-sm text-gray-800 truncate">{{ $reservation->property->title ?? 'Bien supprimé' }}</div>
                        <div class="text-xs text-gray-400">
                            {{ number_format($reservation->advance_amount, 0, ',', ' ') }} FCFA · {{ $reservation->created_at->format('d/m/Y') }}
                        </div>
                    </div>
                    <span class="text-xs px-2 py-1 rounded-full shrink-0
                        {{ $reservation->status === 'admin_validated' || $reservation->status === 'completed' ? 'bg-green-100 text-green-700' :
                           ($reservation->status === 'pending' || $reservation->status === 'seller_approved' ? 'bg-amber-100 text-amber-700' :
                           'bg-red-100 text-red-700') }}">
                        {{ $reservation->getStatusLabel() }}
                    </span>
                </div>
                @empty
                <div class="card-flat p-6 text-center text-gray-400 text-sm">
                    Aucune réservation pour le moment.
                </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Quick links --}}
    <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-4">
        <a href="{{ route('buyer.favorites') }}" class="card-flat p-5 text-center hover:border-red-300 border-2 border-transparent transition-colors">
            <div class="text-2xl mb-2">❤️</div>
            <div class="font-semibold text-sm text-gray-700">Mes favoris</div>
            <div class="text-xs text-gray-400 mt-1">Retrouver mes biens sauvegardés</div>
        </a>
        <a href="{{ route('notifications.index') }}" class="card-flat p-5 text-center hover:border-navy border-2 border-transparent transition-colors">
            <div class="text-2xl mb-2">🔔</div>
            <div class="font-semibold text-sm text-gray-700">Notifications</div>
            <div class="text-xs text-gray-400 mt-1">{{ auth()->user()->unreadNotificationsCount() }} non lue(s)</div>
        </a>
        <a href="{{ route('properties.index') }}" class="card-flat p-5 text-center hover:border-green-300 border-2 border-transparent transition-colors">
            <div class="text-2xl mb-2">🔍</div>
            <div class="font-semibold text-sm text-gray-700">Rechercher</div>
            <div class="text-xs text-gray-400 mt-1">Explorer les biens disponibles</div>
        </a>
    </div>
</div>
@endsection
