<!DOCTYPE html>
<html lang="fr" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Connexion — ImmoClair</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
    <style>
        @keyframes kbLeft {
            0%   { transform: scale(1) translateX(0); }
            100% { transform: scale(1.08) translateX(-2%); }
        }
        .kb-img { animation: kbLeft 20s ease-out infinite alternate; }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(14px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .fu-1 { animation: fadeUp .45s .05s ease both; }
        .fu-2 { animation: fadeUp .45s .15s ease both; }
        .fu-3 { animation: fadeUp .45s .25s ease both; }
        .ic-field {
            width: 100%;
            border: 1.5px solid #D4C9B8;
            border-radius: .625rem;
            padding: .75rem 1rem;
            font-size: .875rem;
            background: #fff;
            color: #1C1C1E;
            outline: none;
            transition: border-color .18s;
        }
        .ic-field:focus { border-color: #1C1C1E; }
        .ic-field.err   { border-color: #8B2020; }
        .ic-btn {
            width: 100%;
            padding: .875rem;
            border-radius: .625rem;
            font-weight: 600;
            font-size: .875rem;
            cursor: pointer;
            border: none;
            background: #B5622A;
            color: #fff;
            transition: background .18s, transform .1s;
        }
        .ic-btn:hover   { background: #9E5525; }
        .ic-btn:active  { transform: scale(.98); }
        .ic-btn:disabled { opacity: .55; cursor: not-allowed; }
    </style>
</head>
<body style="background:#F7F4EF; font-family:'Inter',sans-serif;" class="min-h-screen" x-data>
<div class="min-h-screen flex">

    {{-- LEFT — image panel --}}
    <div class="hidden lg:flex lg:w-1/2 relative overflow-hidden flex-col justify-between p-12">
        @php
            $loginBg = \App\Models\PropertyMedia::where('file_path','like','%villa-almadies%')->first();
        @endphp
        <div class="kb-img absolute inset-0 bg-cover bg-center"
             style="background-image:url('{{ $loginBg ? asset('storage/'.$loginBg->file_path) : '' }}')"></div>
        <div class="absolute inset-0" style="background:rgba(20,18,16,0.70)"></div>

        {{-- Logo --}}
        <a href="{{ route('home') }}" class="relative z-10 flex items-center gap-3 w-fit">
            <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0" style="background:#B5622A">
                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                </svg>
            </div>
            <span class="font-display font-bold text-white text-xl">ImmoClair</span>
        </a>

        {{-- Quote + trust signals --}}
        <div class="relative z-10">
            <blockquote class="font-display text-white text-2xl font-bold leading-snug mb-5">
                "Un dossier vérifié,<br>c'est une transaction<br>qui dure."
            </blockquote>
            <p class="text-white/55 text-sm leading-relaxed mb-8">
                Rejoignez les acheteurs et vendeurs qui font<br>
                confiance à la transparence documentaire.
            </p>
            <div class="flex flex-col gap-2.5">
                @foreach([
                    ['Titre foncier analysé',    'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],
                    ['Aucun litige détecté',      'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z'],
                    ['Vendeur identifié',         'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
                ] as [$label, $path])
                <div class="flex items-center gap-2.5">
                    <div class="w-7 h-7 rounded-full flex items-center justify-center flex-shrink-0" style="background:rgba(181,98,42,0.25)">
                        <svg class="w-3.5 h-3.5" style="color:#B5622A" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $path }}"/>
                        </svg>
                    </div>
                    <span class="text-white/70 text-sm">{{ $label }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- RIGHT — form --}}
    <div class="w-full lg:w-1/2 flex items-center justify-center p-6 lg:p-14" style="background:#FEFCF8">
        <div class="w-full max-w-md">

            {{-- Mobile logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2 mb-8 lg:hidden">
                <div class="w-8 h-8 rounded-lg flex items-center justify-center" style="background:#1C1C1E">
                    <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/></svg>
                </div>
                <span class="font-display font-bold text-lg" style="color:#1C1C1E">ImmoClair</span>
            </a>

            <div class="fu-1">
                <p class="text-xs font-semibold tracking-widest uppercase mb-2" style="color:#B5622A">Accès membre</p>
                <h1 class="font-display text-3xl font-bold mb-1" style="color:#1C1C1E">Bon retour</h1>
                <p class="text-sm mb-8" style="color:#8A7968">Connectez-vous à votre espace ImmoClair</p>
            </div>

            @if(session('success'))
            <div class="alert-success mb-5">{{ session('success') }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}" id="login-form" class="space-y-5 fu-2">
                @csrf
                <div>
                    <label class="label">Adresse email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
                           class="ic-field @error('email') err @enderror"
                           placeholder="vous@exemple.com" autocomplete="email">
                    @error('email')
                        <p class="text-xs mt-1.5 flex items-center gap-1" style="color:#8B2020">
                            <svg class="w-3.5 h-3.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div x-data="{ show: false }">
                    <label class="label">Mot de passe</label>
                    <div class="relative">
                        <input :type="show ? 'text' : 'password'" name="password" required
                               class="ic-field pr-11" placeholder="••••••••" autocomplete="current-password">
                        <button type="button" @click="show = !show"
                                class="absolute right-3 top-1/2 -translate-y-1/2 transition-colors"
                                style="color:#8A7968" onmouseover="this.style.color='#1C1C1E'" onmouseout="this.style.color='#8A7968'">
                            <svg x-show="!show" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            <svg x-show="show" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <label class="flex items-center gap-2 cursor-pointer select-none">
                    <input type="checkbox" name="remember"
                           class="w-4 h-4 rounded" style="accent-color:#B5622A">
                    <span class="text-sm" style="color:#8A7968">Rester connecté</span>
                </label>

                <button type="submit" class="ic-btn" id="submit-btn">
                    <span id="btn-text">Se connecter</span>
                    <span id="btn-loader" class="hidden">Connexion en cours…</span>
                </button>
            </form>

            <p class="text-center text-sm mt-6 fu-3" style="color:#8A7968">
                Pas encore de compte ?
                <a href="{{ route('register') }}" class="font-semibold hover:underline" style="color:#1C1C1E">Créer un compte</a>
            </p>
            <p class="text-center mt-2">
                <a href="{{ route('home') }}" class="text-xs transition-colors" style="color:#8A7968" onmouseover="this.style.color='#1C1C1E'" onmouseout="this.style.color='#8A7968'">
                    Retour à l'accueil
                </a>
            </p>

            {{-- Demo accounts --}}
            <details class="mt-8 fu-3">
                <summary class="text-xs cursor-pointer select-none transition-colors" style="color:#8A7968" onmouseover="this.style.color='#1C1C1E'" onmouseout="this.style.color='#8A7968'">
                    Comptes de démonstration
                </summary>
                <div class="mt-3 rounded-xl overflow-hidden" style="border:1px solid #E8E0D4">
                    @foreach([
                        ['Admin',         'admin@immoclair.sn',    '#F0EDE8', '#1C1C1E'],
                        ['Vérificateur',  'verifier@immoclair.sn', '#F0EDE8', '#1C1C1E'],
                        ['Vendeur',       'promoteur@test.sn',     '#FEF3E2', '#C47A1E'],
                        ['Acheteur',      'acheteur@test.sn',      '#E8F4EE', '#2A6B48'],
                    ] as [$role, $email, $bg, $color])
                    <button type="button"
                            onclick="document.querySelector('[name=email]').value='{{ $email }}';document.querySelector('[name=password]').value='password'"
                            class="w-full flex items-center justify-between px-4 py-2.5 text-left transition-colors text-xs hover:opacity-80"
                            style="border-bottom:1px solid #E8E0D4; background:#FEFCF8">
                        <span class="px-2 py-0.5 rounded font-medium text-xs" style="background:{{ $bg }};color:{{ $color }}">{{ $role }}</span>
                        <span style="color:#8A7968;font-family:monospace">{{ $email }}</span>
                    </button>
                    @endforeach
                    <div class="px-4 py-2 text-xs" style="background:#F7F4EF;color:#8A7968">
                        Mot de passe : <strong style="color:#1C1C1E">password</strong>
                    </div>
                </div>
            </details>
        </div>
    </div>
</div>
<script>
document.getElementById('login-form').addEventListener('submit', function() {
    const btn = document.getElementById('submit-btn');
    document.getElementById('btn-text').classList.add('hidden');
    document.getElementById('btn-loader').classList.remove('hidden');
    btn.disabled = true;
});
</script>
</body>
</html>
