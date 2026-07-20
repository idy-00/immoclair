<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\User;

class HomeController extends Controller
{
    public function index()
    {
        $featured = Property::published()->featured()
            ->with(['seller', 'coverPhoto'])->limit(6)->get();

        $recent = Property::published()
            ->with(['seller', 'coverPhoto'])
            ->orderByDesc('published_at')->limit(8)->get();

        $stats = [
            'properties' => Property::published()->count(),
            'sellers' => User::where('role', 'seller')->where('status', 'verified')->count(),
            'cities' => Property::published()->distinct('city')->count('city'),
            'verified_high' => Property::published()->where('clarity_level', 'eleve')->count(),
        ];

        return view('home', compact('featured', 'recent', 'stats'));
    }
}
