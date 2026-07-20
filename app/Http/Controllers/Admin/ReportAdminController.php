<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\Property;
use App\Models\AppNotification;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class ReportAdminController extends Controller
{
    public function index(Request $request)
    {
        $query = Report::with(['property', 'reporter']);

        if ($request->status && $request->status !== 'all') {
            $query->where('status', $request->status);
        } else {
            $query->where('status', 'pending');
        }

        $reports = $query->latest()->paginate(20);

        $stats = [
            'pending' => Report::where('status', 'pending')->count(),
            'investigating' => Report::where('status', 'investigating')->count(),
            'resolved' => Report::where('status', 'resolved')->count(),
            'dismissed' => Report::where('status', 'dismissed')->count(),
        ];

        return view('admin.reports.index', compact('reports', 'stats'));
    }

    public function show(Report $report)
    {
        $report->load(['property.seller', 'property.coverPhoto', 'reporter']);

        $relatedReports = Report::where('property_id', $report->property_id)
            ->where('id', '!=', $report->id)->with('reporter')->get();

        return view('admin.reports.show', compact('report', 'relatedReports'));
    }

    public function process(Request $request, Report $report)
    {
        $request->validate([
            'action' => 'required|in:investigate,resolve,dismiss,suspend_property,ban_seller',
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        $action = $request->action;
        $report->admin_notes = $request->admin_notes;
        $report->handled_by = auth()->id();
        $report->handled_at = now();

        switch ($action) {
            case 'investigate':
                $report->status = 'investigating';
                break;

            case 'resolve':
                $report->status = 'resolved';
                AppNotification::send($report->reporter_id, 'Signalement traité',
                    'Votre signalement concernant "' . ($report->property->title ?? 'un bien') . '" a été traité.',
                    'report_update', $report->property);
                break;

            case 'dismiss':
                $report->status = 'dismissed';
                AppNotification::send($report->reporter_id, 'Signalement classé',
                    'Après examen, votre signalement n\'a pas donné lieu à une action.',
                    'report_update', $report->property);
                break;

            case 'suspend_property':
                $report->status = 'resolved';
                if ($report->property) {
                    $report->property->update([
                        'status' => 'suspended',
                        'availability' => 'suspendu',
                        'admin_notes' => 'Suspendu suite au signalement #' . $report->id,
                    ]);
                    AppNotification::send($report->property->user_id, 'Bien suspendu',
                        'Votre bien "' . $report->property->title . '" a été suspendu suite à un signalement.',
                        'property_suspended', $report->property);
                }
                break;

            case 'ban_seller':
                $report->status = 'resolved';
                if ($report->property && $report->property->seller) {
                    $seller = $report->property->seller;
                    $seller->status = 'suspended';
                    $seller->save();
                    Property::where('user_id', $seller->id)->where('status', 'published')
                        ->update(['status' => 'suspended', 'availability' => 'suspendu']);
                    AppNotification::send($seller->id, 'Compte suspendu',
                        'Votre compte a été suspendu suite à un signalement confirmé.',
                        'account_suspended');
                }
                break;
        }

        $report->save();

        AuditLog::record('report_' . $action, $report);

        return redirect()->route('admin.reports.index')
            ->with('success', 'Signalement traité avec succès.');
    }
}
