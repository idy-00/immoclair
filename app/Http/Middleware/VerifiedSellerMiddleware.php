<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class VerifiedSellerMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();

        if (!$user || $user->role !== 'seller') {
            return redirect()->route('login');
        }

        if ($user->status !== 'verified') {
            return redirect()->route('seller.pending')
                ->with('warning', 'Votre compte vendeur est en attente de validation. Vous ne pouvez pas publier de biens pour le moment.');
        }

        return $next($request);
    }
}
