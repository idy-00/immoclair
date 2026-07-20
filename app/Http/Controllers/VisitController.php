<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\VisitRequest;
use App\Models\AppNotification;
use Illuminate\Http\Request;

class VisitController extends Controller
{
    public function store(Request $request, Property $property)
    {
        $request->validate([
            'visit_type' => 'required|in:physique,virtuelle,video_diaspora',
            'preferred_date' => 'required|date|after:now',
            'message' => 'nullable|string|max:500',
        ]);

        $visit = VisitRequest::create([
            'property_id' => $property->id,
            'buyer_id' => auth()->id(),
            'visit_type' => $request->visit_type,
            'preferred_date' => $request->preferred_date,
            'message' => $request->message,
        ]);

        AppNotification::send(
            $property->user_id,
            'Nouvelle demande de visite',
            auth()->user()->name . " demande une visite pour \"{$property->title}\"",
            'visit_request', $visit
        );

        return back()->with('success', 'Demande de visite envoyée au vendeur.');
    }

    public function respond(Request $request, VisitRequest $visit)
    {
        $this->authorize('update', $visit);

        $request->validate([
            'action' => 'required|in:confirm,reject',
            'confirmed_date' => 'required_if:action,confirm|nullable|date',
            'seller_notes' => 'nullable|string',
        ]);

        $status = $request->action === 'confirm' ? 'confirmed' : 'rejected';

        $visit->update([
            'status' => $status,
            'confirmed_date' => $request->confirmed_date,
            'seller_notes' => $request->seller_notes,
        ]);

        $msg = $status === 'confirmed'
            ? "Votre visite pour \"{$visit->property->title}\" est confirmée."
            : "Votre demande de visite pour \"{$visit->property->title}\" a été déclinée.";

        AppNotification::send($visit->buyer_id, 'Réponse à votre demande de visite', $msg, 'visit_confirmed', $visit);

        return back()->with('success', 'Réponse envoyée.');
    }
}
