<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $user = Auth::user();
            AuditLog::record('user.login', $user);

            if ($user->isAdmin()) return redirect()->route('admin.dashboard');
            if ($user->isVerifier()) return redirect()->route('verifier.dashboard');
            if ($user->isSeller()) return redirect()->route('seller.dashboard');
            return redirect()->intended(route('properties.index'));
        }

        return back()->withErrors(['email' => 'Email ou mot de passe incorrect.'])->withInput($request->only('email'));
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
