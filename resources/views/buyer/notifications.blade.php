@extends('layouts.app')
@section('title', 'Notifications')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="font-display text-2xl font-bold text-navy">Notifications</h1>
            <p class="text-gray-500 text-sm mt-0.5">{{ $notifications->total() }} notification(s)</p>
        </div>
    </div>

    @if($notifications->count() > 0)
    <div class="space-y-2">
        @foreach($notifications as $notification)
        <div class="card-flat p-4 flex items-start gap-3 {{ !$notification->read ? 'border-l-4' : '' }}" style="{{ !$notification->read ? 'border-left-color:#B5622A;' : '' }}">
            <div class="shrink-0 w-8 h-8 rounded-full flex items-center justify-center text-sm
                {{ $notification->type === 'report_update' ? 'bg-red-100' :
                   ($notification->type === 'visit_update' ? 'bg-blue-100' :
                   ($notification->type === 'reservation_update' ? 'bg-green-100' : 'bg-gray-100')) }}">
                @switch($notification->type)
                    @case('report_update') 🚨 @break
                    @case('visit_update') 📅 @break
                    @case('visit_confirmed') ✅ @break
                    @case('reservation_update') 📋 @break
                    @case('property_published') 🏠 @break
                    @case('property_suspended') ⚠️ @break
                    @case('account_suspended') 🚫 @break
                    @case('seller_document') 📄 @break
                    @default 🔔
                @endswitch
            </div>
            <div class="flex-1 min-w-0">
                <div class="font-semibold text-sm text-gray-800">{{ $notification->title }}</div>
                <div class="text-sm text-gray-500 mt-0.5">{{ $notification->body }}</div>
                <div class="text-xs text-gray-300 mt-1">{{ $notification->created_at->diffForHumans() }}</div>
            </div>
            @if(!$notification->read)
                <span class="shrink-0 w-2 h-2 rounded-full mt-2" style="background:#B5622A;"></span>
            @endif
        </div>
        @endforeach
    </div>

    <div class="mt-6">
        {{ $notifications->links() }}
    </div>
    @else
    <div class="card-flat p-12 text-center">
        <div class="text-4xl mb-3">🔔</div>
        <h2 class="font-semibold text-lg text-gray-700 mb-2">Aucune notification</h2>
        <p class="text-gray-400 text-sm">Vous recevrez des notifications pour vos visites, réservations et signalements.</p>
    </div>
    @endif
</div>
@endsection
