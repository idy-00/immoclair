@extends('layouts.app')
@section('title', 'Signalement #' . $report->id)

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="font-display text-xl font-bold text-navy">Signalement #{{ $report->id }}</h1>
            <p class="text-gray-500 text-sm mt-0.5">Reçu {{ $report->created_at->format('d/m/Y à H:i') }}</p>
        </div>
        <a href="{{ route('admin.reports.index') }}" class="text-sm text-navy hover:underline">← Liste des signalements</a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Main info --}}
        <div class="lg:col-span-2 space-y-4">

            {{-- Report details --}}
            <div class="card-flat p-6">
                <h2 class="font-semibold text-gray-800 mb-3">Détails du signalement</h2>
                <div class="grid grid-cols-2 gap-4 text-sm mb-4">
                    <div>
                        <span class="text-gray-400 text-xs">Motif</span>
                        <div class="font-medium text-red-600">{{ $report->getReasonLabel() }}</div>
                    </div>
                    <div>
                        <span class="text-gray-400 text-xs">Statut</span>
                        <div>
                            <span class="text-xs px-2 py-1 rounded-full
                                {{ $report->status === 'pending' ? 'bg-amber-100 text-amber-700' :
                                   ($report->status === 'investigating' ? 'bg-blue-100 text-blue-700' :
                                   ($report->status === 'resolved' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500')) }}">
                                {{ $report->status === 'pending' ? 'En attente' :
                                   ($report->status === 'investigating' ? 'Investigation' :
                                   ($report->status === 'resolved' ? 'Résolu' : 'Classé')) }}
                            </span>
                        </div>
                    </div>
                    <div>
                        <span class="text-gray-400 text-xs">Signalé par</span>
                        <div class="font-medium text-gray-700">{{ $report->reporter->name }}</div>
                    </div>
                    <div>
                        <span class="text-gray-400 text-xs">Date</span>
                        <div class="font-medium text-gray-700">{{ $report->created_at->format('d/m/Y H:i') }}</div>
                    </div>
                </div>
                <div>
                    <span class="text-gray-400 text-xs">Description</span>
                    <p class="text-sm text-gray-700 mt-1 p-3 rounded-lg" style="background:#F7F4EF;">{{ $report->description }}</p>
                </div>
            </div>

            {{-- Property info --}}
            @if($report->property)
            <div class="card-flat p-6">
                <h2 class="font-semibold text-gray-800 mb-3">Bien concerné</h2>
                <div class="flex items-start gap-4">
                    @if($report->property->coverPhoto)
                        <img src="{{ asset('storage/' . $report->property->coverPhoto->file_path) }}" class="w-20 h-16 rounded-lg object-cover shrink-0">
                    @else
                        <div class="w-20 h-16 rounded-lg bg-gray-100 shrink-0"></div>
                    @endif
                    <div class="flex-1">
                        <div class="font-semibold text-gray-800">{{ $report->property->title }}</div>
                        <div class="text-xs text-gray-400 mt-0.5">
                            {{ $report->property->city }} · {{ $report->property->formatted_price }} ·
                            Vendeur : {{ $report->property->seller->name ?? 'N/A' }}
                        </div>
                        <div class="text-xs mt-1">
                            <span class="px-2 py-0.5 rounded-full {{ $report->property->status === 'published' ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700' }}">
                                {{ ucfirst($report->property->status) }}
                            </span>
                        </div>
                        <a href="{{ route('admin.properties.show', $report->property) }}" class="text-xs text-navy hover:underline mt-2 inline-block">Voir le bien →</a>
                    </div>
                </div>
            </div>
            @endif

            {{-- Related reports --}}
            @if($relatedReports->count() > 0)
            <div class="card-flat p-6">
                <h2 class="font-semibold text-gray-800 mb-3">Autres signalements sur ce bien ({{ $relatedReports->count() }})</h2>
                <div class="space-y-2">
                    @foreach($relatedReports as $related)
                    <div class="flex items-center gap-3 p-3 rounded-lg" style="background:#F7F4EF;">
                        <div class="flex-1">
                            <span class="text-xs font-medium text-red-600">{{ $related->getReasonLabel() }}</span>
                            <span class="text-xs text-gray-400"> — par {{ $related->reporter->name }} · {{ $related->created_at->diffForHumans() }}</span>
                        </div>
                        <span class="text-xs px-2 py-0.5 rounded-full
                            {{ $related->status === 'pending' ? 'bg-amber-100 text-amber-700' : 'bg-gray-100 text-gray-500' }}">
                            {{ ucfirst($related->status) }}
                        </span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        {{-- Action panel --}}
        <div>
            <div class="card-flat p-6 sticky top-24">
                <h2 class="font-semibold text-gray-800 mb-4">Actions</h2>

                @if($report->status === 'resolved' || $report->status === 'dismissed')
                    <div class="text-center p-4 rounded-lg bg-gray-50">
                        <div class="text-sm text-gray-500">Ce signalement a été traité</div>
                        @if($report->admin_notes)
                            <div class="text-xs text-gray-400 mt-2">Notes : {{ $report->admin_notes }}</div>
                        @endif
                        @if($report->handled_at)
                            <div class="text-xs text-gray-300 mt-1">Le {{ $report->handled_at->format('d/m/Y à H:i') }}</div>
                        @endif
                    </div>
                @else
                    <form action="{{ route('admin.reports.process', $report) }}" method="POST" class="space-y-4">
                        @csrf

                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Action à effectuer</label>
                            <select name="action" required class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm focus:ring-2 focus:ring-navy/20 focus:border-navy">
                                <option value="">Choisir...</option>
                                @if($report->status === 'pending')
                                    <option value="investigate">Ouvrir une investigation</option>
                                @endif
                                <option value="dismiss">Classer sans suite</option>
                                <option value="resolve">Marquer comme résolu</option>
                                <option value="suspend_property">Suspendre le bien</option>
                                <option value="ban_seller">Suspendre le vendeur + tous ses biens</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Notes internes (optionnel)</label>
                            <textarea name="admin_notes" rows="4" class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm focus:ring-2 focus:ring-navy/20 focus:border-navy resize-none" placeholder="Motif de la décision...">{{ old('admin_notes') }}</textarea>
                        </div>

                        <button type="submit" class="btn-primary w-full text-sm" onclick="return confirm('Confirmer cette action ?')">
                            Valider la décision
                        </button>
                    </form>

                    <div class="mt-4 p-3 rounded-lg text-xs text-gray-400" style="background:#FFF8F0; border:1px solid #F3E8D9;">
                        <strong class="text-gray-600">Procédure :</strong><br>
                        1. Examiner le signalement<br>
                        2. Ouvrir une investigation si nécessaire<br>
                        3. Décider : classer, résoudre, ou sanctionner<br>
                        4. Le signaleur sera notifié automatiquement
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
