@extends('layouts.app')
@section('title', 'Gestion des signalements')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <div class="flex items-center justify-between mb-6">
        <h1 class="font-display text-2xl font-bold text-navy">Gestion des signalements</h1>
        <a href="{{ route('admin.dashboard') }}" class="text-sm text-navy hover:underline">← Tableau de bord</a>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        @foreach([
            ['label'=>'En attente','value'=>$stats['pending'],'color'=>'text-amber-600','bg'=>'bg-amber-50'],
            ['label'=>'En investigation','value'=>$stats['investigating'],'color'=>'text-blue-600','bg'=>'bg-blue-50'],
            ['label'=>'Résolus','value'=>$stats['resolved'],'color'=>'text-green-600','bg'=>'bg-green-50'],
            ['label'=>'Classés','value'=>$stats['dismissed'],'color'=>'text-gray-500','bg'=>'bg-gray-50'],
        ] as $s)
        <div class="card-flat p-4 text-center">
            <div class="text-2xl font-bold {{ $s['color'] }}">{{ $s['value'] }}</div>
            <div class="text-xs text-gray-400 mt-0.5">{{ $s['label'] }}</div>
        </div>
        @endforeach
    </div>

    {{-- Filter tabs --}}
    <div class="flex gap-2 mb-4">
        @foreach(['pending'=>'En attente','investigating'=>'Investigation','resolved'=>'Résolus','dismissed'=>'Classés','all'=>'Tous'] as $key => $label)
        <a href="{{ route('admin.reports.index', ['status' => $key]) }}"
           class="text-xs px-3 py-1.5 rounded-full transition-colors
           {{ request('status', 'pending') === $key ? 'bg-navy text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
            {{ $label }}
        </a>
        @endforeach
    </div>

    {{-- Reports list --}}
    @if($reports->count() > 0)
    <div class="space-y-3">
        @foreach($reports as $report)
        <div class="card-flat p-5 flex items-start gap-4">
            <div class="shrink-0 w-10 h-10 rounded-full bg-red-100 flex items-center justify-center">
                <span class="text-sm">🚨</span>
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <div class="font-semibold text-sm text-gray-800">{{ $report->property->title ?? 'Bien supprimé' }}</div>
                        <div class="text-xs mt-0.5">
                            <span class="text-red-600 font-medium">{{ $report->getReasonLabel() }}</span>
                            <span class="text-gray-300 mx-1">·</span>
                            <span class="text-gray-400">par {{ $report->reporter->name }}</span>
                            <span class="text-gray-300 mx-1">·</span>
                            <span class="text-gray-400">{{ $report->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                    <span class="text-xs px-2 py-1 rounded-full shrink-0
                        {{ $report->status === 'pending' ? 'bg-amber-100 text-amber-700' :
                           ($report->status === 'investigating' ? 'bg-blue-100 text-blue-700' :
                           ($report->status === 'resolved' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500')) }}">
                        {{ $report->status === 'pending' ? 'En attente' :
                           ($report->status === 'investigating' ? 'Investigation' :
                           ($report->status === 'resolved' ? 'Résolu' : 'Classé')) }}
                    </span>
                </div>
                <p class="text-xs text-gray-500 mt-2 line-clamp-2">{{ $report->description }}</p>
            </div>
            <a href="{{ route('admin.reports.show', $report) }}" class="shrink-0 text-xs bg-navy text-white px-3 py-1.5 rounded-lg hover:bg-navy/90">
                Examiner
            </a>
        </div>
        @endforeach
    </div>

    <div class="mt-6">
        {{ $reports->withQueryString()->links() }}
    </div>
    @else
    <div class="card-flat p-12 text-center text-gray-400">
        <div class="text-3xl mb-2">✓</div>
        <p class="text-sm">Aucun signalement dans cette catégorie.</p>
    </div>
    @endif
</div>
@endsection
