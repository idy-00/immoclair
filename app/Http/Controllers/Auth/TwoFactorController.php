<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\OtpCode;
use App\Models\User;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class TwoFactorController extends Controller
{
    public function showVerifyForm()
    {
        if (!session('2fa_user_id')) {
            return redirect()->route('login');
        }

        return view('auth.two-factor');
    }

    public function verify(Request $request)
    {
        $request->validate([
            'code' => 'required|string|size:6',
        ]);

        $userId = session('2fa_user_id');
        if (!$userId) {
            return redirect()->route('login')->withErrors(['email' => 'Session expirée. Veuillez vous reconnecter.']);
        }

        $user = User::find($userId);
        if (!$user) {
            session()->forget(['2fa_user_id', '2fa_remember']);
            return redirect()->route('login')->withErrors(['email' => 'Utilisateur non trouvé.']);
        }

        $otp = OtpCode::where('user_id', $userId)
            ->where('purpose', 'two_factor')
            ->where('code', $request->code)
            ->where('used', false)
            ->where('expires_at', '>', now())
            ->first();

        if (!$otp) {
            return back()->withErrors(['code' => 'Code invalide ou expiré.']);
        }

        $otp->update(['used' => true]);

        $remember = session('2fa_remember', false);
        session()->forget(['2fa_user_id', '2fa_remember']);

        Auth::login($user, $remember);
        $request->session()->regenerate();

        AuditLog::record('user.login', $user, null, ['two_factor' => true]);

        if ($user->isAdmin()) return redirect()->route('admin.dashboard');
        if ($user->isVerifier()) return redirect()->route('verifier.dashboard');
        if ($user->isSeller()) return redirect()->route('seller.dashboard');
        return redirect()->intended(route('properties.index'));
    }

    public function resend()
    {
        $userId = session('2fa_user_id');
        if (!$userId) {
            return redirect()->route('login');
        }

        $user = User::find($userId);
        if (!$user) {
            return redirect()->route('login');
        }

        self::sendOtpCode($user);

        return back()->with('success', 'Un nouveau code a été envoyé à ' . self::maskEmail($user->email));
    }

    public static function requiresTwoFactor(User $user): bool
    {
        if (!$user->isSeller()) {
            return false;
        }
        return in_array($user->seller_type, ['mandataire', 'heritier']);
    }

    public static function sendOtpCode(User $user): OtpCode
    {
        OtpCode::where('user_id', $user->id)
            ->where('purpose', 'two_factor')
            ->where('used', false)
            ->update(['used' => true]);

        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $otp = OtpCode::create([
            'user_id' => $user->id,
            'code' => $code,
            'purpose' => 'two_factor',
            'expires_at' => now()->addMinutes(10),
        ]);

        Mail::send('emails.two-factor-code', ['user' => $user, 'code' => $code], function ($message) use ($user) {
            $message->to($user->email, $user->name)
                ->subject('ImmoClair - Code de vérification');
        });

        return $otp;
    }

    public static function maskEmail(string $email): string
    {
        $parts = explode('@', $email);
        $name = $parts[0];
        $domain = $parts[1] ?? '';

        if (strlen($name) <= 3) {
            $masked = $name[0] . '***';
        } else {
            $masked = substr($name, 0, 2) . str_repeat('*', strlen($name) - 3) . substr($name, -1);
        }

        return $masked . '@' . $domain;
    }
}
