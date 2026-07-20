@extends('layouts.app')
@section('title', 'Publier un bien')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="font-display text-2xl font-bold text-navy mb-6">Publier un nouveau bien</h1>

    <form method="POST" action="{{ route('seller.properties.store') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf

        {{-- Basic info --}}
        <div class="card-flat p-6 space-y-4">
            <h2 class="font-semibold text-gray-800 border-b border-gray-100 pb-2">Informations générales</h2>
            <div>
                <label class="label">Titre de l'annonce *</label>
                <input type="text" name="title" value="{{ old('title') }}" required class="input"
                       placeholder="Ex: Villa 4 chambres avec piscine - Almadies">
                @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="label">Type de bien *</label>
                    <select name="property_type" required class="input">
                        <option value="">Choisir…</option>
                        @foreach(['terrain'=>'Terrain','parcelle_viabilisee'=>'Parcelle viabilisée','maison'=>'Maison','villa'=>'Villa','appartement'=>'Appartement','logement_social'=>'Logement social','bien_construction'=>'Bien en construction','bureau'=>'Bureau','local_commercial'=>'Local commercial','entrepot'=>'Entrepôt','programme_immobilier'=>'Programme immobilier','bien_sensible'=>'Bien sensible'] as $v => $l)
                            <option value="{{ $v }}" {{ old('property_type')===$v?'selected':'' }}>{{ $l }}</option>
                        @endforeach
                    </select>
                    @error('property_type') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="label">Surface (m²)</label>
                    <input type="number" name="surface_area" value="{{ old('surface_area') }}" class="input" placeholder="Ex: 150">
                </div>
            </div>
            <div>
                <label class="label">Description *</label>
                <textarea name="description" rows="5" required class="input"
                          placeholder="Décrivez le bien en détail : caractéristiques, état, environnement, accès… (min. 50 caractères)">{{ old('description') }}</textarea>
                @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        {{-- Price --}}
        <div class="card-flat p-6 space-y-4">
            <h2 class="font-semibold text-gray-800 border-b border-gray-100 pb-2">Prix et paiement</h2>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="label">Prix total (FCFA) *</label>
                    <input type="number" name="price" value="{{ old('price') }}" required class="input" placeholder="Ex: 25000000">
                    @error('price') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="label">Avance demandée (FCFA)</label>
                    <input type="number" name="advance_required" value="{{ old('advance_required') }}" class="input" placeholder="Optionnel">
                </div>
            </div>
            <div>
                <label class="label">Modalités de paiement *</label>
                <select name="payment_terms" required class="input">
                    <option value="negociable" {{ old('payment_terms')==='negociable'?'selected':'' }}>Négociable</option>
                    <option value="comptant" {{ old('payment_terms')==='comptant'?'selected':'' }}>Comptant uniquement</option>
                    <option value="echelonne" {{ old('payment_terms')==='echelonne'?'selected':'' }}>Échelonné possible</option>
                </select>
            </div>
        </div>

        {{-- Location --}}
        <div class="card-flat p-6 space-y-4">
            <h2 class="font-semibold text-gray-800 border-b border-gray-100 pb-2">Localisation</h2>
            <div>
                <label class="label">Adresse *</label>
                <input type="text" name="address" value="{{ old('address') }}" required class="input"
                       placeholder="Ex: Rue des Almadies, Villa 12">
                @error('address') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="label">Ville *</label>
                    <input type="text" name="city" value="{{ old('city', 'Dakar') }}" required class="input">
                    @error('city') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="label">Quartier</label>
                    <input type="text" name="district" value="{{ old('district') }}" class="input" placeholder="Ex: Almadies">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="label">Latitude (optionnel)</label>
                    <input type="number" step="any" name="latitude" value="{{ old('latitude') }}" class="input" placeholder="14.6928">
                </div>
                <div>
                    <label class="label">Longitude (optionnel)</label>
                    <input type="number" step="any" name="longitude" value="{{ old('longitude') }}" class="input" placeholder="-17.4467">
                </div>
            </div>
        </div>

        {{-- Photos --}}
        <div class="card-flat p-6 space-y-3">
            <h2 class="font-semibold text-gray-800 border-b border-gray-100 pb-2">Photos du bien</h2>
            <p class="text-xs text-gray-400">La première photo sera la photo principale. Max 5 Mo par photo. Formats : JPG, PNG.</p>
            <input type="file" name="photos[]" multiple accept="image/*" class="input text-sm py-2">
            @error('photos.*') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Documents --}}
        <div class="card-flat p-6 space-y-4">
            <h2 class="font-semibold text-gray-800 border-b border-gray-100 pb-2">Documents justificatifs</h2>
            <p class="text-xs text-gray-400">Les documents sensibles sont strictement confidentiels et accessibles uniquement aux vérificateurs ImmoClair. Max 10 Mo.</p>
            <div id="doc-list" class="space-y-3">
                <div class="flex gap-3 items-start doc-row">
                    <select name="doc_types[]" class="input text-sm w-48 shrink-0">
                        @foreach(['titre_foncier'=>'Titre foncier','nicad'=>'NICAD','plan_cadastral'=>'Plan cadastral','mandat_vente'=>'Mandat de vente','piece_identite_proprietaire'=>"Pièce d'identité propriétaire",'certificat_heredite'=>"Certificat d'hérédité",'autorisation_construire'=>'Autorisation construire','other'=>'Autre'] as $v=>$l)
                            <option value="{{ $v }}">{{ $l }}</option>
                        @endforeach
                    </select>
                    <input type="file" name="documents[]" accept=".pdf,.jpg,.jpeg,.png" class="input text-sm flex-1 py-2">
                </div>
            </div>
            <button type="button" id="add-doc" class="text-xs text-navy hover:underline">+ Ajouter un document</button>
        </div>

        <div class="alert-info">
            ℹ️ Votre bien sera soumis à validation par notre équipe avant publication. Vous serez notifié par email de la décision.
        </div>

        <div class="flex gap-3">
            <button type="submit" class="btn-primary px-8">Soumettre pour validation</button>
            <a href="{{ route('seller.dashboard') }}" class="btn-outline">Annuler</a>
        </div>
    </form>
</div>

@push('scripts')
<script>
document.getElementById('add-doc').addEventListener('click', function() {
    const row = document.querySelector('.doc-row').cloneNode(true);
    row.querySelector('input[type=file]').value = '';
    document.getElementById('doc-list').appendChild(row);
});
</script>
@endpush
@endsection
