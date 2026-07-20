<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\Report;
use App\Models\AppNotification;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function store(Request $request, Property $property)
    {
        $request->validate([
            'reason' => 'required|in:faux_document,prix_trompeur,double_publication,vendeur_non_autorise,bien_inexistant,arnaque,other',
            'description' => 'required|string|min:20|max:1000',
        ]);

        Report::create([
            'property_id' => $property->id,
            'reporter_id' => auth()->id(),
            'reason' => $request->reason,
            'description' => $request->description,
        ]);

        // Notify admins
        $admins = \App\Models\User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            AppNotification::send($admin->id, 'Signalement reçu',
                "Bien \"{$property->title}\" signalé : " . (new Report(['reason' => $request->reason]))->getReasonLabel(),
                'report_update', $property);
        }

        return back()->with('success', 'Signalement envoyé. Notre équipe va examiner cette annonce.');
    }
}
