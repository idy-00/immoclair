@extends('layouts.app')
@section('title', $property->title)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8" style="background:#F7F4EF">

    {{-- Breadcrumb --}}
    <nav class="text-xs mb-5 flex items-center gap-1.5" style="color:#8A7968">
        <a href="{{ route('home') }}" class="hover:underline transition-colors" style="color:#8A7968">Accueil</a>
        <span>/</span>
        <a href="{{ route('properties.index') }}" class="hover:underline transition-colors" style="color:#8A7968">Biens</a>
        <span>/</span>
        <span style="color:#1C1C1E">{{ $property->title }}</span>
    </nav>

    {{-- LEGAL NOTICE --}}
    <div class="legal-notice mb-6 flex items-start gap-2">
        <svg class="w-4 h-4 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
        </svg>
        @if($property->isForRent())
        <span><strong>Important :</strong> ImmoClair ne remplace pas un notaire, un avocat, un huissier ou les autorites foncieres. Le score de clarte est une aide a la decision basee sur les documents fournis, pas une certification officielle. Consultez un professionnel juridique avant de signer tout contrat de bail.</span>
        @else
        <span><strong>Important :</strong> ImmoClair ne remplace pas un notaire, un avocat ou les autorites foncieres. Le score de clarte et le statut de verification sont une aide a la decision basee sur les documents fournis, pas une certification officielle. Consultez un professionnel juridique avant tout acte d'achat.</span>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        {{-- LEFT: Photos + details --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Photo gallery --}}
            <div class="card-flat overflow-hidden" x-data="{ active: 0 }">
                {{-- Main photo --}}
                <div class="relative h-80 md:h-96" style="background:#E8E0D4">
                    @forelse($property->photos as $i => $photo)
                        <img src="{{ asset('storage/' . $photo->file_path) }}"
                             alt="{{ $property->title }}"
                             class="absolute inset-0 w-full h-full object-cover transition-opacity duration-300"
                             :class="active === {{ $i }} ? 'opacity-100' : 'opacity-0'">
                    @empty
                        <div class="w-full h-full flex flex-col items-center justify-center gap-3" style="color:#8A7968">
                            <svg class="w-16 h-16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span class="text-sm">Aucune photo disponible</span>
                        </div>
                    @endforelse

                    {{-- Clarity badge top-left --}}
                    <div class="absolute top-3 left-3 flex gap-2">
                        <span class="text-xs font-semibold px-2.5 py-1.5 rounded-full {{ $property->getClarityBadgeClass() }} shadow-sm">
                            Score de clarte : {{ $property->getClarityLevelLabel() }} ({{ $property->clarity_score }}/100)
                        </span>
                    </div>

                    {{-- Favorite button --}}
                    @auth
                    <button id="fav-btn" data-property="{{ $property->id }}"
                            class="absolute top-3 right-3 w-9 h-9 rounded-full shadow flex items-center justify-center transition-colors"
                            style="background:#FEFCF8"
                            onmouseover="this.style.background='#F0EDE8'" onmouseout="this.style.background='#FEFCF8'">
                        <svg class="w-5 h-5 {{ $isFavorited ? 'text-red-500 fill-current' : '' }}" id="fav-icon"
                             fill="{{ $isFavorited ? 'currentColor' : 'none' }}" viewBox="0 0 24 24" stroke="currentColor"
                             style="{{ $isFavorited ? '' : 'color:#8A7968' }}">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                    </button>
                    @endauth
                </div>

                {{-- Thumbnails --}}
                @if($property->photos->count() > 1)
                <div class="flex gap-2 p-3 overflow-x-auto" style="background:#FEFCF8">
                    @foreach($property->photos as $i => $photo)
                        <button @click="active = {{ $i }}"
                                class="w-16 h-16 rounded-lg overflow-hidden shrink-0 border-2 transition-colors"
                                :class="active === {{ $i }} ? 'border-[#B5622A]' : 'border-transparent'">
                            <img src="{{ asset('storage/' . $photo->file_path) }}" class="w-full h-full object-cover">
                        </button>
                    @endforeach
                </div>
                @endif
            </div>

            {{-- Property details --}}
            <div class="card-flat p-6">
                <div class="flex items-start justify-between gap-4 mb-4">
                    <div>
                        <h1 class="font-display text-2xl font-bold mb-1" style="color:#1C1C1E">{{ $property->title }}</h1>
                        <div class="flex items-center gap-1.5 text-sm" style="color:#8A7968">
                            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            {{ $property->address }}, {{ $property->city }}
                        </div>
                    </div>
                    <div class="text-right shrink-0">
                        @if($property->isForRent() && $property->monthly_rent)
                            <div class="font-bold text-2xl" style="color:#B5622A">{{ $property->formatted_rent }}</div>
                            @if($property->isForSale() && $property->price)
                                <div class="text-sm mt-0.5" style="color:#8A7968">ou {{ $property->formatted_price }} à l'achat</div>
                            @endif
                        @else
                            <div class="font-bold text-2xl" style="color:#1C1C1E">{{ $property->formatted_price }}</div>
                            @if($property->advance_required)
                                <div class="text-xs mt-0.5" style="color:#8A7968">Avance : {{ number_format($property->advance_required, 0, ',', ' ') }} FCFA</div>
                            @endif
                        @endif
                        <span class="inline-block mt-1 px-2 py-0.5 rounded text-xs font-semibold {{ $property->transaction_type === 'location' ? 'text-white' : '' }}" style="background:{{ $property->transaction_type === 'location' ? '#B5622A' : ($property->transaction_type === 'vente_location' ? '#6B5B4D' : '#E8E0D4') }}; color:{{ $property->transaction_type !== 'vente' ? '#fff' : '#1C1C1E' }}">
                            {{ $property->getTransactionTypeLabel() }}
                        </span>
                    </div>
                </div>

                {{-- Specs grid --}}
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-5">
                    @php
                        $specs = [
                            ['label'=>'Type','value'=>$property->getPropertyTypeLabel()],
                            ['label'=>$property->isForRent() ? 'Bailleur' : 'Vendeur','value'=>$property->seller->getSellerTypeLabel()],
                            ['label'=>'Surface','value'=>$property->surface_area ? $property->surface_area.'m²' : 'N/A'],
                        ];
                        if ($property->isForRent()) {
                            $specs[] = ['label'=>'Meublé','value'=> $property->furnished ? 'Oui' : 'Non'];
                        } else {
                            $specs[] = ['label'=>'Paiement','value'=>ucfirst($property->payment_terms)];
                        }
                    @endphp
                    @foreach($specs as $spec)
                    <div class="rounded-lg p-3" style="background:#F7F4EF">
                        <div class="text-xs mb-0.5" style="color:#8A7968">{{ $spec['label'] }}</div>
                        <div class="text-sm font-semibold" style="color:#1C1C1E">{{ $spec['value'] }}</div>
                    </div>
                    @endforeach
                </div>

                {{-- Rental details --}}
                @if($property->isForRent())
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-5">
                    @if($property->deposit_months)
                    <div class="rounded-lg p-3" style="background:#FEF3E2; border:1px solid #F0C882">
                        <div class="text-xs mb-0.5" style="color:#C47A1E">Caution</div>
                        <div class="text-sm font-semibold" style="color:#1C1C1E">{{ $property->deposit_months }} mois</div>
                    </div>
                    @endif
                    @if($property->lease_duration_months)
                    <div class="rounded-lg p-3" style="background:#F7F4EF">
                        <div class="text-xs mb-0.5" style="color:#8A7968">Durée bail</div>
                        <div class="text-sm font-semibold" style="color:#1C1C1E">{{ $property->lease_duration_months }} mois</div>
                    </div>
                    @endif
                    <div class="rounded-lg p-3" style="background:#F7F4EF">
                        <div class="text-xs mb-0.5" style="color:#8A7968">Charges</div>
                        <div class="text-sm font-semibold" style="color:#1C1C1E">{{ $property->charges_included ? 'Incluses' : 'Non incluses' }}</div>
                    </div>
                    @if($property->available_from)
                    <div class="rounded-lg p-3" style="background:#E8F4EE; border:1px solid #A8D5B8">
                        <div class="text-xs mb-0.5" style="color:#2A6B48">Disponible</div>
                        <div class="text-sm font-semibold" style="color:#1C1C1E">{{ $property->available_from->format('d/m/Y') }}</div>
                    </div>
                    @endif
                </div>
                @if($property->charges_detail)
                    <div class="text-xs mb-4 p-2 rounded" style="background:#F7F4EF; color:#8A7968">
                        <strong>Détail charges :</strong> {{ $property->charges_detail }}
                    </div>
                @endif
                @endif

                <h2 class="font-semibold mb-2 pb-2" style="color:#1C1C1E; border-bottom:1px solid #E8E0D4">Description</h2>
                <p class="text-sm leading-relaxed" style="color:#3A3A3C">{{ $property->description }}</p>
            </div>

            {{-- Map --}}
            @if($property->latitude && $property->longitude)
            <div class="card-flat overflow-hidden">
                <div class="p-4" style="border-bottom:1px solid #E8E0D4">
                    <h2 class="font-semibold text-sm" style="color:#1C1C1E">Localisation</h2>
                    <p class="text-xs mt-0.5" style="color:#8A7968">{{ $property->address }}, {{ $property->city }}</p>
                </div>
                <div id="property-map" class="h-64"></div>
            </div>
            @endif

            {{-- Clarity score detail --}}
            <div class="card-flat p-6">
                <h2 class="font-semibold mb-4 flex items-center gap-2" style="color:#1C1C1E">
                    Score de clarte
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $property->getClarityBadgeClass() }}">
                        {{ $property->clarity_score }}/100 — {{ $property->getClarityLevelLabel() }}
                    </span>
                </h2>

                {{-- Score bar --}}
                <div class="h-3 rounded-full overflow-hidden mb-4" style="background:#E8E0D4">
                    @php
                        $barClass = match($property->getClarityBadgeClass()) {
                            'clarity-high'   => 'clarity-bar-fill-high',
                            'clarity-medium' => 'clarity-bar-fill-medium',
                            default          => 'clarity-bar-fill-low',
                        };
                    @endphp
                    <div class="h-full rounded-full {{ $barClass }}"
                         style="width: {{ $property->clarity_score }}%"></div>
                </div>

                @if($property->verification)
                    @php $v = $property->verification; @endphp
                    <div class="grid grid-cols-2 gap-2 mb-4">
                        @foreach([
                            ['field'=>'has_titre_foncier','label'=>'Titre foncier'],
                            ['field'=>'has_owner_id','label'=>'Identite proprietaire'],
                            ['field'=>'has_cadastral_plan','label'=>'Plan cadastral'],
                            ['field'=>'has_valid_mandat','label'=>'Mandat valide'],
                            ['field'=>'has_no_mortgage','label'=>'Absence hypotheque'],
                            ['field'=>'seller_identity_verified','label'=>'Vendeur identifie'],
                            ['field'=>'no_dispute_found','label'=>'Pas de litige'],
                            ['field'=>'docs_consistent','label'=>'Coherence docs'],
                        ] as $criterion)
                        <div class="flex items-center gap-2 text-sm">
                            @if($v->{$criterion['field']})
                                <span class="w-5 h-5 rounded-full flex items-center justify-center shrink-0" style="background:#D4EDDA">
                                    <svg class="w-3 h-3" style="color:#2A6B48" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </span>
                            @else
                                <span class="w-5 h-5 rounded-full flex items-center justify-center shrink-0" style="background:#F0EDE8">
                                    <svg class="w-3 h-3" style="color:#8A7968" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 12H4"/>
                                    </svg>
                                </span>
                            @endif
                            <span class="text-xs" style="color:#3A3A3C">{{ $criterion['label'] }}</span>
                        </div>
                        @endforeach
                    </div>

                    @if($v->summary)
                        <div class="rounded-lg p-3 text-xs" style="background:#F0EDE8; color:#3A3A3C; border:1px solid #E8E0D4">
                            {{ $v->summary }}
                        </div>
                    @endif
                @else
                    <p class="text-sm" style="color:#8A7968">Verification en attente.</p>
                @endif

                <div class="legal-notice mt-4">
                    Le score de clarte est etabli sur la base des documents fournis par le vendeur. Il ne constitue pas une certification officielle.
                </div>
            </div>

            {{-- Similar properties --}}
            @if($similar->isNotEmpty())
            <div>
                <h2 class="font-semibold mb-3" style="color:#1C1C1E">Biens similaires</h2>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    @foreach($similar as $s)
                        @include('components.property-card', ['property' => $s, 'compact' => true])
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        {{-- RIGHT: Sidebar actions --}}
        <div class="space-y-4">

            {{-- Seller card --}}
            <div class="card-flat p-5">
                <h3 class="font-semibold text-sm mb-3" style="color:#1C1C1E">Le vendeur</h3>
                <div class="flex items-center gap-3 mb-3">
                    <img src="{{ $property->seller->avatar_url }}" class="w-10 h-10 rounded-full" alt="">
                    <div>
                        <div class="font-semibold text-sm" style="color:#1C1C1E">{{ $property->seller->name }}</div>
                        <div class="text-xs" style="color:#8A7968">{{ $property->seller->getSellerTypeLabel() }}</div>
                    </div>
                </div>
                @if($property->seller->company_name)
                    <div class="text-xs mb-1 flex items-center gap-1.5" style="color:#8A7968">
                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0H5m14 0h2M5 21H3M9 7h1m-1 4h1m4-4h1m-1 4h1M9 21v-4a1 1 0 011-1h4a1 1 0 011 1v4"/>
                        </svg>
                        {{ $property->seller->company_name }}
                    </div>
                @endif
                @if($property->seller->isVerified())
                    <div class="flex items-center gap-1.5 text-xs" style="color:#2A6B48">
                        <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        Vendeur verifie par ImmoClair
                    </div>
                @endif
            </div>

            {{-- Visit request --}}
            @auth
                @php
                    $canVisit = in_array($property->availability, ['disponible', 'en_construction', 'en_preavis']);
                    $isRental = $property->isForRent();
                @endphp
                @if($canVisit)
                <div class="card-flat p-5" x-data="{ open: false }">
                    <h3 class="font-semibold text-sm mb-3" style="color:#1C1C1E">Demander une visite</h3>
                    <button @click="open = !open" class="btn-primary w-full text-center text-sm">
                        Demander une visite
                    </button>
                    <div x-show="open" x-transition class="mt-4">
                        <form action="{{ route('visits.store', $property) }}" method="POST" class="space-y-3">
                            @csrf
                            <div>
                                <label class="label text-xs">Type de visite</label>
                                <select name="visit_type" class="input text-sm">
                                    <option value="physique">Visite physique</option>
                                    <option value="virtuelle">Visite virtuelle</option>
                                    <option value="video_diaspora">Vidéo (Diaspora)</option>
                                </select>
                            </div>
                            <div>
                                <label class="label text-xs">Date souhaitée</label>
                                <input type="datetime-local" name="preferred_date" class="input text-sm"
                                       min="{{ now()->addDay()->format('Y-m-d\TH:i') }}">
                            </div>
                            <div>
                                <label class="label text-xs">Message (optionnel)</label>
                                <textarea name="message" rows="2" class="input text-sm" placeholder="Précisez vos disponibilités…"></textarea>
                            </div>
                            <button type="submit" class="btn-primary w-full text-sm">Envoyer la demande</button>
                        </form>
                    </div>
                </div>

                {{-- Reservation (sale) or Rental request (location) --}}
                @if($property->clarity_score >= 20)
                <div class="card-flat p-5" x-data="{ open: false }">
                    @if($isRental)
                        <h3 class="font-semibold text-sm mb-1" style="color:#1C1C1E">Demander la location</h3>
                        <p class="text-xs mb-3" style="color:#8A7968">Score de clarté suffisant pour candidater.</p>
                        <button @click="open = !open" class="btn-copper w-full text-center text-sm">
                            Soumettre ma candidature
                        </button>
                        <div x-show="open" x-transition class="mt-4">
                            <form action="{{ route('reservations.store', $property) }}" method="POST" class="space-y-3">
                                @csrf
                                <input type="hidden" name="is_rental" value="1">
                                <div>
                                    <label class="label text-xs">Situation professionnelle *</label>
                                    <select name="professional_status" class="input text-sm" required>
                                        <option value="">Sélectionner</option>
                                        <option value="salarie">Salarié(e)</option>
                                        <option value="entrepreneur">Entrepreneur</option>
                                        <option value="fonctionnaire">Fonctionnaire</option>
                                        <option value="etudiant">Étudiant(e)</option>
                                        <option value="retraite">Retraité(e)</option>
                                        <option value="autre">Autre</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="label text-xs">Message au bailleur *</label>
                                    <textarea name="buyer_message" rows="3" required class="input text-sm"
                                              placeholder="Présentez-vous : profession, revenus, garants éventuels, date d'entrée souhaitée…"></textarea>
                                </div>
                                <div class="legal-notice text-xs">
                                    Cette demande ne constitue pas un engagement contractuel. Le contrat de bail devra être signé devant un professionnel habilité.
                                </div>
                                <button type="submit" class="btn-copper w-full text-sm">Envoyer ma candidature</button>
                            </form>
                        </div>
                    @else
                        <h3 class="font-semibold text-sm mb-1" style="color:#1C1C1E">Réserver ce bien</h3>
                        <p class="text-xs mb-3" style="color:#8A7968">Score de clarté suffisant pour réserver.</p>
                        <button @click="open = !open" class="btn-copper w-full text-center text-sm">
                            Demander une réservation
                        </button>
                        <div x-show="open" x-transition class="mt-4">
                            <form action="{{ route('reservations.store', $property) }}" method="POST" class="space-y-3">
                                @csrf
                                <div>
                                    <label class="label text-xs">Montant d'avance proposé (FCFA)</label>
                                    <input type="number" name="advance_amount" class="input text-sm"
                                           placeholder="{{ $property->advance_required ?? '0' }}">
                                </div>
                                <div>
                                    <label class="label text-xs">Message au vendeur *</label>
                                    <textarea name="buyer_message" rows="3" required class="input text-sm"
                                              placeholder="Présentez-vous et expliquez votre projet…"></textarea>
                                </div>
                                <div class="legal-notice text-xs">
                                    Une réservation n'est pas un acte de vente. Passez toujours par un notaire pour finaliser la transaction.
                                </div>
                                <button type="submit" class="btn-copper w-full text-sm">Envoyer la demande</button>
                            </form>
                        </div>
                    @endif
                </div>
                @else
                <div class="card-flat p-4 alert-warning">
                    <div class="flex items-start gap-2">
                        <svg class="w-4 h-4 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                        </svg>
                        <p class="text-xs">Score de clarté insuffisant pour {{ $isRental ? 'candidater' : 'réserver' }}. Attendez que la vérification documentaire soit complète.</p>
                    </div>
                </div>
                @endif
                @endif

            @else
                <div class="card-flat p-5 text-center">
                    <p class="text-sm mb-3" style="color:#8A7968">Connectez-vous pour demander une visite ou {{ $property->isForRent() ? 'louer' : 'réserver' }}.</p>
                    <a href="{{ route('login') }}" class="btn-primary w-full text-center text-sm block">Se connecter</a>
                    <a href="{{ route('register') }}" class="block mt-2 text-xs hover:underline" style="color:#1C1C1E">Créer un compte gratuitement</a>
                </div>
            @endauth

            {{-- Report --}}
            @auth
            <div class="card-flat p-4" x-data="{ open: false }">
                <button @click="open = !open" class="text-xs flex items-center gap-1 transition-colors" style="color:#8A7968"
                        onmouseover="this.style.color='#B5271E'" onmouseout="this.style.color='#8A7968'">
                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9"/>
                    </svg>
                    Signaler cette annonce
                </button>
                <div x-show="open" x-transition class="mt-3">
                    <form action="{{ route('reports.store', $property) }}" method="POST" class="space-y-2">
                        @csrf
                        <select name="reason" class="input text-xs">
                            <option value="faux_document">Faux document</option>
                            <option value="prix_trompeur">Prix trompeur</option>
                            <option value="double_publication">Double publication</option>
                            <option value="vendeur_non_autorise">Vendeur non autorise</option>
                            <option value="bien_inexistant">Bien inexistant</option>
                            <option value="arnaque">Arnaque</option>
                            <option value="other">Autre</option>
                        </select>
                        <textarea name="description" rows="2" required class="input text-xs"
                                  placeholder="Decrivez le probleme (min. 20 caracteres)…"></textarea>
                        <button type="submit" class="w-full text-white text-xs py-2 rounded-lg transition-colors hover:opacity-90" style="background:#B5271E">Envoyer le signalement</button>
                    </form>
                </div>
            </div>
            @endauth
        </div>
    </div>
</div>

@push('scripts')
@if($property->latitude && $property->longitude)
<script>
document.addEventListener('DOMContentLoaded', function() {
    const map = L.map('property-map').setView([{{ $property->latitude }}, {{ $property->longitude }}], 15);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
    }).addTo(map);
    L.marker([{{ $property->latitude }}, {{ $property->longitude }}])
        .addTo(map)
        .bindPopup('<strong>{{ addslashes($property->title) }}</strong><br>{{ addslashes($property->address) }}')
        .openPopup();
});
</script>
@endif

<script>
const favBtn = document.getElementById('fav-btn');
if (favBtn) {
    favBtn.addEventListener('click', function(e) {
        e.preventDefault();
        fetch('/biens/{{ $property->id }}/favori', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                'Accept': 'application/json'
            }
        })
        .then(r => r.json())
        .then(data => {
            const icon = document.getElementById('fav-icon');
            if (data.favorited) {
                icon.setAttribute('fill', 'currentColor');
                icon.classList.add('text-red-500');
            } else {
                icon.setAttribute('fill', 'none');
                icon.classList.remove('text-red-500');
            }
        });
    });
}
</script>
@endpush
@endsection
