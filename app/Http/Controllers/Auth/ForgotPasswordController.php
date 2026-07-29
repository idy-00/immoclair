<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ForgotPasswordController extends Controller
{
    public function showForm()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ], [
            'email.required' => 'Veuillez entrer votre adresse email.',
            'email.email' => 'Adresse email invalide.',
        ]);

        $user = User::where('email', strtolower(trim($request->email)))->first();

        if (!$user) {
            return back()->with('status', 'Si cette adresse existe dans notre système, un email de réinitialisation a été envoyé.');
        }

        $token = Str::random(64);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            [
                'token' => Hash::make($token),
                'created_at' => now(),
            ]
        );

        try {
            Mail::send('emails.password-reset', [
                'user' => $user,
                'token' => $token,
                'resetUrl' => route('password.reset', ['token' => $token, 'email' => $user->email]),
            ], function ($message) use ($user) {
                $message->to($user->email, $user->name)
                        ->subject('Réinitialisation de votre mot de passe — ImmoClair');
            });
        } catch (\Exception $e) {
            report($e);
        }

        return back()->with('status', 'Si cette adresse existe dans notre système, un email de réinitialisation a été envoyé.');
    }
}
