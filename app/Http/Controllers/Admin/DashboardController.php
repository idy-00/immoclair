<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\User;
use App\Models\VisitRequest;
use App\Models\Reservation;
use App\Models\Report;
use App\Models\Verification;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'users_total' => User::count(),
            'users_pending' => User::where('status', 'pending')->count(),
            'properties_total' => Property::count(),
            'properties_pending' => Property::where('status', 'pending')->count(),
            'properties_published' => Property::where('status', 'published')->count(),
            'properties_rejected' => Property::where('status', 'rejected')->count(),
            'verifications_pending' => Verification::where('status', 'pending')->count(),
            'reports_pending' => Report::where('status', 'pending')->count(),
            'reservations_pending' => Reservation::where('status', 'pending')->count(),
            'visits_pending' => VisitRequest::where('status', 'pending')->count(),
            'avg_clarity' => round(Property::published()->avg('clarity_score')),
        ];

        $pendingProperties = Property::where('status', 'pending')
            ->with(['seller', 'coverPhoto'])->latest()->limit(8)->get();

        $pendingUsers = User::where('status', 'pending')
            ->where('role', 'seller')->latest()->limit(8)->get();

        $recentReports = Report::where('status', 'pending')
            ->with(['property', 'reporter'])->latest()->limit(5)->get();

        $recentActivity = \App\Models\AuditLog::with('user')->latest()->limit(10)->get();

        return view('admin.dashboard', compact(
            'stats', 'pendingProperties', 'pendingUsers', 'recentReports', 'recentActivity'
        ));
    }
}
