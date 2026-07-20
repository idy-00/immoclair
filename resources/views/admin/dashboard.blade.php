@extends('layouts.app')
@section('title', 'Administration')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <div class="flex items-center justify-between mb-6">
        <h1 class="font-display text-2xl font-bold text-navy">Tableau de bord administrateur</h1>
        <div class="text-xs text-gray-400">{{ now()->format('d/m/Y H:i') }}</div>
    </div>

    {{-- Stats grid --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        @foreach([
            ['label'=>'Utilisateurs','value'=>$stats['users_total'],'sub'=>$stats['users_pending'].' en attente','color'=>'text-navy','icon'=>'👥'],
            ['label'=>'Biens total','value'=>$stats['properties_total'],'sub'=>$stats['properties_pending'].' à valider','color'=>'text-navy','icon'=>'🏠'],
            ['label'=>'Signalements','value'=>$stats['reports_pending'],'sub'=>'en attente','color'=>'text-red-600','icon'=>'🚨'],
            ['label'=>'Score clarté moy.','value'=>$stats['avg_clarity'].'/100','sub'=>$stats['properties_published'].' publiés','color'=>'text-green-600','icon'=>'📊'],
        ] as $s)
        <div class="card-flat p-5">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xl">{{ $s['icon'] }}</span>
            </div>
            <div class="text-2xl font-bold {{ $s['color'] }}">{{ $s['value'] }}</div>
            <div class="text-xs text-gray-400 mt-0.5">{{ $s['label'] }}</div>
            <div class="text-xs text-gray-300 mt-0.5">{{ $s['sub'] }}</div>
        </div>
        @endforeach
    </div>

    {{-- Quick links --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-8">
        <a href="{{ route('admin.properties.index') }}?status=pending" class="card-flat p-4 text-center hover:border-navy border-2 border-transparent transition-colors">
            <div class="text-2xl font-bold text-amber-600">{{ $stats['properties_pending'] }}</div>
            <div class="text-xs text-gray-500 mt-1">Biens à valider</div>
        </a>
        <a href="{{ route('admin.users.index') }}?status=pending" class="card-flat p-4 text-center hover:border-navy border-2 border-transparent transition-colors">
            <div class="text-2xl font-bold text-amber-600">{{ $stats['users_pending'] }}</div>
            <div class="text-xs text-gray-500 mt-1">Vendeurs à vérifier</div>
        </a>
        <div class="card-flat p-4 text-center">
            <div class="text-2xl font-bold text-purple-600">{{ $stats['verifications_pending'] }}</div>
            <div class="text-xs text-gray-500 mt-1">Vérifications en attente</div>
        </div>
        <a href="{{ route('admin.reports.index') }}" class="card-flat p-4 text-center hover:border-red-400 border-2 border-transparent transition-colors">
            <div class="text-2xl font-bold text-red-600">{{ $stats['reports_pending'] }}</div>
            <div class="text-xs text-gray-500 mt-1">Signalements</div>
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Pending properties --}}
        <div>
            <div class="flex items-center justify-between mb-3">
                <h2 class="font-semibold text-gray-800">Biens en attente de validation</h2>
                <a href="{{ route('admin.properties.index') }}?status=pending" class="text-xs text-navy hover:underline">Tout voir →</a>
            </div>
            <div class="space-y-2">
                @forelse($pendingProperties as $property)
                <div class="card-flat p-4 flex items-center gap-3">
                    @if($property->coverPhoto)
                        <img src="{{ asset('storage/'.$property->coverPhoto->file_path) }}" class="w-12 h-10 rounded-lg object-cover shrink-0">
                    @else
                        <div class="w-12 h-10 bg-gray-100 rounded-lg shrink-0"></div>
                    @endif
                    <div class="flex-1 min-w-0">
                        <div class="font-semibold text-xs text-gray-800 truncate">{{ $property->title }}</div>
                        <div class="text-xs text-gray-400">{{ $property->seller->name }} · {{ $property->city }}</div>
                    </div>
                    <div class="flex gap-2 shrink-0">
                        <a href="{{ route('admin.properties.show', $property) }}" class="text-xs bg-navy text-white px-3 py-1.5 rounded-lg hover:bg-navy/90">Examiner</a>
                    </div>
                </div>
                @empty
                <div class="card-flat p-4 text-center text-xs text-gray-400">Aucun bien en attente ✓</div>
                @endforelse
            </div>
        </div>

        {{-- Pending users --}}
        <div>
            <div class="flex items-center justify-between mb-3">
                <h2 class="font-semibold text-gray-800">Vendeurs en attente</h2>
                <a href="{{ route('admin.users.index') }}?status=pending" class="text-xs text-navy hover:underline">Tout voir →</a>
            </div>
            <div class="space-y-2">
                @forelse($pendingUsers as $user)
                <div class="card-flat p-4 flex items-center gap-3">
                    <img src="{{ $user->avatar_url }}" class="w-9 h-9 rounded-full shrink-0">
                    <div class="flex-1 min-w-0">
                        <div class="font-semibold text-xs text-gray-800">{{ $user->name }}</div>
                        <div class="text-xs text-gray-400">{{ $user->getSellerTypeLabel() }} · {{ $user->city }}</div>
                    </div>
                    <a href="{{ route('admin.users.show', $user) }}" class="text-xs bg-navy text-white px-3 py-1.5 rounded-lg hover:bg-navy/90 shrink-0">Examiner</a>
                </div>
                @empty
                <div class="card-flat p-4 text-center text-xs text-gray-400">Aucun vendeur en attente ✓</div>
                @endforelse
            </div>
        </div>

        {{-- Recent reports --}}
        <div>
            <h2 class="font-semibold text-gray-800 mb-3">Signalements récents</h2>
            <div class="space-y-2">
                @forelse($recentReports as $report)
                <a href="{{ route('admin.reports.show', $report) }}" class="card-flat p-4 block hover:border-red-200 border border-transparent transition-colors">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <div class="font-semibold text-xs text-gray-800">{{ $report->property->title ?? 'Bien supprimé' }}</div>
                            <div class="text-xs text-red-600 mt-0.5">{{ $report->getReasonLabel() }}</div>
                            <div class="text-xs text-gray-400 mt-0.5">Par {{ $report->reporter->name }}</div>
                        </div>
                        <span class="bg-red-100 text-red-700 text-xs px-2 py-0.5 rounded-full shrink-0">En attente</span>
                    </div>
                </a>
                @empty
                <div class="card-flat p-4 text-center text-xs text-gray-400">Aucun signalement en attente ✓</div>
                @endforelse
            </div>
        </div>

        {{-- Recent audit log --}}
        <div>
            <h2 class="font-semibold text-gray-800 mb-3">Activité récente</h2>
            <div class="card-flat divide-y divide-gray-50">
                @forelse($recentActivity as $log)
                <div class="px-4 py-2.5 flex items-center justify-between gap-3">
                    <div>
                        <span class="text-xs text-gray-600">{{ $log->user->name ?? 'Système' }}</span>
                        <span class="text-xs text-gray-400"> — {{ $log->action }}</span>
                    </div>
                    <div class="text-xs text-gray-300 whitespace-nowrap">{{ $log->created_at->diffForHumans() }}</div>
                </div>
                @empty
                <div class="p-4 text-center text-xs text-gray-400">Aucune activité</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
