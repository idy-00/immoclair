<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class RegisterController extends Controller
{
    public function showForm(Request $request)
    {
        $role = in_array($request->get('role'), ['buyer','seller']) ? $request->get('role') : 'buyer';
        return view('auth.register', compact('role'));
    }

    public function register(Request $request)
    {
        // Sanitize role and seller_type from hidden inputs
        $role = in_array($request->input('role'), ['buyer','seller']) ? $request->input('role') : 'buyer';

        $rules = [
            'name'     => 'required|string|max:255|min:2',
            'email'    => 'required|email:rfc,dns|max:255|unique:users,email',
            'phone'    => ['required','string','max:20','regex:/^\+?[0-9\s\-]{7,20}$/'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
            'terms'    => 'required|accepted',
        ];

        if ($role === 'seller') {
            $rules['seller_type']   = 'required|in:promoteur,agence,particulier,mandataire,heritier';
            $rules['company_name']  = 'nullable|string|max:255';
        }

        $messages = [
            'name.min'          => 'Le nom doit contenir au moins 2 caractères.',
            'email.unique'      => 'Cette adresse email est déjà utilisée.',
            'email.email'       => 'Adresse email invalide.',
            'phone.regex'       => 'Numéro de téléphone invalide.',
            'password.min'      => 'Le mot de passe doit contenir au moins 8 caractères.',
            'password.letters'  => 'Le mot de passe doit contenir des lettres.',
            'password.numbers'  => 'Le mot de passe doit contenir des chiffres.',
            'password.confirmed'=> 'Les mots de passe ne correspondent pas.',
            'seller_type.required' => 'Précisez votre type de vendeur.',
            'terms.accepted'    => 'Vous devez accepter les conditions d\'utilisation.',
        ];

        $validated = $request->validate($rules, $messages);

        // Double-check email uniqueness to prevent timing attacks
        if (User::where('email', $validated['email'])->exists()) {
            throw ValidationException::withMessages(['email' => 'Cette adresse email est déjà utilisée.']);
        }

        $user = new User([
            'name'         => trim($validated['name']),
            'email'        => strtolower(trim($validated['email'])),
            'phone'        => $validated['phone'],
            'password'     => Hash::make($validated['password']),
            'company_name' => $validated['company_name'] ?? null,
        ]);
        // Assign guarded privilege fields explicitly
        $user->role        = $role;
        $user->seller_type = $role === 'seller' ? ($validated['seller_type'] ?? null) : null;
        $user->status      = $role === 'buyer' ? 'verified' : 'pending';
        $user->save();

        AuditLog::record('user.registered', $user, [], ['role' => $user->role, 'seller_type' => $user->seller_type]);

        Auth::login($user);

        if ($user->role === 'buyer') {
            return redirect()->route('properties.index')
                ->with('success', 'Bienvenue sur ImmoClair, ' . $user->name . ' ! Découvrez nos biens vérifiés.');
        }

        return redirect()->route('seller.dashboard')
            ->with('info', 'Compte vendeur créé. Soumettez vos documents pour activer la publication.');
    }
}
