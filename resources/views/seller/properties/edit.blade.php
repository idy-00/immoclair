@extends('layouts.app')
@section('title', 'Modifier: '.$property->title)

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="font-display text-2xl font-bold text-navy mb-6">Modifier l'annonce</h1>

    <form method="POST" action="{{ route('seller.properties.update', $property) }}" class="space-y-6">
        @csrf @method('PUT')

        <div class="card-flat p-6 space-y-4">
            <div>
                <label class="label">Titre *</label>
                <input type="text" name="title" value="{{ old('title', $property->title) }}" required class="input">
                @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label">Description *</label>
                <textarea name="description" rows="5" required class="input">{{ old('description', $property->description) }}</textarea>
                @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="label">Prix (FCFA) *</label>
                    <input type="number" name="price" value="{{ old('price', $property->price) }}" required class="input">
                </div>
                <div>
                    <label class="label">Avance (FCFA)</label>
                    <input type="number" name="advance_required" value="{{ old('advance_required', $property->advance_required) }}" class="input">
                </div>
            </div>
            <div>
                <label class="label">Modalités</label>
                <select name="payment_terms" class="input">
                    @foreach(['negociable'=>'Négociable','comptant'=>'Comptant','echelonne'=>'Échelonné'] as $v=>$l)
                        <option value="{{ $v }}" {{ old('payment_terms',$property->payment_terms)===$v?'selected':'' }}>{{ $l }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="label">Surface (m²)</label>
                    <input type="number" step="any" name="surface_area" value="{{ old('surface_area', $property->surface_area) }}" class="input">
                </div>
                <div>
                    <label class="label">Ville *</label>
                    <input type="text" name="city" value="{{ old('city', $property->city) }}" required class="input">
                </div>
            </div>
            <div>
                <label class="label">Adresse *</label>
                <input type="text" name="address" value="{{ old('address', $property->address) }}" required class="input">
            </div>
            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="label">Quartier</label>
                    <input type="text" name="district" value="{{ old('district', $property->district) }}" class="input">
                </div>
                <div>
                    <label class="label">Latitude</label>
                    <input type="number" step="any" name="latitude" value="{{ old('latitude', $property->latitude) }}" class="input">
                </div>
                <div>
                    <label class="label">Longitude</label>
                    <input type="number" step="any" name="longitude" value="{{ old('longitude', $property->longitude) }}" class="input">
                </div>
            </div>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="btn-primary px-8">Enregistrer</button>
            <a href="{{ route('seller.properties.show', $property) }}" class="btn-outline">Annuler</a>
        </div>
    </form>
</div>
@endsection
