@extends('layouts.app')
@section('title', $user->name)

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('admin.users.index') }}" class="text-gray-400 hover:text-navy text-sm">← Utilisateurs</a>
        <h1 class="font-display text-xl font-bold text-navy">{{ $user->name }}</h1>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="space-y-4">
            <div class="card-flat p-5 text-center">
                <img src="{{ $user->avatar_url }}" class="w-16 h-16 rounded-full mx-auto mb-3">
                <div class="font-semibold text-gray-800">{{ $user->name }}</div>
                <div class="text-xs text-gray-400 mb-2">{{ $user->getRoleLabel() }}{{ $user->seller_type ? ' · '.$user->getSellerTypeLabel() : '' }}</div>
                <span class="px-3 py-1 rounded-full text-xs font-semibold
                    {{ $user->status === 'verified' ? 'bg-green-100 text-green-700' :
                       ($user->status === 'pending' ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-700') }}">
                    {{ $user->status }}
                </span>
            </div>

            <div class="card-flat p-4 text-sm space-y-2">
                <div class="flex justify-between"><span class="text-gray-400">Email</span><span>{{ $user->email }}</span></div>
                <div class="flex justify-between"><span class="text-gray-400">Téléphone</span><span>{{ $user->phone }}</span></div>
                @if($user->city)<div class="flex justify-between"><span class="text-gray-400">Ville</span><span>{{ $user->city }}</span></div>@endif
                @if($user->company_name)<div class="flex justify-between"><span class="text-gray-400">Société</span><span>{{ $user->company_name }}</span></div>@endif
                <div class="flex justify-between"><span class="text-gray-400">Inscrit le</span><span>{{ $user->created_at->format('d/m/Y') }}</span></div>
            </div>

            @if($user->status === 'pending')
            <form action="{{ route('admin.users.verify', $user) }}" method="POST">
                @csrf
                <button type="submit" class="w-full bg-green-600 text-white py-2.5 rounded-xl text-sm font-semibold hover:bg-green-700"
                        onclick="return confirm('Vérifier ce compte ?')">✓ Valider le compte</button>
            </form>
            <div x-data="{ open: false }">
                <button @click="open = !open" class="w-full bg-red-600 text-white py-2.5 rounded-xl text-sm font-semibold hover:bg-red-700">✕ Rejeter</button>
                <div x-show="open" x-transition class="mt-2">
                    <form action="{{ route('admin.users.reject', $user) }}" method="POST">
                        @csrf
                        <textarea name="reason" required rows="2" class="input text-sm mb-2" placeholder="Raison…"></textarea>
                        <button type="submit" class="w-full bg-red-700 text-white py-2 rounded-lg text-sm">Confirmer</button>
                    </form>
                </div>
            </div>
            @endif

            @if($user->status === 'verified')
            <form action="{{ route('admin.users.suspend', $user) }}" method="POST">
                @csrf
                <button type="submit" class="w-full bg-amber-600 text-white py-2.5 rounded-xl text-sm hover:bg-amber-700"
                        onclick="return confirm('Suspendre ?')">Suspendre</button>
            </form>
            @endif
        </div>

        <div class="lg:col-span-2 space-y-4">
            {{-- Documents --}}
            <div class="card-flat p-5">
                <h2 class="font-semibold text-gray-800 mb-3">Documents soumis ({{ $user->sellerDocuments->count() }})</h2>
                @forelse($user->sellerDocuments as $doc)
                <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
                    <div>
                        <div class="text-sm font-medium text-gray-700">{{ $doc->getDocTypeLabel() }}</div>
                        <div class="text-xs text-gray-400">{{ $doc->original_name }}</div>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-xs px-2 py-0.5 rounded-full
                            {{ $doc->status === 'approved' ? 'bg-green-100 text-green-700' :
                               ($doc->status === 'pending' ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-700') }}">
                            {{ $doc->status }}
                        </span>
                        <a href="{{ asset('storage/'.$doc->file_path) }}" target="_blank" class="text-xs text-navy hover:underline">Voir</a>
                    </div>
                </div>
                @empty
                <p class="text-sm text-gray-400">Aucun document soumis.</p>
                @endforelse
            </div>

            {{-- Properties --}}
            <div class="card-flat p-5">
                <h2 class="font-semibold text-gray-800 mb-3">Biens ({{ $user->properties->count() }})</h2>
                @forelse($user->properties as $property)
                <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
                    <div class="flex items-center gap-2">
                        @if($property->coverPhoto)
                            <img src="{{ asset('storage/'.$property->coverPhoto->file_path) }}" class="w-10 h-8 rounded object-cover">
                        @endif
                        <div>
                            <div class="text-sm font-medium text-gray-700">{{ Str::limit($property->title, 35) }}</div>
                            <div class="text-xs text-gray-400">{{ $property->formatted_price }}</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-xs px-2 py-0.5 rounded-full
                            {{ $property->status === 'published' ? 'bg-green-100 text-green-700' :
                               ($property->status === 'pending' ? 'bg-amber-100 text-amber-700' : 'bg-gray-100 text-gray-500') }}">
                            {{ $property->status }}
                        </span>
                        <a href="{{ route('admin.properties.show', $property) }}" class="text-xs text-navy hover:underline">→</a>
                    </div>
                </div>
                @empty
                <p class="text-sm text-gray-400">Aucun bien.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
