<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ImmoClair') — Vérifiez avant d'acheter</title>
    <meta name="description" content="@yield('meta_description', 'ImmoClair sécurise vos transactions immobilières au Sénégal. Vérification documentaire, score de clarté, biens certifiés.')">

    {{-- Fonts loaded via Vite (no external CDN) --}}

    {{-- Leaflet bundled via Vite (no CDN) --}}

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col">

{{-- NAVBAR --}}
<header style="background:#1C1C1E;" class="sticky top-0 z-50" x-data="{ mobileOpen: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">

            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg flex items-center justify-center" style="background:#B5622A;">
                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                        <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                    </svg>
                </div>
                <div>
                    <span class="font-display font-bold text-white text-lg leading-none">ImmoClair</span>
                    <div class="text-xs leading-none mt-0.5" style="color:rgba(255,255,255,0.45);">Vérifiez avant d'acheter</div>
                </div>
            </a>

            {{-- Main nav --}}
            <nav class="hidden md:flex items-center gap-6">
                <a href="{{ route('properties.index') }}" class="nav-link">Biens</a>
                <a href="{{ route('properties.index') }}?property_type=terrain" class="nav-link">Terrains</a>
                <a href="{{ route('properties.index') }}?property_type=villa" class="nav-link">Villas</a>
                <a href="{{ route('properties.index') }}?property_type=appartement" class="nav-link">Appartements</a>
                <a href="{{ route('pages.about') }}" class="nav-link">À propos</a>
            </nav>

            {{-- Auth --}}
            <div class="flex items-center gap-3">
                @auth
                    {{-- Notifications bell --}}
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="relative p-2 transition-colors" style="color:rgba(255,255,255,0.60);" onmouseover="this.style.color='white'" onmouseout="this.style.color='rgba(255,255,255,0.60)'" aria-label="Notifications">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                            </svg>
                            @php $notifCount = auth()->user()->unreadNotificationsCount(); @endphp
                            @if($notifCount > 0)
                                <span class="absolute top-0.5 right-0.5 w-4 h-4 text-white text-xs rounded-full flex items-center justify-center" style="background:#8B2020;">{{ $notifCount }}</span>
                            @endif
                        </button>
                    </div>

                    {{-- User menu --}}
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="flex items-center gap-2 text-sm font-medium" style="color:rgba(255,255,255,0.80);">
                            <img src="{{ auth()->user()->avatar_url }}" class="w-8 h-8 rounded-full object-cover" style="border:2px solid rgba(255,255,255,0.20);" alt="">
                            <span class="hidden md:block">{{ auth()->user()->name }}</span>
                            <svg class="w-4 h-4" style="color:rgba(255,255,255,0.40);" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div x-show="open" @click.away="open = false" x-transition
                             class="absolute right-0 top-full mt-1 w-48 rounded-xl py-1 z-50"
                             style="background:#FEFCF8; border:1px solid #E8E0D4; box-shadow:0 4px 12px rgba(0,0,0,0.12);">
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-sm" style="color:#1C1C1E;" onmouseover="this.style.background='#F7F4EF'" onmouseout="this.style.background='transparent'">Tableau de bord</a>
                                <a href="{{ route('admin.reports.index') }}" class="block px-4 py-2 text-sm" style="color:#1C1C1E;" onmouseover="this.style.background='#F7F4EF'" onmouseout="this.style.background='transparent'">Signalements</a>
                            @elseif(auth()->user()->isVerifier())
                                <a href="{{ route('verifier.dashboard') }}" class="block px-4 py-2 text-sm" style="color:#1C1C1E;" onmouseover="this.style.background='#F7F4EF'" onmouseout="this.style.background='transparent'">Mes vérifications</a>
                            @elseif(auth()->user()->isSeller())
                                <a href="{{ route('seller.dashboard') }}" class="block px-4 py-2 text-sm" style="color:#1C1C1E;" onmouseover="this.style.background='#F7F4EF'" onmouseout="this.style.background='transparent'">Mon espace vendeur</a>
                                <a href="{{ route('seller.documents.index') }}" class="block px-4 py-2 text-sm" style="color:#1C1C1E;" onmouseover="this.style.background='#F7F4EF'" onmouseout="this.style.background='transparent'">Mes documents</a>
                            @elseif(auth()->user()->isBuyer())
                                <a href="{{ route('buyer.dashboard') }}" class="block px-4 py-2 text-sm" style="color:#1C1C1E;" onmouseover="this.style.background='#F7F4EF'" onmouseout="this.style.background='transparent'">Mon espace</a>
                                <a href="{{ route('buyer.favorites') }}" class="block px-4 py-2 text-sm" style="color:#1C1C1E;" onmouseover="this.style.background='#F7F4EF'" onmouseout="this.style.background='transparent'">Mes favoris</a>
                            @endif
                            <a href="{{ route('notifications.index') }}" class="block px-4 py-2 text-sm" style="color:#1C1C1E;" onmouseover="this.style.background='#F7F4EF'" onmouseout="this.style.background='transparent'">
                                Notifications
                                @if(auth()->user()->unreadNotificationsCount() > 0)
                                    <span class="ml-1 inline-flex items-center justify-center w-4 h-4 text-xs rounded-full text-white" style="background:#8B2020;">{{ auth()->user()->unreadNotificationsCount() }}</span>
                                @endif
                            </a>
                            <div class="my-1" style="border-top:1px solid #E8E0D4;"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-sm" style="color:#8B2020;" onmouseover="this.style.background='#FDEAEA'" onmouseout="this.style.background='transparent'">Déconnexion</button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn-outline-white text-xs px-4 py-2">Connexion</a>
                    <a href="{{ route('register') }}" class="btn-copper text-xs px-4 py-2">S'inscrire</a>
                @endauth

                {{-- Mobile menu toggle --}}
                <button @click="mobileOpen = !mobileOpen" class="md:hidden p-2 transition-colors" style="color:rgba(255,255,255,0.70);" aria-label="Menu" aria-expanded="false">
                    <svg x-show="!mobileOpen" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg x-show="mobileOpen" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Mobile nav panel --}}
    <div x-show="mobileOpen" x-transition class="md:hidden" style="border-top:1px solid rgba(255,255,255,0.08);">
        <nav class="flex flex-col px-4 py-3 gap-1">
            <a href="{{ route('properties.index') }}" class="nav-link py-2">Biens</a>
            <a href="{{ route('properties.index') }}?property_type=terrain" class="nav-link py-2">Terrains</a>
            <a href="{{ route('properties.index') }}?property_type=villa" class="nav-link py-2">Villas</a>
            <a href="{{ route('properties.index') }}?property_type=appartement" class="nav-link py-2">Appartements</a>
            <a href="{{ route('pages.about') }}" class="nav-link py-2">À propos</a>
            @guest
                <div class="flex gap-2 mt-3 pt-3" style="border-top:1px solid rgba(255,255,255,0.10);">
                    <a href="{{ route('login') }}" class="btn-outline-white text-xs px-4 py-2 flex-1 text-center">Connexion</a>
                    <a href="{{ route('register') }}" class="btn-copper text-xs px-4 py-2 flex-1 text-center">S'inscrire</a>
                </div>
            @endguest
        </nav>
    </div>
</header>

{{-- FLASH MESSAGES --}}
@if(session('success') || session('error') || session('warning') || session('info'))
<div class="max-w-7xl mx-auto px-4 pt-4" x-data="{ show: true }" x-show="show">
    @if(session('success'))
        <div class="alert-success flex items-start justify-between gap-3">
            <span>{{ session('success') }}</span>
            <button @click="show = false" class="shrink-0 leading-none" style="color:#2A6B48;" aria-label="Fermer">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    @elseif(session('error'))
        <div class="alert-error flex items-start justify-between gap-3">
            <span>{{ session('error') }}</span>
            <button @click="show = false" class="shrink-0 leading-none" style="color:#8B2020;" aria-label="Fermer">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    @elseif(session('warning'))
        <div class="alert-warning flex items-start justify-between gap-3">
            <span>{{ session('warning') }}</span>
            <button @click="show = false" class="shrink-0 leading-none" style="color:#C47A1E;" aria-label="Fermer">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    @elseif(session('info'))
        <div class="alert-info flex items-start justify-between gap-3">
            <span>{{ session('info') }}</span>
            <button @click="show = false" class="shrink-0 leading-none" aria-label="Fermer">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    @endif
</div>
@endif

{{-- CONTENT --}}
<main class="flex-1">
    @yield('content')
</main>

{{-- FOOTER --}}
<footer style="background:#1C1C1E;" class="text-white mt-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="md:col-span-2">
                <div class="flex items-center gap-2 mb-3">
                    <div class="w-7 h-7 rounded-lg flex items-center justify-center" style="background:#B5622A;">
                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                            <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                        </svg>
                    </div>
                    <span class="font-display font-bold text-lg">ImmoClair</span>
                </div>
                <p class="text-sm leading-relaxed mb-4" style="color:rgba(255,255,255,0.55);">
                    Plateforme de confiance pour les transactions immobilières au Sénégal.
                    Vérification documentaire, score de clarté, transparence totale.
                </p>
                <p class="text-xs leading-relaxed pl-3" style="color:rgba(255,255,255,0.35); border-left:2px solid #B5622A;">
                    ImmoClair ne remplace pas un notaire, un avocat ou les autorités foncières.
                    Le score de clarté est une aide à la décision, pas une certification officielle.
                </p>
            </div>
            <div>
                <h4 class="font-semibold text-sm mb-3" style="color:#B5622A;">Navigation</h4>
                <ul class="space-y-2 text-sm" style="color:rgba(255,255,255,0.55);">
                    <li><a href="{{ route('properties.index') }}" class="transition-colors hover:text-white">Tous les biens</a></li>
                    <li><a href="{{ route('register') }}?role=seller" class="transition-colors hover:text-white">Vendre un bien</a></li>
                    <li><a href="{{ route('pages.about') }}" class="transition-colors hover:text-white">À propos</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-semibold text-sm mb-3" style="color:#B5622A;">Légal</h4>
                <ul class="space-y-2 text-sm" style="color:rgba(255,255,255,0.55);">
                    <li><a href="{{ route('pages.cgu') }}" class="transition-colors hover:text-white">CGU</a></li>
                    <li><a href="{{ route('pages.privacy') }}" class="transition-colors hover:text-white">Confidentialité</a></li>
                </ul>
            </div>
        </div>
        <div class="mt-8 pt-6 text-xs text-center" style="border-top:1px solid rgba(255,255,255,0.08); color:rgba(255,255,255,0.30);">
            &copy; {{ date('Y') }} ImmoClair. Tous droits réservés. Conçu pour le marché sénégalais.
        </div>
    </div>
</footer>

@stack('scripts')
</body>
</html>
