<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\AuditLog;
use App\Models\AppNotification;
use Illuminate\Http\Request;

class PropertyAdminController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status', 'pending');
        $properties = Property::where('status', $status)
            ->with(['seller', 'coverPhoto'])->latest()->paginate(20);
        return view('admin.properties.index', compact('properties', 'status'));
    }

    public function show(Property $property)
    {
        $property->load(['seller', 'media', 'documents', 'verification.verifier', 'reports']);
        return view('admin.properties.show', compact('property'));
    }

    public function approve(Property $property)
    {
        $property->update([
            'status' => 'published',
            'availability' => 'disponible',
            'published_at' => now(),
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        AuditLog::record('property.approved', $property);

        AppNotification::send(
            $property->user_id,
            'Votre bien a été publié !',
            "Votre annonce \"{$property->title}\" est maintenant visible sur ImmoClair.",
            'property_published', $property
        );

        return back()->with('success', 'Bien approuvé et publié.');
    }

    public function reject(Request $request, Property $property)
    {
        $request->validate(['reason' => 'required|string|min:10']);

        $property->update([
            'status' => 'rejected',
            'rejection_reason' => $request->reason,
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        AuditLog::record('property.rejected', $property);

        AppNotification::send(
            $property->user_id,
            'Votre annonce a été rejetée',
            "Votre annonce \"{$property->title}\" n'a pas été approuvée : {$request->reason}",
            'property_rejected', $property
        );

        return back()->with('success', 'Bien rejeté.');
    }

    public function suspend(Property $property)
    {
        $property->update(['status' => 'suspended', 'availability' => 'suspendu']);
        AuditLog::record('property.suspended', $property);
        return back()->with('success', 'Bien suspendu.');
    }
}
