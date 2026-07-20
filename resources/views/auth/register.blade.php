<!DOCTYPE html>
<html lang="fr" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Inscription — ImmoClair</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
    <style>
        @keyframes kbRight {
            0%   { transform: scale(1) translateX(0) translateY(0); }
            100% { transform: scale(1.08) translateX(2%) translateY(-1%); }
        }
        .kb-reg { animation: kbRight 18s ease-out infinite alternate; }
        .ic-field {
            width: 100%; border: 1.5px solid #D4C9B8; border-radius: .625rem;
            padding: .75rem 1rem; font-size: .875rem; background: #fff;
            color: #1C1C1E; outline: none; transition: border-color .18s;
        }
        .ic-field:focus { border-color: #1C1C1E; }
        .ic-field.err   { border-color: #8B2020; }
        .ic-btn {
            width: 100%; padding: .875rem; border-radius: .625rem;
            font-weight: 600; font-size: .875rem; cursor: pointer; border: none;
            background: #B5622A; color: #fff; transition: background .18s, transform .1s;
        }
        .ic-btn:hover  { background: #9E5525; }
        .ic-btn:active { transform: scale(.98); }
        .role-card {
            flex: 1; border: 1.5px solid #E8E0D4; border-radius: 1rem;
            padding: 1.25rem 1rem; cursor: pointer; text-align: center;
            background: #FEFCF8; transition: all .2s;
        }
        .role-card:hover    { border-color: #1C1C1E; }
        .role-card.selected { border-color: #B5622A; background: #FEF3E2; box-shadow: 0 0 0 3px rgba(181,98,42,.12); }
        .seller-radio {
            display: flex; align-items: center; gap: .75rem;
            padding: .875rem 1rem; border: 1.5px solid #E8E0D4;
            border-radius: .75rem; cursor: pointer; background: #FEFCF8;
            transition: all .18s;
        }
        .seller-radio:hover { border-color: #1C1C1E; }
        .seller-radio input[type=radio]:checked ~ * { color: #1C1C1E; }
        .progress-track { background: #E8E0D4; height: 3px; border-radius: 9999px; overflow: hidden; }
        .progress-fill  { height: 100%; background: #B5622A; border-radius: 9999px; transition: width .4s ease; }
    </style>
</head>
<body style="background:#F7F4EF;font-family:'Inter',sans-serif" x-data="{
    role: '{{ old('role', $role) }}',
    step: 1,
    sellerType: '{{ old('seller_type','') }}',
    get maxStep() { return this.role === 'seller' ? 3 : 2; },
    get pct() { return Math.round(this.step / this.maxStep * 100); }
}">
<div class="min-h-screen flex">

    {{-- LEFT panel --}}
    <div class="hidden lg:flex lg:w-2/5 relative overflow-hidden flex-col justify-between p-12">
        @php $regBg = \App\Models\PropertyMedia::where('file_path','like','%programme%')->first(); @endphp
        <div class="kb-reg absolute inset-0 bg-cover bg-center"
             style="background-image:url('{{ $regBg ? asset('storage/'.$regBg->file_path) : '' }}')"></div>
        <div class="absolute inset-0" style="background:rgba(20,18,16,0.72)"></div>

        <a href="{{ route('home') }}" class="relative z-10 flex items-center gap-3 w-fit">
            <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0" style="background:#B5622A">
                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/></svg>
            </div>
            <span class="font-display font-bold text-white text-xl">ImmoClair</span>
        </a>

        <div class="relative z-10">
            <p class="text-xs font-semibold tracking-widest uppercase mb-4" style="color:#B5622A">Pourquoi s'inscrire</p>
            <div class="space-y-5">
                @foreach([
                    ['Score de clarté complet sur chaque bien', 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],
                    ['Visite physique ou vidéo depuis la diaspora', 'M15 10l4.553-2.069A1 1 0 0121 8.82V15.18a1 1 0 01-1.447.894L15 14M3 8a2 2 0 012-2h8a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V8z'],
                    ['Réservation sécurisée avec traçabilité', 'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z'],
                    ['Alertes sur les nouveaux biens', 'M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9'],
                ] as [$text, $svgPath])
                <div class="flex items-start gap-3">
                    <div class="w-7 h-7 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5" style="background:rgba(181,98,42,0.22)">
                        <svg class="w-3.5 h-3.5" style="color:#B5622A" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $svgPath }}"/>
                        </svg>
                    </div>
                    <p class="text-white/65 text-sm leading-snug">{{ $text }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- RIGHT panel — multi-step form --}}
    <div class="flex-1 flex items-start lg:items-center justify-center p-6 lg:p-14 overflow-y-auto" style="background:#FEFCF8">
        <div class="w-full max-w-lg py-8">

            {{-- Mobile logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2 mb-8 lg:hidden">
                <div class="w-8 h-8 rounded-lg flex items-center justify-center" style="background:#1C1C1E">
                    <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/></svg>
                </div>
                <span class="font-display font-bold" style="color:#1C1C1E">ImmoClair</span>
            </a>

            {{-- Progress --}}
            <div class="mb-8">
                <div class="flex justify-between items-center mb-2">
                    <span class="text-xs" style="color:#8A7968">Étape <span x-text="step"></span> / <span x-text="maxStep"></span></span>
                    <span class="text-xs font-medium" style="color:#B5622A" x-text="pct + '%'"></span>
                </div>
                <div class="progress-track">
                    <div class="progress-fill" :style="'width:'+pct+'%'"></div>
                </div>
            </div>

            <form method="POST" action="{{ route('register') }}" id="reg-form">
                @csrf
                <input type="hidden" name="role" :value="role">
                <input type="hidden" name="seller_type" :value="sellerType">

                {{-- Error banner from server --}}
                @if($errors->any() && old('name'))
                <div class="alert-error mb-5">
                    <strong>Veuillez corriger les erreurs :</strong>
                    <ul class="mt-1 list-disc list-inside">
                        @foreach($errors->all() as $e)
                            <li>{{ $e }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                {{-- STEP 1 — Role --}}
                <div x-show="step===1" x-transition:enter="transition ease-out duration-250" x-transition:enter-start="opacity-0 translate-x-3" x-transition:enter-end="opacity-100 translate-x-0">
                    <p class="text-xs font-semibold tracking-widest uppercase mb-1" style="color:#B5622A">Étape 1</p>
                    <h1 class="font-display text-3xl font-bold mb-1" style="color:#1C1C1E">Rejoindre ImmoClair</h1>
                    <p class="text-sm mb-7" style="color:#8A7968">Quel est votre profil ?</p>

                    <div class="flex gap-4 mb-7">
                        <button type="button" @click="role='buyer'" :class="role==='buyer'?'selected':''" class="role-card">
                            <div class="flex justify-center mb-3">
                                <svg class="w-7 h-7" style="color:#1C1C1E" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </div>
                            <div class="font-semibold text-sm" style="color:#1C1C1E">Je cherche à acheter</div>
                            <div class="text-xs mt-1" style="color:#8A7968">Acheteur / Investisseur</div>
                        </button>
                        <button type="button" @click="role='seller'" :class="role==='seller'?'selected':''" class="role-card">
                            <div class="flex justify-center mb-3">
                                <svg class="w-7 h-7" style="color:#1C1C1E" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                                </svg>
                            </div>
                            <div class="font-semibold text-sm" style="color:#1C1C1E">J'ai un bien à vendre</div>
                            <div class="text-xs mt-1" style="color:#8A7968">Vendeur / Promoteur</div>
                        </button>
                    </div>

                    <div x-show="role==='seller'" x-transition class="mb-6 space-y-2">
                        <p class="text-sm font-medium mb-3" style="color:#1C1C1E">Votre profil vendeur :</p>
                        @foreach([
                            ['promoteur', 'Promoteur immobilier',  'Société, programme neuf'],
                            ['agence',    'Agence immobilière',     'Avec mandat de vente'],
                            ['particulier','Particulier propriétaire','Vente directe'],
                            ['mandataire','Mandataire / Représentant','Avec procuration'],
                            ['heritier',  'Héritier / Ayant droit', 'Succession'],
                        ] as [$val, $label, $desc])
                        <label class="seller-radio" :style="sellerType==='{{ $val }}' ? 'border-color:#B5622A;background:#FEF3E2' : ''">
                            <input type="radio" name="_st_vis" value="{{ $val }}"
                                   @change="sellerType='{{ $val }}'"
                                   {{ old('seller_type') === $val ? 'checked' : '' }}
                                   class="flex-shrink-0" style="accent-color:#B5622A">
                            <div>
                                <div class="text-sm font-medium" style="color:#1C1C1E">{{ $label }}</div>
                                <div class="text-xs" style="color:#8A7968">{{ $desc }}</div>
                            </div>
                        </label>
                        @endforeach
                    </div>

                    <button type="button"
                            @click="if(role==='seller'&&!sellerType){alert('Précisez votre type de vendeur');return;} step=2"
                            class="ic-btn">
                        Continuer
                    </button>
                </div>

                {{-- STEP 2 — Identity --}}
                <div x-show="step===2" x-transition:enter="transition ease-out duration-250" x-transition:enter-start="opacity-0 translate-x-3" x-transition:enter-end="opacity-100 translate-x-0">
                    <button type="button" @click="step=1" class="flex items-center gap-1.5 text-xs mb-6 transition-colors" style="color:#8A7968" onmouseover="this.style.color='#1C1C1E'" onmouseout="this.style.color='#8A7968'">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                        Retour
                    </button>
                    <p class="text-xs font-semibold tracking-widest uppercase mb-1" style="color:#B5622A">Étape 2</p>
                    <h2 class="font-display text-2xl font-bold mb-1" style="color:#1C1C1E">Vos informations</h2>
                    <p class="text-sm mb-6" style="color:#8A7968">Toutes les données sont sécurisées.</p>

                    <div class="space-y-4">
                        <div>
                            <label class="label">Nom complet *</label>
                            <input type="text" name="name" value="{{ old('name') }}" required
                                   class="ic-field @error('name') err @enderror"
                                   placeholder="Prénom Nom" autocomplete="name">
                            @error('name')<p class="text-xs mt-1" style="color:#8B2020">{{ $message }}</p>@enderror
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="label">Email *</label>
                                <input type="email" name="email" value="{{ old('email') }}" required
                                       class="ic-field @error('email') err @enderror"
                                       placeholder="vous@email.com" autocomplete="email">
                                @error('email')<p class="text-xs mt-1" style="color:#8B2020">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="label">Téléphone *</label>
                                <input type="text" name="phone" value="{{ old('phone') }}" required
                                       class="ic-field @error('phone') err @enderror"
                                       placeholder="+221 77 000 00 00" autocomplete="tel">
                                @error('phone')<p class="text-xs mt-1" style="color:#8B2020">{{ $message }}</p>@enderror
                            </div>
                        </div>
                        <div x-show="role==='seller'">
                            <label class="label">Société / Agence</label>
                            <input type="text" name="company_name" value="{{ old('company_name') }}"
                                   class="ic-field" placeholder="Nom de votre entreprise (optionnel)">
                        </div>
                    </div>

                    <button type="button" @click="step=maxStep" class="ic-btn mt-6">Continuer</button>
                </div>

                {{-- STEP 3 — Password --}}
                <div x-show="step===maxStep" x-transition:enter="transition ease-out duration-250" x-transition:enter-start="opacity-0 translate-x-3" x-transition:enter-end="opacity-100 translate-x-0">
                    <button type="button" @click="step=2" class="flex items-center gap-1.5 text-xs mb-6 transition-colors" style="color:#8A7968" onmouseover="this.style.color='#1C1C1E'" onmouseout="this.style.color='#8A7968'">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                        Retour
                    </button>
                    <p class="text-xs font-semibold tracking-widest uppercase mb-1" style="color:#B5622A">Étape <span x-text="maxStep"></span></p>
                    <h2 class="font-display text-2xl font-bold mb-1" style="color:#1C1C1E">Sécurisez votre compte</h2>
                    <p class="text-sm mb-6" style="color:#8A7968">Choisissez un mot de passe robuste.</p>

                    <div class="space-y-4" x-data="{ show:false, show2:false, pwd:'', get strength() {
                        if(!this.pwd.length) return 0;
                        if(this.pwd.length<6) return 1;
                        if(this.pwd.length>=8 && /[A-Z]/.test(this.pwd) && /[0-9]/.test(this.pwd)) return 3;
                        if(this.pwd.length>=8) return 2;
                        return 1;
                    }}">
                        <div>
                            <label class="label">Mot de passe *</label>
                            <div class="relative">
                                <input :type="show?'text':'password'" name="password" required
                                       class="ic-field @error('password') err @enderror pr-11"
                                       x-model="pwd" placeholder="Min. 8 caractères" autocomplete="new-password">
                                <button type="button" @click="show=!show" class="absolute right-3 top-1/2 -translate-y-1/2" style="color:#8A7968">
                                    <svg x-show="!show" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    <svg x-show="show" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                                </button>
                            </div>
                            <div class="flex gap-1 mt-2" x-show="pwd.length>0">
                                <div class="h-1 flex-1 rounded-full transition-colors"
                                     :style="strength>=1 ? 'background:'+(strength===1?'#8B2020':strength===2?'#C47A1E':'#2A6B48') : 'background:#E8E0D4'"></div>
                                <div class="h-1 flex-1 rounded-full transition-colors"
                                     :style="strength>=2 ? 'background:'+(strength===2?'#C47A1E':'#2A6B48') : 'background:#E8E0D4'"></div>
                                <div class="h-1 flex-1 rounded-full transition-colors"
                                     :style="strength>=3 ? 'background:#2A6B48' : 'background:#E8E0D4'"></div>
                                <span class="text-xs ml-1"
                                      :style="strength===1?'color:#8B2020':strength===2?'color:#C47A1E':'color:#2A6B48'"
                                      x-text="strength===1?'Faible':strength===2?'Moyen':'Fort'"></span>
                            </div>
                            @error('password')<p class="text-xs mt-1" style="color:#8B2020">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="label">Confirmer *</label>
                            <div class="relative">
                                <input :type="show2?'text':'password'" name="password_confirmation" required
                                       class="ic-field pr-11" placeholder="Répétez" autocomplete="new-password">
                                <button type="button" @click="show2=!show2" class="absolute right-3 top-1/2 -translate-y-1/2" style="color:#8A7968">
                                    <svg x-show="!show2" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <label class="flex items-start gap-2.5 mt-5 cursor-pointer">
                        <input type="checkbox" name="terms" value="1" required
                               class="mt-0.5 w-4 h-4 rounded flex-shrink-0" style="accent-color:#B5622A">
                        <span class="text-xs leading-relaxed" style="color:#8A7968">
                            J'accepte les
                            <a href="{{ route('pages.cgu') }}" target="_blank" class="underline" style="color:#1C1C1E">CGU</a>
                            et la
                            <a href="{{ route('pages.privacy') }}" target="_blank" class="underline" style="color:#1C1C1E">politique de confidentialité</a>.
                        </span>
                    </label>
                    @error('terms')<p class="text-xs mt-1" style="color:#8B2020">{{ $message }}</p>@enderror

                    <div x-show="role==='seller'" class="mt-4 alert-warning">
                        <div class="flex items-start gap-2">
                            <svg class="w-4 h-4 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>Les comptes vendeurs sont validés manuellement sous 24–48h. Préparez vos justificatifs d'identité.</span>
                        </div>
                    </div>

                    <button type="submit" class="ic-btn mt-5">Créer mon compte</button>
                </div>
            </form>

            <p class="text-center text-sm mt-6" style="color:#8A7968">
                Déjà un compte ?
                <a href="{{ route('login') }}" class="font-semibold hover:underline" style="color:#1C1C1E">Se connecter</a>
            </p>
            <p class="text-center mt-2">
                <a href="{{ route('home') }}" class="text-xs transition-colors" style="color:#8A7968" onmouseover="this.style.color='#1C1C1E'" onmouseout="this.style.color='#8A7968'">Retour à l'accueil</a>
            </p>
        </div>
    </div>
</div>
</body>
</html>
