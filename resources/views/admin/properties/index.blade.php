@extends('layouts.app')
@section('title', 'Gestion des biens')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="font-display text-2xl font-bold text-navy mb-6">Gestion des biens</h1>

    {{-- Status tabs --}}
    <div class="flex gap-2 mb-6">
        @foreach(['pending'=>'En attente','published'=>'Publiés','rejected'=>'Rejetés','suspended'=>'Suspendus'] as $s => $label)
        <a href="{{ route('admin.properties.index') }}?status={{ $s }}"
           class="px-4 py-2 rounded-lg text-sm font-medium transition-colors {{ $status === $s ? 'bg-navy text-white' : 'bg-white text-gray-600 hover:bg-gray-50 border border-gray-200' }}">
            {{ $label }}
        </a>
        @endforeach
    </div>

    <div class="card-flat overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-xs text-gray-400 uppercase tracking-wide">
                <tr>
                    <th class="px-4 py-3 text-left">Bien</th>
                    <th class="px-4 py-3 text-left">Vendeur</th>
                    <th class="px-4 py-3 text-left">Prix</th>
                    <th class="px-4 py-3 text-left">Score</th>
                    <th class="px-4 py-3 text-left">Soumis</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($properties as $property)
                <tr class="hover:bg-gray-50/50">
                    <td class="px-4 py-3">
                        <div class="font-semibold text-gray-800">{{ Str::limit($property->title, 40) }}</div>
                        <div class="text-xs text-gray-400">{{ $property->city }} · {{ $property->getPropertyTypeLabel() }}</div>
                    </td>
                    <td class="px-4 py-3">
                        <div class="text-gray-700">{{ $property->seller->name }}</div>
                        <div class="text-xs text-gray-400">{{ $property->seller->getSellerTypeLabel() }}</div>
                    </td>
                    <td class="px-4 py-3 font-semibold text-navy">{{ $property->formatted_price }}</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $property->getClarityBadgeClass() }}">
                            {{ $property->clarity_score }}/100
                        </span>
                    </td>
                    <td class="px-4 py-3 text-xs text-gray-400">{{ $property->created_at->format('d/m/Y') }}</td>
                    <td class="px-4 py-3 text-right">
                        <a href="{{ route('admin.properties.show', $property) }}" class="text-xs bg-navy text-white px-3 py-1.5 rounded-lg hover:bg-navy/90">Examiner</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-4 py-8 text-center text-gray-400">Aucun bien dans cette catégorie.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-4 py-3 border-t border-gray-100">{{ $properties->withQueryString()->links() }}</div>
    </div>
</div>
@endsection
