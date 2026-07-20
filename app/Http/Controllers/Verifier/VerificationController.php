<?php

namespace App\Http\Controllers\Verifier;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\Verification;
use App\Models\AuditLog;
use App\Models\AppNotification;
use Illuminate\Http\Request;

class VerificationController extends Controller
{
    public function index()
    {
        $pending = Property::where('status', 'pending')
            ->whereDoesntHave('verification', fn($q) => $q->where('verifier_id', auth()->id()))
            ->with('seller')->latest()->paginate(10);

        $mine = Verification::where('verifier_id', auth()->id())
            ->with('property.seller')->latest()->paginate(10);

        return view('verifier.dashboard', compact('pending', 'mine'));
    }

    public function show(Property $property)
    {
        $property->load(['seller', 'documents', 'media', 'verification']);
        $verification = $property->verification ?? new Verification(['property_id' => $property->id]);
        return view('verifier.verify', compact('property', 'verification'));
    }

    public function update(Request $request, Property $property)
    {
        $validated = $request->validate([
            'has_titre_foncier' => 'boolean',
            'has_cadastral_plan' => 'boolean',
            'has_owner_id' => 'boolean',
            'has_valid_mandat' => 'boolean',
            'has_no_mortgage' => 'boolean',
            'has_building_permit' => 'boolean',
            'seller_identity_verified' => 'boolean',
            'no_dispute_found' => 'boolean',
            'docs_consistent' => 'boolean',
            'location_verified' => 'boolean',
            'summary' => 'nullable|string',
            'internal_notes' => 'nullable|string',
            'complement_requests' => 'nullable|string',
            'status' => 'required|in:pending,in_progress,approved,rejected,complement_needed',
        ]);

        $verification = Verification::firstOrNew([
            'property_id' => $property->id,
        ]);

        // Prevent one verifier from overwriting another's assigned work
        if ($verification->exists && $verification->verifier_id && $verification->verifier_id !== auth()->id()) {
            abort(403, 'Ce dossier est assigné à un autre vérificateur.');
        }

        $verification->fill($validated);
        $verification->verifier_id = auth()->id();
        $verification->complement_requests = $request->complement_requests
            ? array_filter(explode("\n", $request->complement_requests))
            : null;

        if (!$verification->assigned_at) $verification->assigned_at = now();
        if (in_array($validated['status'], ['approved', 'rejected'])) {
            $verification->completed_at = now();
        }

        $verification->recalculateScore();
        $verification->save();

        // Update property clarity
        $property->update([
            'clarity_score' => $verification->score,
            'clarity_level' => $verification->level,
        ]);

        AuditLog::record('verification.updated', $property);

        // Notify seller
        AppNotification::send(
            $property->user_id,
            'Mise à jour de vérification',
            "Le dossier \"{$property->title}\" : " . $verification->getStatusLabel(),
            'clarity_update', $property
        );

        return back()->with('success', 'Vérification enregistrée. Score : ' . $verification->score . '/100');
    }
}
