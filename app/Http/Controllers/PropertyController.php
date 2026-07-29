<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\Favorite;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->only([
            'search', 'city', 'property_type', 'seller_type',
            'clarity_level', 'min_price', 'max_price', 'min_rent', 'max_rent',
            'availability', 'sort', 'transaction_type', 'furnished'
        ]);

        $query = Property::published()->with(['seller', 'coverPhoto', 'verification']);

        $query->filter($filters);

        $isRental = ($filters['transaction_type'] ?? '') === 'location';
        $sort = $filters['sort'] ?? 'recent';
        match($sort) {
            'price_asc' => $isRental ? $query->orderBy('monthly_rent') : $query->orderBy('price'),
            'price_desc' => $isRental ? $query->orderByDesc('monthly_rent') : $query->orderByDesc('price'),
            'clarity' => $query->orderByDesc('clarity_score'),
            default => $query->orderByDesc('published_at'),
        };

        $properties = $query->paginate(12)->withQueryString();

        $cities = Property::published()->distinct()->pluck('city')->sort()->values();

        return view('properties.index', compact('properties', 'filters', 'cities'));
    }

    public function show(Property $property)
    {
        if ($property->status !== 'published') {
            $user = auth()->user();
            $canView = $user && (
                $user->isAdmin() ||
                $user->id === $property->user_id ||
                $user->isVerifier()
            );
            if (!$canView) abort(404);
        }

        $property->increment('views_count');
        $property->load(['seller', 'media', 'documents' => function($q) {
            $q->where('is_sensitive', false);
        }, 'verification', 'seller.sellerDocuments']);

        $isFavorited = auth()->check()
            ? Favorite::where('user_id', auth()->id())->where('property_id', $property->id)->exists()
            : false;

        $similar = Property::published()
            ->where('id', '!=', $property->id)
            ->where('city', $property->city)
            ->where('transaction_type', $property->transaction_type)
            ->limit(3)
            ->get();

        return view('properties.show', compact('property', 'isFavorited', 'similar'));
    }

    public function toggleFavorite(Property $property)
    {
        if (!auth()->check()) {
            return response()->json(['error' => 'Non connecté'], 401);
        }

        $existing = Favorite::where('user_id', auth()->id())
            ->where('property_id', $property->id)->first();

        if ($existing) {
            $existing->delete();
            $property->decrement('favorites_count');
            return response()->json(['favorited' => false]);
        }

        Favorite::create(['user_id' => auth()->id(), 'property_id' => $property->id]);
        $property->increment('favorites_count');
        return response()->json(['favorited' => true]);
    }
}
