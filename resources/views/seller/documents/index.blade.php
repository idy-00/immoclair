@extends('layouts.app')
@section('title', 'Mes documents')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="font-display text-2xl font-bold text-navy">Mes documents d'identité</h1>
            <p class="text-gray-500 text-sm mt-0.5">Soumettez vos pièces justificatives pour valider votre compte vendeur.</p>
        </div>
        @if(auth()->user()->status === 'verified')
            <span class="bg-green-100 text-green-700 text-xs px-3 py-1.5 rounded-full font-medium">Compte vérifié ✓</span>
        @else
            <span class="bg-amber-100 text-amber-700 text-xs px-3 py-1.5 rounded-full font-medium">En attente de validation</span>
        @endif
    </div>

    {{-- Upload form --}}
    <div class="card-flat p-6 mb-6">
        <h2 class="font-semibold text-gray-800 mb-4">Soumettre un nouveau document</h2>
        <form action="{{ route('seller.documents.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
            @csrf
            <div>
                <label for="doc_type" class="block text-xs font-medium text-gray-600 mb-1">Type de document</label>
                <select name="doc_type" id="doc_type" required class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm focus:ring-2 focus:ring-navy/20 focus:border-navy">
                    <option value="">Choisir...</option>
                    <option value="id_card">Carte d'identité</option>
                    <option value="passport">Passeport</option>
                    <option value="driving_license">Permis de conduire</option>
                    <option value="registre_commerce">Registre de commerce</option>
                    <option value="ninea">NINEA</option>
                    <option value="mandat_vente">Mandat de vente</option>
                    <option value="procuration">Procuration</option>
                    <option value="certificat_heredite">Certificat d'hérédité</option>
                    <option value="acte_notoriete">Acte de notoriété</option>
                </select>
                @error('doc_type') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
            </div>
            <div>
                <label for="document" class="block text-xs font-medium text-gray-600 mb-1">Fichier (PDF, JPG, PNG — max 5 Mo)</label>
                <input type="file" name="document" id="document" required accept=".pdf,.jpg,.jpeg,.png"
                    class="w-full rounded-lg border border-gray-200 px-3 py-1.5 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-navy/10 file:px-3 file:py-1.5 file:text-xs file:font-medium file:text-navy">
                @error('document') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
            </div>
            <div>
                <button type="submit" class="btn-primary w-full text-sm">Soumettre</button>
            </div>
        </form>
    </div>

    {{-- Documents list --}}
    <div>
        <h2 class="font-semibold text-gray-800 mb-3">Documents soumis</h2>
        @if($documents->count() > 0)
        <div class="space-y-2">
            @foreach($documents as $document)
            <div class="card-flat p-4 flex items-center gap-4">
                <div class="shrink-0 w-10 h-10 rounded-lg flex items-center justify-center
                    {{ $document->status === 'approved' ? 'bg-green-100' :
                       ($document->status === 'pending' ? 'bg-amber-100' : 'bg-red-100') }}">
                    @if($document->status === 'approved')
                        <svg class="w-5 h-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    @elseif($document->status === 'pending')
                        <svg class="w-5 h-5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    @else
                        <svg class="w-5 h-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    @endif
                </div>
                <div class="flex-1 min-w-0">
                    <div class="font-semibold text-sm text-gray-800">{{ $document->getDocTypeLabel() }}</div>
                    <div class="text-xs text-gray-400">{{ $document->original_name }} · {{ $document->created_at->format('d/m/Y') }}</div>
                    @if($document->status === 'rejected' && $document->rejection_reason)
                        <div class="text-xs text-red-500 mt-0.5">Motif : {{ $document->rejection_reason }}</div>
                    @endif
                </div>
                <div class="shrink-0 flex items-center gap-2">
                    <span class="text-xs px-2 py-1 rounded-full
                        {{ $document->status === 'approved' ? 'bg-green-100 text-green-700' :
                           ($document->status === 'pending' ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-700') }}">
                        {{ $document->status === 'approved' ? 'Approuvé' : ($document->status === 'pending' ? 'En attente' : 'Rejeté') }}
                    </span>
                    @if($document->status !== 'approved')
                    <form action="{{ route('seller.documents.destroy', $document) }}" method="POST" onsubmit="return confirm('Supprimer ce document ?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-400 hover:text-red-600 transition-colors" title="Supprimer">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </form>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="card-flat p-8 text-center text-gray-400">
            <div class="text-3xl mb-2">📄</div>
            <p class="text-sm">Aucun document soumis. Utilisez le formulaire ci-dessus pour envoyer vos pièces justificatives.</p>
        </div>
        @endif
    </div>

    {{-- Info box --}}
    <div class="mt-6 p-4 rounded-xl text-sm" style="background:#F7F4EF; border:1px solid #E8E0D4;">
        <div class="font-semibold text-gray-700 mb-1">Documents requis selon votre profil :</div>
        <ul class="text-gray-500 text-xs space-y-1 ml-3 list-disc">
            <li><strong>Tous les vendeurs :</strong> Pièce d'identité (CNI, passeport ou permis)</li>
            <li><strong>Agences / Promoteurs :</strong> Registre de commerce + NINEA</li>
            <li><strong>Mandataires :</strong> Mandat de vente ou procuration</li>
            <li><strong>Héritiers :</strong> Certificat d'hérédité ou acte de notoriété</li>
        </ul>
    </div>
</div>
@endsection
