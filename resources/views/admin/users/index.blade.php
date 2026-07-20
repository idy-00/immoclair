@extends('layouts.app')
@section('title', 'Gestion des utilisateurs')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="font-display text-2xl font-bold text-navy mb-6">Gestion des utilisateurs</h1>

    <div class="flex gap-2 mb-6">
        @foreach(['seller'=>'Vendeurs','buyer'=>'Acheteurs','verifier'=>'Vérificateurs','partner'=>'Partenaires','all'=>'Tous'] as $r => $label)
        <a href="{{ route('admin.users.index') }}?role={{ $r }}"
           class="px-4 py-2 rounded-lg text-sm font-medium transition-colors {{ $role === $r ? 'bg-navy text-white' : 'bg-white text-gray-600 hover:bg-gray-50 border border-gray-200' }}">
            {{ $label }}
        </a>
        @endforeach
    </div>

    <div class="card-flat overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-xs text-gray-400 uppercase tracking-wide">
                <tr>
                    <th class="px-4 py-3 text-left">Utilisateur</th>
                    <th class="px-4 py-3 text-left">Rôle</th>
                    <th class="px-4 py-3 text-left">Statut</th>
                    <th class="px-4 py-3 text-left">Inscription</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($users as $user)
                <tr class="hover:bg-gray-50/50">
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2">
                            <img src="{{ $user->avatar_url }}" class="w-7 h-7 rounded-full">
                            <div>
                                <div class="font-semibold text-gray-800">{{ $user->name }}</div>
                                <div class="text-xs text-gray-400">{{ $user->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-3 text-gray-600">
                        {{ $user->getRoleLabel() }}
                        @if($user->seller_type)<div class="text-xs text-gray-400">{{ $user->getSellerTypeLabel() }}</div>@endif
                    </td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold
                            {{ $user->status === 'verified' ? 'bg-green-100 text-green-700' :
                               ($user->status === 'pending' ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-700') }}">
                            {{ $user->status }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-xs text-gray-400">{{ $user->created_at->format('d/m/Y') }}</td>
                    <td class="px-4 py-3 text-right">
                        <a href="{{ route('admin.users.show', $user) }}" class="text-xs bg-navy text-white px-3 py-1.5 rounded-lg hover:bg-navy/90">Voir</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-4 py-8 text-center text-gray-400">Aucun utilisateur.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-4 py-3 border-t border-gray-100">{{ $users->links() }}</div>
    </div>
</div>
@endsection
