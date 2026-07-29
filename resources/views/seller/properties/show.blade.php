@extends('layouts.app')
@section('title', $property->title)

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('seller.properties.index') }}" class="text-gray-400 hover:text-navy text-sm">← Mes biens</a>
        <h1 class="font-display text-xl font-bold text-navy">{{ $property->title }}</h1>
        <span class="px-2.5 py-0.5 text-xs rounded-full {{ $property->status === 'published' ? 'bg-green-100 text-green-700' : ($property->status === 'pending' ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-700') }}">
            {{ ucfirst($property->status) }}
        </span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-4">

            {{-- Rejection reason --}}
            @if($property->status === 'rejected' && $property->rejection_reason)
            <div class="alert-error">
                <strong>Raison du rejet :</strong> {{ $property->rejection_reason }}
            </div>
            @endif

            {{-- Clarity score --}}
            <div class="card-flat p-5">
                <div class="flex items-center justify-between mb-3">
                    <h2 class="font-semibold text-gray-800">Score de clarté</h2>
                    <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $property->getClarityBadgeClass() }}">
                        {{ $property->clarity_score }}/100 — {{ $property->getClarityLevelLabel() }}
                    </span>
                </div>
                <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                    <div class="h-full rounded-full {{ $property->clarity_level === 'eleve' ? 'clarity-bar-fill-high' : ($property->clarity_level === 'moyen' ? 'clarity-bar-fill-medium' : 'clarity-bar-fill-low') }}"
                         style="width: {{ $property->clarity_score }}%"></div>
                </div>
                @if($property->verification && $property->verification->complement_requests)
                <div class="alert-warning mt-3">
                    <strong>Compléments demandés :</strong>
                    <ul class="list-disc list-inside mt-1 text-xs">
                        @foreach($property->verification->complement_requests as $req)
                            <li>{{ $req }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif
            </div>

            {{-- Documents --}}
            <div class="card-flat p-5">
                <div class="flex items-center justify-between mb-3">
                    <h2 class="font-semibold text-gray-800">Documents ({{ $property->documents->count() }})</h2>
                </div>
                @forelse($property->documents as $doc)
                <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
                    <div>
                        <div class="text-sm font-medium text-gray-700">{{ $doc->getDocTypeLabel() }}</div>
                        <div class="text-xs text-gray-400">{{ $doc->original_name }}</div>
                    </div>
                    <span class="text-xs px-2 py-0.5 rounded-full {{ $doc->status === 'approved' ? 'bg-green-100 text-green-700' : ($doc->status === 'pending' ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-700') }}">
                        {{ $doc->status }}
                    </span>
                </div>
                @empty
                <p class="text-sm text-gray-400">Aucun document soumis.</p>
                @endforelse

                {{-- Add document --}}
                <div class="mt-4 pt-4 border-t border-gray-100" x-data="{ open: false }">
                    <button @click="open = !open" class="text-xs text-navy hover:underline">+ Ajouter un document</button>
                    <div x-show="open" x-transition class="mt-3">
                        <form action="{{ route('seller.properties.document', $property) }}" method="POST" enctype="multipart/form-data" class="flex gap-2 items-end">
                            @csrf
                            <div class="flex-1">
                                <select name="doc_type" class="input text-xs mb-2">
                                    @foreach(['titre_foncier'=>'Titre foncier','nicad'=>'NICAD','plan_cadastral'=>'Plan cadastral','mandat_vente'=>'Mandat de vente','mandat_gestion_locative'=>'Mandat gestion locative','piece_identite_proprietaire'=>"PI Propriétaire",'other'=>'Autre'] as $v=>$l)
                                        <option value="{{ $v }}">{{ $l }}</option>
                                    @endforeach
                                </select>
                                <input type="file" name="document" required class="input text-xs py-1.5">
                            </div>
                            <button type="submit" class="btn-primary text-xs py-2 shrink-0">Envoyer</button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Visit requests --}}
            @if($property->visitRequests->isNotEmpty())
            <div class="card-flat p-5">
                <h2 class="font-semibold text-gray-800 mb-3">Demandes de visite</h2>
                @foreach($property->visitRequests as $visit)
                <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
                    <div>
                        <div class="text-sm font-medium text-gray-700">{{ $visit->buyer->name }}</div>
                        <div class="text-xs text-gray-400">{{ $visit->getVisitTypeLabel() }} · {{ $visit->preferred_date->format('d/m/Y H:i') }}</div>
                    </div>
                    <span class="text-xs px-2 py-0.5 rounded-full bg-{{ $visit->status === 'confirmed' ? 'green' : ($visit->status === 'pending' ? 'amber' : 'gray') }}-100 text-{{ $visit->status === 'confirmed' ? 'green' : ($visit->status === 'pending' ? 'amber' : 'gray') }}-700">
                        {{ $visit->status }}
                    </span>
                </div>
                @endforeach
            </div>
            @endif
        </div>

        <div>
            @if($property->status === 'published')
            <a href="{{ route('properties.show', $property->slug) }}" class="btn-outline w-full text-center block mb-3 text-sm">Voir l'annonce publique →</a>
            @endif
            @if(in_array($property->status, ['draft','rejected']))
            <a href="{{ route('seller.properties.edit', $property) }}" class="btn-primary w-full text-center block mb-3 text-sm">Modifier</a>
            @endif
        </div>
    </div>
</div>
@endsection
