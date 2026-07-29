<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function showForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return back()->withErrors(['email' => 'Email ou mot de passe incorrect.'])->withInput($request->only('email'));
        }

        if (TwoFactorController::requiresTwoFactor($user)) {
            TwoFactorController::sendOtpCode($user);

            session([
                '2fa_user_id' => $user->id,
                '2fa_remember' => $request->boolean('remember'),
            ]);

            return redirect()->route('2fa.verify')
                ->with('success', 'Un code de vérification a été envoyé à ' . TwoFactorController::maskEmail($user->email));
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        AuditLog::record('user.login', $user);

        if ($user->isAdmin()) return redirect()->route('admin.dashboard');
        if ($user->isVerifier()) return redirect()->route('verifier.dashboard');
        if ($user->isSeller()) return redirect()->route('seller.dashboard');
        return redirect()->intended(route('properties.index'));
    }

    public function logout(Request $request)
    {
        AuditLog::record('user.logout', auth()->user());
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home')->with('success', 'Vous êtes déconnecté.');
    }
}
