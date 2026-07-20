<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\VisitRequest;
use App\Models\Reservation;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $stats = [
            'total' => Property::where('user_id', $user->id)->count(),
            'published' => Property::where('user_id', $user->id)->where('status', 'published')->count(),
            'pending' => Property::where('user_id', $user->id)->where('status', 'pending')->count(),
            'views' => Property::where('user_id', $user->id)->sum('views_count'),
            'visits_pending' => VisitRequest::whereHas('property', fn($q) => $q->where('user_id', $user->id))
                ->where('status', 'pending')->count(),
            'reservations_pending' => Reservation::whereHas('property', fn($q) => $q->where('user_id', $user->id))
                ->where('status', 'pending')->count(),
        ];

        $recentProperties = Property::where('user_id', $user->id)
            ->with('coverPhoto')->latest()->limit(5)->get();

        $pendingVisits = VisitRequest::whereHas('property', fn($q) => $q->where('user_id', $user->id))
            ->where('status', 'pending')->with(['property', 'buyer'])->latest()->limit(5)->get();

        return view('seller.dashboard', compact('stats', 'recentProperties', 'pendingVisits'));
    }

    public function pending()
    {
        return view('seller.pending');
    }
}
