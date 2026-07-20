<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\AuditLog;
use App\Models\AppNotification;
use Illuminate\Http\Request;

class UserAdminController extends Controller
{
    public function index(Request $request)
    {
        $role = $request->get('role', 'seller');
        $status = $request->get('status');

        $query = User::query();
        if ($role !== 'all') $query->where('role', $role);
        if ($status) $query->where('status', $status);

        $users = $query->latest()->paginate(20);
        return view('admin.users.index', compact('users', 'role', 'status'));
    }

    public function show(User $user)
    {
        $user->load(['sellerDocuments', 'properties.coverPhoto']);
        return view('admin.users.show', compact('user'));
    }

    public function verify(User $user)
    {
        $user->status = 'verified';
        $user->verified_at = now();
        $user->verified_by = auth()->id();
        $user->save();

        AuditLog::record('user.verified', $user);

        AppNotification::send($user->id, 'Compte vérifié !',
            'Votre compte vendeur a été vérifié. Vous pouvez maintenant publier des biens.',
            'account_verified', $user);

        return back()->with('success', 'Compte vérifié.');
    }

    public function reject(Request $request, User $user)
    {
        $request->validate(['reason' => 'required|string']);

        $user->status = 'rejected';
        $user->save();

        AppNotification::send($user->id, 'Compte rejeté',
            "Votre compte n'a pas été validé : {$request->reason}",
            'account_rejected', $user);

        AuditLog::record('user.rejected', $user);
        return back()->with('success', 'Compte rejeté.');
    }

    public function suspend(User $user)
    {
        $user->status = 'suspended';
        $user->save();
        AuditLog::record('user.suspended', $user);
        return back()->with('success', 'Compte suspendu.');
    }
}
