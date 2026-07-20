<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\Reservation;
use App\Models\AppNotification;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function store(Request $request, Property $property)
    {
        if ($property->availability !== 'disponible') {
            return back()->with('error', 'Ce bien n\'est plus disponible à la réservation.');
        }

        // Minimum clarity check
        if ($property->clarity_score < 20) {
            return back()->with('error', 'Ce bien a un score de clarté insuffisant pour être réservé. Attendez la vérification documentaire.');
        }

        $request->validate([
            'advance_amount' => 'nullable|numeric|min:0',
            'buyer_message' => 'required|string|min:20|max:1000',
        ]);

        $reservation = Reservation::create([
            'property_id' => $property->id,
            'buyer_id' => auth()->id(),
            'advance_amount' => $request->advance_amount,
            'buyer_message' => $request->buyer_message,
            'clarity_check_passed' => $property->clarity_score >= 40,
        ]);

        $property->update(['availability' => 'reserve']);

        AppNotification::send(
            $property->user_id,
            'Nouvelle demande de réservation',
            auth()->user()->name . " a demandé une réservation pour \"{$property->title}\"",
            'reservation_update', $reservation
        );

        return back()->with('success', 'Demande de réservation envoyée. Le vendeur va vous contacter.');
    }

    public function sellerRespond(Request $request, Reservation $reservation)
    {
        if ($reservation->property->user_id !== auth()->id()) abort(403);

        $request->validate([
            'action' => 'required|in:approve,reject',
            'seller_response' => 'required|string|min:10',
        ]);

        $status = $request->action === 'approve' ? 'seller_approved' : 'rejected';

        $reservation->update([
            'status' => $status,
            'seller_response' => $request->seller_response,
            'seller_responded_at' => now(),
        ]);

        if ($status === 'rejected') {
            $reservation->property->update(['availability' => 'disponible']);
        }

        AppNotification::send(
            $reservation->buyer_id,
            'Réponse du vendeur',
            "Réservation \"{$reservation->property->title}\" : " . $reservation->getStatusLabel(),
            'reservation_update', $reservation
        );

        return back()->with('success', 'Réponse enregistrée.');
    }
}
