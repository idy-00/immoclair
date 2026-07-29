@extends('layouts.app')
@section('title', 'Accueil')
@section('meta_description', 'Achetez ou louez un bien immobilier au Sénégal en toute sécurité. ImmoClair vérifie les documents et vous donne un score de clarté avant tout engagement.')

@section('content')

{{-- ===================== HERO ===================== --}}
<section class="relative overflow-hidden flex items-center" style="height:100vh; min-height:600px;">

    {{-- Ken-Burns slides — vraies photos hero-drone Unsplash --}}
    @php
        $heroImages = \App\Models\PropertyMedia::where('file_path','like','%hero-drone%')
            ->orWhere('file_path','like','%villa-almadies%')
            ->orWhere('file_path','like','%programme-1%')
            ->limit(3)
            ->get();
    @endphp
    <div class="hero-slides absolute inset-0">
        @for($i = 0; $i < 3; $i++)
        @php $media = $heroImages->get($i); @endphp
        <div class="hero-slide absolute inset-0 {{ $i === 0 ? 'active' : '' }}"
             style="background-image: url('{{ $media ? asset('storage/'.$media->file_path) : 'https://picsum.photos/seed/'.($i*37+11).'/1920/1080' }}');
                    background-size: cover; background-position: center;">
        </div>
        @endfor
    </div>

    {{-- Flat warm-dark overlay — no gradient --}}
    <div class="absolute inset-0 z-10" style="background: rgba(20,18,16,0.68);"></div>

    {{-- Content --}}
    <div class="relative z-20 max-w-7xl mx-auto px-6 lg:px-8 w-full">
        <div class="max-w-2xl">

            {{-- Copper label --}}
            <p class="hero-fade-in text-xs font-semibold tracking-widest uppercase mb-5"
               style="color:#B5622A; animation-delay:.1s; letter-spacing:.15em;">
                Marché immobilier sénégalais
            </p>

            <h1 class="hero-fade-in font-display font-bold text-white leading-tight mb-6"
                style="font-size: clamp(2.8rem, 6vw, 4.5rem); line-height:1.06; animation-delay:.2s;">
                Achetez ou louez<br>en toute clarté
            </h1>

            <p class="hero-fade-in text-white/70 leading-relaxed mb-8 max-w-xl"
               style="font-size:17px; animation-delay:.35s;">
                Avant de signer quoi que ce soit — vérifiez. ImmoClair analyse
                les documents, détecte les risques et vous donne un score de
                clarté sur chaque bien.
            </p>

            {{-- Search bar --}}
            <form action="{{ route('properties.index') }}" method="GET"
                  class="hero-fade-in bg-white rounded-2xl p-1.5"
                  style="animation-delay:.5s; box-shadow: 0 2px 12px rgba(0,0,0,0.18);"
                  x-data="{ mode: 'vente' }">

                {{-- Transaction type toggle --}}
                <div class="flex gap-1 p-1 rounded-xl mb-1.5" style="background:#F7F4EF;">
                    <button type="button" @click="mode = 'vente'"
                            :class="mode === 'vente' ? 'bg-white shadow-sm' : ''"
                            class="flex-1 py-2 text-xs font-semibold rounded-lg transition-all"
                            :style="mode === 'vente' ? 'color:#1C1C1E' : 'color:#8A7968'">
                        Acheter
                    </button>
                    <button type="button" @click="mode = 'location'"
                            :class="mode === 'location' ? 'text-white' : ''"
                            :style="mode === 'location' ? 'background:#B5622A; color:white' : 'color:#8A7968'"
                            class="flex-1 py-2 text-xs font-semibold rounded-lg transition-all">
                        Louer
                    </button>
                </div>
                <input type="hidden" name="transaction_type" :value="mode === 'location' ? 'location' : ''">

                <div class="flex flex-col sm:flex-row gap-1.5">
                    {{-- Text search --}}
                    <div class="flex-1 flex items-center gap-2 px-4">
                        <svg class="shrink-0" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="#8A7968" stroke-width="2">
                            <circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="M21 21l-4.35-4.35"/>
                        </svg>
                        <input type="text" name="search" placeholder="Quartier, ville, type de bien…"
                               class="w-full py-3 text-sm placeholder-gray-400 focus:outline-none bg-transparent"
                               style="color:#1C1C1E;">
                    </div>

                    {{-- Selects + Submit --}}
                    <div class="flex gap-1.5 px-2 sm:px-0">
                        <select name="city"
                                class="px-3 py-3 text-sm rounded-xl focus:outline-none transition-colors border-0"
                                style="background:#F7F4EF; color:#1C1C1E;">
                            <option value="">Ville</option>
                            <option>Dakar</option>
                            <option>Thiès</option>
                            <option>Saint-Louis</option>
                            <option>Diamniadio</option>
                        </select>
                        <select name="property_type"
                                class="px-3 py-3 text-sm rounded-xl focus:outline-none transition-colors border-0"
                                style="background:#F7F4EF; color:#1C1C1E;">
                            <option value="">Type</option>
                            <option value="terrain">Terrain</option>
                            <option value="maison">Maison</option>
                            <option value="villa">Villa</option>
                            <option value="appartement">Appt.</option>
                            <option value="local_commercial">Commercial</option>
                            <option value="bureau">Bureau</option>
                        </select>
                        <button type="submit"
                                class="btn-copper px-6 py-3 rounded-xl text-white text-sm font-semibold whitespace-nowrap transition-all hover:opacity-90 active:scale-95"
                                style="background:#B5622A;">
                            Rechercher
                        </button>
                    </div>
                </div>
            </form>

            {{-- Quick-filter pills --}}
            <div class="hero-fade-in flex flex-wrap gap-2 mt-5" style="animation-delay:.65s;">
                @foreach(['Terrains'=>'terrain','Villas'=>'villa','Appartements'=>'appartement'] as $lbl => $type)
                <a href="{{ route('properties.index') }}?property_type={{ $type }}"
                   class="px-3 py-1.5 border text-xs rounded-full transition-colors"
                   style="background:rgba(255,255,255,0.08); border-color:rgba(255,255,255,0.22); color:rgba(255,255,255,0.80);">
                    {{ $lbl }}
                </a>
                @endforeach
                <a href="{{ route('properties.index') }}?transaction_type=location"
                   class="px-3 py-1.5 border text-xs rounded-full transition-colors"
                   style="background:rgba(181,98,42,0.22); border-color:rgba(181,98,42,0.45); color:rgba(255,200,160,0.95);">
                    À louer
                </a>
                <a href="{{ route('properties.index') }}?clarity_level=eleve"
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 border text-xs rounded-full transition-colors"
                   style="background:rgba(42,107,72,0.18); border-color:rgba(42,107,72,0.40); color:rgba(180,240,200,0.90);">
                    <svg width="11" height="11" viewBox="0 0 12 12" fill="none">
                        <path d="M2 6.5l2.8 2.8 5-5.6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Score vérifié
                </a>
            </div>
        </div>
    </div>

    {{-- Slide dots --}}
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 z-20 flex gap-2">
        @foreach([0,1,2] as $i)
        <button class="hero-dot rounded-full transition-all"
                style="height:8px; width:{{ $i===0 ? '24px' : '8px' }}; background:{{ $i===0 ? 'white' : 'rgba(255,255,255,0.35)' }};"
                data-idx="{{ $i }}"></button>
        @endforeach
    </div>

</section>

{{-- ===================== STATS STRIP ===================== --}}
<section style="background:white; border-bottom:1px solid #E8E0D4;">
    <div class="max-w-7xl mx-auto px-6 lg:px-8 py-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">

            {{-- Biens publiés --}}
            <div class="flex flex-col items-center gap-2">
                <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="#8A7968" stroke-width="1.5">
                    <rect x="3" y="7" width="18" height="14" rx="1.5"/>
                    <path d="M8 21V7m8 14V7M3 11h18M7 3h10"/>
                </svg>
                <div class="font-bold" style="font-size:32px; color:#1C1C1E; line-height:1;">
                    {{ $stats['properties'] }}
                </div>
                <div class="text-xs" style="color:#8A7968;">Biens publiés</div>
            </div>

            {{-- Vendeurs vérifiés --}}
            <div class="flex flex-col items-center gap-2">
                <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="#8A7968" stroke-width="1.5">
                    <path d="M17 21v-1.5A3.5 3.5 0 0013.5 16h-3A3.5 3.5 0 007 19.5V21"/>
                    <circle cx="12" cy="9" r="3.5"/>
                    <path d="M20 8v6m-3-3h6" stroke-width="1.4"/>
                </svg>
                <div class="font-bold" style="font-size:32px; color:#1C1C1E; line-height:1;">
                    {{ $stats['sellers'] }}
                </div>
                <div class="text-xs" style="color:#8A7968;">Vendeurs vérifiés</div>
            </div>

            {{-- Villes couvertes --}}
            <div class="flex flex-col items-center gap-2">
                <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="#8A7968" stroke-width="1.5">
                    <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/>
                    <circle cx="12" cy="9" r="2.5"/>
                </svg>
                <div class="font-bold" style="font-size:32px; color:#1C1C1E; line-height:1;">
                    {{ $stats['cities'] }}
                </div>
                <div class="text-xs" style="color:#8A7968;">Villes couvertes</div>
            </div>

            {{-- Score Élevé --}}
            <div class="flex flex-col items-center gap-2">
                <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="#8A7968" stroke-width="1.5">
                    <circle cx="12" cy="12" r="9"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.5 12.5l2.5 2.5 4.5-5"/>
                </svg>
                <div class="font-bold" style="font-size:32px; color:#1C1C1E; line-height:1;">
                    {{ $stats['verified_high'] }}
                </div>
                <div class="text-xs" style="color:#8A7968;">Score Élevé</div>
            </div>

        </div>
    </div>
</section>

{{-- ===================== HOW IT WORKS ===================== --}}
<section class="py-20" style="background:#F7F4EF;">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">

        <div class="text-center mb-14">
            <p class="text-xs font-semibold tracking-widest uppercase mb-3" style="color:#B5622A;">
                Notre approche
            </p>
            <h2 class="font-display text-4xl font-bold mb-3" style="color:#1C1C1E;">
                Trois étapes pour acheter sereinement
            </h2>
            <p class="text-sm leading-relaxed max-w-xl mx-auto" style="color:#8A7968;">
                ImmoClair n'est pas un simple annuaire. C'est un processus de vérification rigoureux à chaque étape.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

            {{-- Step 1: Explorez --}}
            <div class="relative rounded-2xl p-8 border" style="background:#FEFCF8; border-color:#E8E0D4;">
                <span class="absolute top-7 right-8 font-display font-bold select-none"
                      style="font-size:48px; color:rgba(138,121,104,0.10); line-height:1;">01</span>
                <div class="mb-5">
                    <svg width="28" height="28" fill="none" viewBox="0 0 24 24" stroke="#1C1C1E" stroke-width="1.6">
                        <circle cx="11" cy="11" r="7"/>
                        <path stroke-linecap="round" d="M21 21l-4.35-4.35"/>
                    </svg>
                </div>
                <h3 class="font-display text-xl font-bold mb-2" style="color:#1C1C1E;">Explorez</h3>
                <p class="text-sm leading-relaxed" style="color:#8A7968;">
                    Recherchez par zone, budget, type de bien. Le filtre "Score élevé" vous montre uniquement
                    les biens avec un dossier complet vérifié par notre équipe.
                </p>
            </div>

            {{-- Step 2: Vérifiez --}}
            <div class="relative rounded-2xl p-8 border" style="background:#FEFCF8; border-color:#E8E0D4;">
                <span class="absolute top-7 right-8 font-display font-bold select-none"
                      style="font-size:48px; color:rgba(138,121,104,0.10); line-height:1;">02</span>
                <div class="mb-5">
                    <svg width="28" height="28" fill="none" viewBox="0 0 24 24" stroke="#1C1C1E" stroke-width="1.6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M9 12h6m-3-3v6M5 5h14a1 1 0 011 1v12a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 15.5l2.5 2.5 4.5-5" stroke-width="1.5"/>
                    </svg>
                </div>
                <h3 class="font-display text-xl font-bold mb-2" style="color:#1C1C1E;">Vérifiez</h3>
                <p class="text-sm leading-relaxed" style="color:#8A7968;">
                    Titre foncier, cadastre, identité vendeur, absence d'hypothèque… Notre équipe analyse
                    chaque document soumis et publie un score transparent.
                </p>
            </div>

            {{-- Step 3: Engagez-vous --}}
            <div class="relative rounded-2xl p-8 border" style="background:#FEFCF8; border-color:#E8E0D4;">
                <span class="absolute top-7 right-8 font-display font-bold select-none"
                      style="font-size:48px; color:rgba(138,121,104,0.10); line-height:1;">03</span>
                <div class="mb-5">
                    <svg width="28" height="28" fill="none" viewBox="0 0 24 24" stroke="#1C1C1E" stroke-width="1.6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M9 12.5c0 0 .5 1.5 3 1.5s3-1.5 3-1.5M7.5 8.5A4.5 4.5 0 0112 6a4.5 4.5 0 014.5 2.5"/>
                        <path stroke-linecap="round"
                              d="M4 17c1-2 2.5-3 4.5-3h7c2 0 3.5 1 4.5 3"/>
                        <rect x="3" y="3" width="18" height="18" rx="3" stroke-width="1.4"/>
                    </svg>
                </div>
                <h3 class="font-display text-xl font-bold mb-2" style="color:#1C1C1E;">Engagez-vous</h3>
                <p class="text-sm leading-relaxed" style="color:#8A7968;">
                    Demandez une visite physique ou vidéo (idéal diaspora). Réservez uniquement si le score
                    de clarté est suffisant. Finalisez avec un notaire.
                </p>
            </div>

        </div>
    </div>
</section>

{{-- ===================== CLARITY EXPLAINER ===================== --}}
<section class="py-20" style="background:white;">
    <div class="max-w-6xl mx-auto px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">

            {{-- Left: text --}}
            <div>
                <p class="text-xs font-semibold tracking-widest uppercase mb-3" style="color:#B5622A;">
                    Ce qui nous différencie
                </p>
                <h2 class="font-display text-4xl font-bold leading-tight mb-5" style="color:#1C1C1E;">
                    Le score de clarté :<br>un indicateur simple,<br>une décision éclairée
                </h2>
                <p class="leading-relaxed mb-5 text-sm" style="color:#6B6560;">
                    Notre équipe évalue 10 critères documentaires et de conformité pour chaque bien.
                    Résultat : un score sur 100 et un niveau immédiatement lisible.
                    Pas de jargon, pas de surprise.
                </p>
                <div class="legal-notice">
                    ImmoClair ne remplace ni le notaire, ni l'avocat, ni les autorités foncières.
                    Le score est une aide à la décision — consultez toujours un professionnel avant tout acte.
                </div>
            </div>

            {{-- Right: clarity bars --}}
            <div class="space-y-4">

                <div class="flex items-start gap-4 p-5 rounded-2xl border" style="background:#F7F4EF; border-color:#E8E0D4;">
                    <span class="clarity-high px-3 py-1.5 rounded-full text-xs font-semibold shrink-0">
                        Élevé · 70–100
                    </span>
                    <div class="flex-1">
                        <div class="h-2 rounded-full overflow-hidden mb-2" style="background:#D4C9B8;">
                            <div class="h-full rounded-full clarity-bar-fill-high" style="width:88%;"></div>
                        </div>
                        <p class="text-xs" style="color:#8A7968;">
                            Documents complets, identité vérifiée, aucun litige détecté. Dossier prêt pour le notaire.
                        </p>
                    </div>
                </div>

                <div class="flex items-start gap-4 p-5 rounded-2xl border" style="background:#F7F4EF; border-color:#E8E0D4;">
                    <span class="clarity-medium px-3 py-1.5 rounded-full text-xs font-semibold shrink-0">
                        Moyen · 40–69
                    </span>
                    <div class="flex-1">
                        <div class="h-2 rounded-full overflow-hidden mb-2" style="background:#D4C9B8;">
                            <div class="h-full rounded-full clarity-bar-fill-medium" style="width:55%;"></div>
                        </div>
                        <p class="text-xs" style="color:#8A7968;">
                            Documents partiels ou en cours de complétion. Prudence recommandée — demandez des compléments.
                        </p>
                    </div>
                </div>

                <div class="flex items-start gap-4 p-5 rounded-2xl border" style="background:#F7F4EF; border-color:#E8E0D4;">
                    <span class="clarity-low px-3 py-1.5 rounded-full text-xs font-semibold shrink-0">
                        Faible · 0–39
                    </span>
                    <div class="flex-1">
                        <div class="h-2 rounded-full overflow-hidden mb-2" style="background:#D4C9B8;">
                            <div class="h-full rounded-full clarity-bar-fill-low" style="width:22%;"></div>
                        </div>
                        <p class="text-xs" style="color:#8A7968;">
                            Dossier incomplet ou signaux d'alerte. Vérification renforcée obligatoire avant tout engagement.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

{{-- ===================== FEATURED PROPERTIES ===================== --}}
@if($featured->isNotEmpty())
<section class="py-20" style="background:#F7F4EF;">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
            <div>
                <p class="text-xs font-semibold tracking-widest uppercase mb-2" style="color:#B5622A;">
                    Sélection
                </p>
                <h2 class="font-display text-4xl font-bold" style="color:#1C1C1E;">Biens mis en avant</h2>
            </div>
            <a href="{{ route('properties.index') }}"
               class="text-sm font-semibold self-start sm:self-auto"
               style="color:#1C1C1E;">
                Voir tous les biens &rarr;
            </a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($featured as $property)
                @include('components.property-card', ['property' => $property])
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ===================== RECENT LISTINGS ===================== --}}
@if($recent->count() > 3)
<section class="py-16" style="background:white;">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="flex items-center justify-between mb-8">
            <h2 class="font-display text-2xl font-bold" style="color:#1C1C1E;">Nouvelles annonces</h2>
            <a href="{{ route('properties.index') }}" class="text-sm font-medium" style="color:#1C1C1E;">
                Voir tout &rarr;
            </a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach($recent->take(8) as $property)
                @include('components.property-card', ['property' => $property, 'compact' => true])
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ===================== SELLER CTA ===================== --}}
<section class="py-24" style="background:#1C1C1E;">
    <div class="max-w-4xl mx-auto px-6 text-center">
        <p class="text-xs font-semibold tracking-widest uppercase mb-4" style="color:#B5622A;">
            Vendeurs
        </p>
        <h2 class="font-display font-bold text-white mb-5 leading-tight"
            style="font-size: clamp(2rem, 4vw, 3rem);">
            Donnez de la crédibilité<br>à votre bien
        </h2>
        <p class="mb-10 leading-relaxed max-w-lg mx-auto text-sm"
           style="color:rgba(138,121,104,0.80);">
            Un dossier complet et vérifié se vend plus vite et plus cher.
            Soumettez vos documents, obtenez votre score de clarté,
            touchez des acheteurs sérieux.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('register') }}?role=seller" class="btn-copper">
                Publier mon bien
            </a>
            <a href="{{ route('pages.about') }}" class="btn-outline-white">
                En savoir plus
            </a>
        </div>
    </div>
</section>

@push('scripts')
<style>
/* ─── Ken-Burns ─────────────────────────────────────────── */
@keyframes kenBurns {
    0%   { transform: scale(1)    translateX(0)      translateY(0); }
    100% { transform: scale(1.12) translateX(-1.5%)  translateY(-1%); }
}
.hero-slide {
    opacity: 0;
    transition: opacity 1.4s ease;
    animation: kenBurns 12s ease-out forwards;
}
.hero-slide.active { opacity: 1; }

/* ─── Hero fade-up ──────────────────────────────────────── */
@keyframes heroFadeUp {
    from { opacity: 0; transform: translateY(22px); }
    to   { opacity: 1; transform: translateY(0); }
}
.hero-fade-in {
    opacity: 0;
    animation: heroFadeUp .7s ease forwards;
}

/* ─── Slide dots ────────────────────────────────────────── */
.hero-dot { cursor: pointer; border: none; padding: 0; }
</style>

<script>
(function () {
    const slides  = document.querySelectorAll('.hero-slide');
    const dots    = document.querySelectorAll('.hero-dot');
    let   current = 0;

    function goTo(idx) {
        /* deactivate current */
        slides[current].classList.remove('active');
        dots[current].style.width      = '8px';
        dots[current].style.background = 'rgba(255,255,255,0.35)';

        current = idx;

        /* activate next */
        slides[current].classList.add('active');
        /* restart Ken-Burns */
        slides[current].style.animation = 'none';
        void slides[current].offsetHeight;   /* force reflow */
        slides[current].style.animation = 'kenBurns 12s ease-out forwards';

        dots[current].style.width      = '24px';
        dots[current].style.background = 'white';
    }

    dots.forEach(function (d, i) {
        d.addEventListener('click', function () { goTo(i); });
    });

    setInterval(function () { goTo((current + 1) % slides.length); }, 7000);
}());
</script>
@endpush

@endsection
