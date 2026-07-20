@extends('layouts.app')
@section('title', 'Mes biens')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="font-display text-2xl font-bold text-navy">Mes annonces</h1>
        <a href="{{ route('seller.properties.create') }}" class="btn-primary">+ Nouveau bien</a>
    </div>

    <div class="card-flat overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-xs text-gray-400 uppercase tracking-wide">
                <tr>
                    <th class="px-4 py-3 text-left">Bien</th>
                    <th class="px-4 py-3 text-left">Prix</th>
                    <th class="px-4 py-3 text-left">Score</th>
                    <th class="px-4 py-3 text-left">Statut</th>
                    <th class="px-4 py-3 text-left">Vues</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($properties as $property)
                <tr class="hover:bg-gray-50/50">
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3">
                            @if($property->coverPhoto)
                                <img src="{{ asset('storage/'.$property->coverPhoto->file_path) }}" class="w-12 h-9 rounded-lg object-cover shrink-0">
                            @else
                                <div class="w-12 h-9 bg-gray-100 rounded-lg shrink-0"></div>
                            @endif
                            <div>
                                <div class="font-semibold text-gray-800">{{ Str::limit($property->title, 35) }}</div>
                                <div class="text-xs text-gray-400">{{ $property->city }} · {{ $property->getPropertyTypeLabel() }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-3 font-semibold text-navy text-sm">{{ $property->formatted_price }}</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-0.5 rounded-full text-xs {{ $property->getClarityBadgeClass() }}">{{ $property->clarity_score }}/100</span>
                    </td>
                    <td class="px-4 py-3">
                        <span class="text-xs px-2 py-1 rounded-full
                            {{ $property->status === 'published' ? 'bg-green-100 text-green-700' :
                               ($property->status === 'pending' ? 'bg-amber-100 text-amber-700' :
                               ($property->status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-500')) }}">
                            {{ ucfirst($property->status) }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-gray-500">{{ $property->views_count }}</td>
                    <td class="px-4 py-3 text-right">
                        <a href="{{ route('seller.properties.show', $property) }}" class="text-xs text-navy hover:underline">Détails →</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-4 py-10 text-center text-gray-400">
                    <div class="text-3xl mb-2">🏠</div>
                    Aucun bien. <a href="{{ route('seller.properties.create') }}" class="text-navy underline">Publier maintenant →</a>
                </td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-4 py-3 border-t border-gray-100">{{ $properties->links() }}</div>
    </div>
</div>
@endsection
