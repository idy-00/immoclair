@extends('layouts.app')
@section('title', 'Examiner: '.$property->title)

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('admin.properties.index') }}?status=pending" class="text-gray-400 hover:text-navy text-sm">← Retour</a>
        <h1 class="font-display text-xl font-bold text-navy">{{ $property->title }}</h1>
        <span class="px-2.5 py-0.5 text-xs rounded-full
            {{ $property->status === 'published' ? 'bg-green-100 text-green-700' :
               ($property->status === 'pending' ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-700') }}">
            {{ ucfirst($property->status) }}
        </span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-5">

            {{-- Property info --}}
            <div class="card-flat p-5">
                <h2 class="font-semibold text-gray-800 mb-3">Informations du bien</h2>
                <div class="grid grid-cols-2 gap-3 text-sm">
                    <div><span class="text-gray-400">Type :</span> {{ $property->getPropertyTypeLabel() }}</div>
                    <div><span class="text-gray-400">Vendeur :</span> {{ $property->seller->getSellerTypeLabel() }}</div>
                    <div><span class="text-gray-400">Prix :</span> {{ $property->formatted_price }}</div>
                    <div><span class="text-gray-400">Surface :</span> {{ $property->surface_area }}m²</div>
                    <div class="col-span-2"><span class="text-gray-400">Adresse :</span> {{ $property->address }}, {{ $property->city }}</div>
                </div>
                <p class="text-sm text-gray-600 mt-3 leading-relaxed">{{ $property->description }}</p>
            </div>

            {{-- Media --}}
            @if($property->media->isNotEmpty())
            <div class="card-flat p-5">
                <h2 class="font-semibold text-gray-800 mb-3">Photos ({{ $property->media->count() }})</h2>
                <div class="grid grid-cols-3 gap-2">
                    @foreach($property->media->take(6) as $media)
                        <img src="{{ asset('storage/'.$media->file_path) }}" class="h-24 w-full object-cover rounded-lg">
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Documents --}}
            <div class="card-flat p-5">
                <h2 class="font-semibold text-gray-800 mb-3">Documents soumis ({{ $property->documents->count() }})</h2>
                @forelse($property->documents as $doc)
                <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
                    <div>
                        <div class="text-sm font-medium text-gray-700">{{ $doc->getDocTypeLabel() }}</div>
                        <div class="text-xs text-gray-400">{{ $doc->original_name }}</div>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-xs px-2 py-0.5 rounded-full
                            {{ $doc->status === 'approved' ? 'bg-green-100 text-green-700' :
                               ($doc->status === 'pending' ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-700') }}">
                            {{ ucfirst($doc->status) }}
                        </span>
                        <a href="{{ route('documents.download', $doc) }}" target="_blank"
                           class="text-xs text-navy hover:underline">Télécharger</a>
                    </div>
                </div>
                @empty
                <p class="text-sm text-gray-400">Aucun document soumis.</p>
                @endforelse
            </div>

            {{-- Verification status --}}
            @if($property->verification)
            <div class="card-flat p-5">
                <h2 class="font-semibold text-gray-800 mb-2">Score de clarté actuel</h2>
                <div class="flex items-center gap-3">
                    <div class="h-3 flex-1 bg-gray-100 rounded-full overflow-hidden">
                        <div class="h-full rounded-full {{ $property->clarity_level === 'eleve' ? 'clarity-bar-fill-high' : ($property->clarity_level === 'moyen' ? 'clarity-bar-fill-medium' : 'clarity-bar-fill-low') }}"
                             style="width: {{ $property->clarity_score }}%"></div>
                    </div>
                    <span class="font-bold text-sm {{ $property->clarity_level === 'eleve' ? 'text-green-600' : ($property->clarity_level === 'moyen' ? 'text-amber-600' : 'text-red-600') }}">
                        {{ $property->clarity_score }}/100
                    </span>
                </div>
            </div>
            @endif
        </div>

        {{-- Actions sidebar --}}
        <div class="space-y-4">
            <div class="card-flat p-5">
                <h2 class="font-semibold text-gray-800 mb-3">Le vendeur</h2>
                <div class="flex items-center gap-2 mb-2">
                    <img src="{{ $property->seller->avatar_url }}" class="w-8 h-8 rounded-full">
                    <div>
                        <div class="text-sm font-semibold">{{ $property->seller->name }}</div>
                        <div class="text-xs text-gray-400">{{ $property->seller->getSellerTypeLabel() }}</div>
                    </div>
                </div>
                <div class="text-xs text-gray-500 space-y-1">
                    <div>{{ $property->seller->email }}</div>
                    <div>{{ $property->seller->phone }}</div>
                    @if($property->seller->company_name)<div>{{ $property->seller->company_name }}</div>@endif
                </div>
                <a href="{{ route('admin.users.show', $property->seller) }}" class="text-xs text-navy hover:underline mt-2 block">Voir profil complet →</a>
            </div>

            @if($property->status === 'pending')
            {{-- Approve --}}
            <form action="{{ route('admin.properties.approve', $property) }}" method="POST">
                @csrf
                <button type="submit" class="w-full bg-green-600 text-white py-3 rounded-xl font-semibold text-sm hover:bg-green-700 transition-colors"
                        onclick="return confirm('Publier ce bien ?')">
                    ✓ Approuver et publier
                </button>
            </form>

            {{-- Reject --}}
            <div x-data="{ open: false }">
                <button @click="open = !open" class="w-full bg-red-600 text-white py-3 rounded-xl font-semibold text-sm hover:bg-red-700 transition-colors">
                    ✕ Rejeter
                </button>
                <div x-show="open" x-transition class="mt-3">
                    <form action="{{ route('admin.properties.reject', $property) }}" method="POST">
                        @csrf
                        <textarea name="reason" required rows="3" class="input text-sm mb-2"
                                  placeholder="Raison du rejet (min. 10 caractères)…"></textarea>
                        <button type="submit" class="w-full bg-red-700 text-white py-2 rounded-lg text-sm hover:bg-red-800">Confirmer le rejet</button>
                    </form>
                </div>
            </div>
            @endif

            @if($property->status === 'published')
            <form action="{{ route('admin.properties.suspend', $property) }}" method="POST">
                @csrf
                <button type="submit" class="w-full bg-amber-600 text-white py-2.5 rounded-xl text-sm hover:bg-amber-700"
                        onclick="return confirm('Suspendre ce bien ?')">Suspendre</button>
            </form>
            @endif
        </div>
    </div>
</div>
@endsection
