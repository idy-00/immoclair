<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use App\Models\Favorite;
use App\Models\VisitRequest;
use App\Models\Reservation;
use App\Models\Report;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $stats = [
            'favorites' => Favorite::where('user_id', $user->id)->count(),
            'visits_pending' => VisitRequest::where('buyer_id', $user->id)->where('status', 'pending')->count(),
            'visits_confirmed' => VisitRequest::where('buyer_id', $user->id)->where('status', 'confirmed')->count(),
            'reservations' => Reservation::where('buyer_id', $user->id)->count(),
            'reports' => Report::where('reporter_id', $user->id)->count(),
        ];

        $recentVisits = VisitRequest::where('buyer_id', $user->id)
            ->with('property')->latest()->limit(5)->get();

        $recentReservations = Reservation::where('buyer_id', $user->id)
            ->with('property')->latest()->limit(5)->get();

        return view('buyer.dashboard', compact('stats', 'recentVisits', 'recentReservations'));
    }

    public function favorites()
    {
        $properties = auth()->user()->favoriteProperties()
            ->with(['coverPhoto', 'seller'])->latest('favorites.created_at')->paginate(12);

        return view('buyer.favorites', compact('properties'));
    }

    public function notifications()
    {
        $notifications = AppNotification::where('user_id', auth()->id())
            ->latest()->paginate(20);

        AppNotification::where('user_id', auth()->id())
            ->where('read', false)->update(['read' => true]);

        return view('buyer.notifications', compact('notifications'));
    }

    public function markNotificationRead(AppNotification $notification)
    {
        if ($notification->user_id !== auth()->id()) {
            abort(403);
        }

        $notification->update(['read' => true]);

        return response()->json(['ok' => true]);
    }
}
