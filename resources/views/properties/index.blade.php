@extends('layouts.app')
@section('title', 'Rechercher un bien')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <div class="mb-6">
        @php
            $pageTitle = match($filters['transaction_type'] ?? '') {
                'location' => 'Biens à louer',
                'vente' => 'Biens à vendre',
                default => 'Rechercher un bien',
            };
        @endphp
        <h1 class="font-display text-2xl font-bold mb-1" style="color:#1C1C1E">{{ $pageTitle }}</h1>
        <p class="text-sm" style="color:#8A7968">
            {{ $properties->total() }} bien{{ $properties->total() !== 1 ? 's' : '' }} trouvé{{ $properties->total() !== 1 ? 's' : '' }}
            @if(!empty(array_filter($filters)))
                <a href="{{ route('properties.index') }}" class="ml-2 text-xs underline hover:no-underline" style="color:#B5622A">Réinitialiser les filtres</a>
            @endif
        </p>
    </div>

    <div class="flex flex-col lg:flex-row gap-6 items-start">

        {{-- SIDEBAR --}}
        <aside class="w-full lg:w-72 shrink-0">
            <div class="lg:hidden mb-3" x-data="{open: false}">
                <button @click="open = !open"
                        class="w-full flex items-center justify-between rounded-xl px-4 py-3 text-sm font-semibold"
                        style="background:#FEFCF8; border:1px solid #E8E0D4; color:#1C1C1E">
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z"/>
                        </svg>
                        Filtres
                        @if(!empty(array_filter($filters)))
                            <span class="ml-1 px-1.5 py-0.5 text-xs text-white rounded-full" style="background:#B5622A">
                                {{ count(array_filter($filters)) }}
                            </span>
                        @endif
                    </span>
                    <svg class="w-4 h-4 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="color:#8A7968">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div x-show="open" x-transition class="mt-2">
                    @include('components.filter-sidebar', ['filters' => $filters, 'cities' => $cities])
                </div>
            </div>

            <div class="hidden lg:block sticky top-20">
                @include('components.filter-sidebar', ['filters' => $filters, 'cities' => $cities])
            </div>
        </aside>

        {{-- RESULTS --}}
        <div class="flex-1 min-w-0">

            {{-- Sort bar --}}
            @php
                $isRental = ($filters['transaction_type'] ?? '') === 'location';
                $sortLabels = [
                    'recent' => 'Plus récents',
                    'clarity' => 'Meilleur score',
                    'price_asc' => $isRental ? 'Loyer ↑' : 'Prix ↑',
                    'price_desc' => $isRental ? 'Loyer ↓' : 'Prix ↓',
                ];
            @endphp
            <div class="flex items-center justify-between mb-5">
                <div class="flex gap-2 flex-wrap">
                    @foreach($sortLabels as $val => $lbl)
                    <a href="{{ route('properties.index', array_merge($filters, ['sort'=>$val])) }}"
                       class="px-3 py-1.5 rounded-full text-xs font-medium transition-all"
                       style="{{ ($filters['sort'] ?? 'recent') === $val
                           ? 'background:#1C1C1E; color:white;'
                           : 'background:#FEFCF8; border:1px solid #E8E0D4; color:#1C1C1E;' }}">
                        {{ $lbl }}
                    </a>
                    @endforeach
                </div>
                <span class="text-xs hidden sm:block" style="color:#8A7968">{{ $properties->total() }} résultat{{ $properties->total() !== 1 ? 's' : '' }}</span>
            </div>

            @if($properties->isEmpty())
                <div class="rounded-2xl p-16 text-center" style="background:#FEFCF8; border:1px solid #E8E0D4">
                    <div class="flex justify-center mb-4">
                        <svg class="w-12 h-12" style="color:#D4C9B8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <div class="font-semibold text-lg mb-2" style="color:#1C1C1E">Aucun bien trouvé</div>
                    <p class="text-sm mb-6" style="color:#8A7968">Essayez de modifier vos critères de recherche.</p>
                    <a href="{{ route('properties.index') }}"
                       class="inline-flex px-6 py-2.5 rounded-xl text-sm font-semibold text-white transition-opacity hover:opacity-90"
                       style="background:#1C1C1E">
                        Voir tous les biens
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
                    @foreach($properties as $property)
                        @include('components.property-card', ['property' => $property])
                    @endforeach
                </div>
                <div class="mt-10">
                    {{ $properties->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
