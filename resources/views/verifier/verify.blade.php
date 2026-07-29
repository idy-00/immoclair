@extends('layouts.app')
@section('title', 'Vérifier: '.$property->title)

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('verifier.dashboard') }}" class="text-gray-400 hover:text-navy text-sm">← Retour</a>
        <h1 class="font-display text-xl font-bold text-navy">{{ $property->title }}</h1>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Left: property info + documents --}}
        <div class="space-y-4">
            <div class="card-flat p-5">
                <h2 class="font-semibold text-gray-800 mb-3">Informations du bien</h2>
                <div class="text-sm space-y-1.5">
                    <div><span class="text-gray-400">Vendeur :</span> {{ $property->seller->name }} ({{ $property->seller->getSellerTypeLabel() }})</div>
                    <div><span class="text-gray-400">Type :</span> {{ $property->getPropertyTypeLabel() }}</div>
                    <div><span class="text-gray-400">Adresse :</span> {{ $property->address }}, {{ $property->city }}</div>
                    <div><span class="text-gray-400">Prix :</span> {{ $property->formatted_price }}</div>
                </div>
                <p class="text-sm text-gray-600 mt-3 leading-relaxed">{{ Str::limit($property->description, 200) }}</p>
            </div>

            <div class="card-flat p-5">
                <h2 class="font-semibold text-gray-800 mb-3">Documents soumis ({{ $property->documents->count() }})</h2>
                @forelse($property->documents as $doc)
                <div class="flex items-center justify-between py-2.5 border-b border-gray-50 last:border-0">
                    <div>
                        <div class="text-sm font-medium text-gray-700">{{ $doc->getDocTypeLabel() }}</div>
                        <div class="text-xs text-gray-400">{{ $doc->original_name }}</div>
                    </div>
                    <a href="{{ route('documents.download', $doc) }}" target="_blank"
                       class="text-xs bg-navy text-white px-3 py-1.5 rounded-lg hover:bg-navy/90">Télécharger</a>
                </div>
                @empty
                <p class="text-sm text-gray-400">Aucun document soumis.</p>
                @endforelse
            </div>

            {{-- Photos --}}
            @if($property->media->isNotEmpty())
            <div class="card-flat p-5">
                <h2 class="font-semibold text-gray-800 mb-3">Photos ({{ $property->media->count() }})</h2>
                <div class="grid grid-cols-3 gap-2">
                    @foreach($property->media->take(9) as $media)
                        <a href="{{ asset('storage/'.$media->file_path) }}" target="_blank">
                            <img src="{{ asset('storage/'.$media->file_path) }}" class="h-20 w-full object-cover rounded-lg hover:opacity-80">
                        </a>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        {{-- Right: verification form --}}
        <div>
            <div class="card-flat p-5">
                <h2 class="font-semibold text-gray-800 mb-4">Grille de vérification</h2>

                <form action="{{ route('verifier.verify.update', $property) }}" method="POST" class="space-y-4">
                    @csrf

                    {{-- Criteria checkboxes --}}
                    <div class="space-y-2">
                        @foreach([
                            ['field'=>'has_titre_foncier','label'=>'Titre foncier présent et valide','weight'=>'25 pts'],
                            ['field'=>'has_owner_id','label'=>"Identité du propriétaire vérifiée",'weight'=>'15 pts'],
                            ['field'=>'has_cadastral_plan','label'=>'Plan cadastral disponible','weight'=>'10 pts'],
                            ['field'=>'has_valid_mandat','label'=>'Mandat de vente valide (si agence/mandataire)','weight'=>'10 pts'],
                            ['field'=>'has_no_mortgage','label'=>"Aucune hypothèque ou charge connue",'weight'=>'10 pts'],
                            ['field'=>'seller_identity_verified','label'=>'Identité du vendeur vérifiée','weight'=>'10 pts'],
                            ['field'=>'no_dispute_found','label'=>"Aucun litige ou contestation connu",'weight'=>'10 pts'],
                            ['field'=>'docs_consistent','label'=>"Cohérence entre les documents",'weight'=>'5 pts'],
                            ['field'=>'location_verified','label'=>'Localisation confirmée','weight'=>'3 pts'],
                            ['field'=>'has_building_permit','label'=>'Permis de construire (si applicable)','weight'=>'2 pts'],
                        ] as $criterion)
                        <label class="flex items-start gap-3 cursor-pointer p-2.5 rounded-lg hover:bg-gray-50 group">
                            <input type="checkbox" name="{{ $criterion['field'] }}" value="1"
                                   {{ $verification->{$criterion['field']} ? 'checked' : '' }}
                                   class="mt-0.5 rounded text-green-600 focus:ring-green-500">
                            <div class="flex-1">
                                <span class="text-sm text-gray-700 group-hover:text-gray-900">{{ $criterion['label'] }}</span>
                            </div>
                            <span class="text-xs text-gray-300 font-mono shrink-0">{{ $criterion['weight'] }}</span>
                        </label>
                        @endforeach
                    </div>

                    <div>
                        <label class="label">Résumé (visible par l'acheteur)</label>
                        <textarea name="summary" rows="3" class="input text-sm"
                                  placeholder="Synthèse du dossier pour l'acheteur…">{{ $verification->summary }}</textarea>
                    </div>

                    <div>
                        <label class="label">Notes internes (non visibles par les parties)</label>
                        <textarea name="internal_notes" rows="2" class="input text-sm"
                                  placeholder="Observations, doutes, actions requises…">{{ $verification->internal_notes }}</textarea>
                    </div>

                    <div>
                        <label class="label">Compléments demandés (un par ligne)</label>
                        <textarea name="complement_requests" rows="3" class="input text-sm"
                                  placeholder="Ex: Fournir l'original du titre foncier&#10;Fournir mandat signé">{{ $verification->complement_requests ? implode("\n", $verification->complement_requests) : '' }}</textarea>
                    </div>

                    <div>
                        <label class="label">Décision *</label>
                        <select name="status" required class="input">
                            <option value="pending" {{ $verification->status === 'pending' ? 'selected' : '' }}>En attente</option>
                            <option value="in_progress" {{ $verification->status === 'in_progress' ? 'selected' : '' }}>En cours</option>
                            <option value="approved" {{ $verification->status === 'approved' ? 'selected' : '' }}>Approuvé</option>
                            <option value="rejected" {{ $verification->status === 'rejected' ? 'selected' : '' }}>Rejeté</option>
                            <option value="complement_needed" {{ $verification->status === 'complement_needed' ? 'selected' : '' }}>Compléments requis</option>
                        </select>
                    </div>

                    @if($verification->score)
                    <div class="bg-gray-50 rounded-lg p-3 text-center">
                        <div class="text-sm text-gray-500 mb-1">Score actuel</div>
                        <div class="text-2xl font-bold {{ $verification->level === 'eleve' ? 'text-green-600' : ($verification->level === 'moyen' ? 'text-amber-600' : 'text-red-600') }}">
                            {{ $verification->score }}/100
                        </div>
                        <div class="text-xs text-gray-400 mt-0.5">{{ $verification->level === 'eleve' ? 'Élevé' : ($verification->level === 'moyen' ? 'Moyen' : 'Faible') }}</div>
                    </div>
                    @endif

                    <button type="submit" class="btn-primary w-full py-3 text-center">Enregistrer la vérification</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
