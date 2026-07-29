@php $isRental = ($filters['transaction_type'] ?? '') === 'location'; @endphp
<form method="GET" action="{{ route('properties.index') }}"
      class="rounded-2xl overflow-hidden" style="background:#FEFCF8; border:1px solid #E8E0D4"
      x-data="{ isRental: {{ $isRental ? 'true' : 'false' }} }">

    {{-- Header --}}
    <div class="px-5 py-4 flex items-center justify-between" style="background:#1C1C1E; border-bottom:1px solid #2C2C2E">
        <div class="flex items-center gap-2 text-white">
            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z"/>
            </svg>
            <span class="font-semibold text-sm">Filtres</span>
        </div>
        @if(!empty(array_filter($filters ?? [])))
        <a href="{{ route('properties.index') }}" class="text-xs transition-colors" style="color:rgba(255,255,255,0.55)" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='rgba(255,255,255,0.55)'">
            Effacer tout
        </a>
        @endif
    </div>

    <div class="p-5 space-y-5">

        {{-- Transaction type toggle --}}
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider mb-2" style="color:rgba(28,28,30,0.45)">Type de transaction</label>
            <div class="flex rounded-xl overflow-hidden" style="border:1px solid #E8E0D4">
                <label class="flex-1 cursor-pointer">
                    <input type="radio" name="transaction_type" value=""
                           {{ empty($filters['transaction_type']) ? 'checked' : '' }}
                           @change="isRental = false"
                           class="sr-only peer">
                    <div class="py-2.5 text-center text-xs font-semibold transition-all peer-checked:bg-[#1C1C1E] peer-checked:text-white" style="color:#3A3A3C">
                        Tout
                    </div>
                </label>
                <label class="flex-1 cursor-pointer" style="border-left:1px solid #E8E0D4; border-right:1px solid #E8E0D4">
                    <input type="radio" name="transaction_type" value="vente"
                           {{ ($filters['transaction_type'] ?? '') === 'vente' ? 'checked' : '' }}
                           @change="isRental = false"
                           class="sr-only peer">
                    <div class="py-2.5 text-center text-xs font-semibold transition-all peer-checked:bg-[#1C1C1E] peer-checked:text-white" style="color:#3A3A3C">
                        Acheter
                    </div>
                </label>
                <label class="flex-1 cursor-pointer">
                    <input type="radio" name="transaction_type" value="location"
                           {{ ($filters['transaction_type'] ?? '') === 'location' ? 'checked' : '' }}
                           @change="isRental = true"
                           class="sr-only peer">
                    <div class="py-2.5 text-center text-xs font-semibold transition-all peer-checked:bg-[#B5622A] peer-checked:text-white" style="color:#3A3A3C">
                        Louer
                    </div>
                </label>
            </div>
        </div>

        {{-- Séparateur --}}
        <div style="border-top:1px solid #F0EDE8"></div>

        {{-- Recherche --}}
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider mb-2" style="color:rgba(28,28,30,0.45)">Recherche</label>
            <div class="relative">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 pointer-events-none" style="color:#8A7968" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text" name="search" value="{{ $filters['search'] ?? '' }}"
                       placeholder="Titre, adresse…"
                       class="w-full pl-9 pr-3 py-2.5 text-sm rounded-xl transition-colors"
                       style="border:1px solid #E8E0D4; background:#FEFCF8; color:#1C1C1E; outline:none"
                       onfocus="this.style.borderColor='#1C1C1E'" onblur="this.style.borderColor='#E8E0D4'">
            </div>
        </div>

        {{-- Séparateur --}}
        <div style="border-top:1px solid #F0EDE8"></div>

        {{-- Ville --}}
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider mb-2" style="color:rgba(28,28,30,0.45)">Ville</label>
            <div class="relative">
                <select name="city"
                        class="w-full px-3 py-2.5 text-sm rounded-xl appearance-none cursor-pointer transition-colors pr-8"
                        style="border:1px solid #E8E0D4; background:#FEFCF8; color:#1C1C1E; outline:none"
                        onfocus="this.style.borderColor='#1C1C1E'" onblur="this.style.borderColor='#E8E0D4'">
                    <option value="">Toutes les villes</option>
                    @foreach($cities as $city)
                        <option value="{{ $city }}" {{ ($filters['city'] ?? '') === $city ? 'selected' : '' }}>{{ $city }}</option>
                    @endforeach
                </select>
                <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-3.5 h-3.5 pointer-events-none" style="color:#8A7968" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </div>
        </div>

        {{-- Séparateur --}}
        <div style="border-top:1px solid #F0EDE8"></div>

        {{-- Type de bien --}}
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider mb-2" style="color:rgba(28,28,30,0.45)">Type de bien</label>
            <div class="space-y-1.5">
                @foreach([
                    'terrain'             => 'Terrain',
                    'parcelle_viabilisee' => 'Parcelle viabilisee',
                    'maison'              => 'Maison',
                    'villa'               => 'Villa',
                    'appartement'         => 'Appartement',
                    'bureau'              => 'Bureau',
                    'local_commercial'    => 'Local commercial',
                    'programme_immobilier'=> 'Programme',
                ] as $val => $lbl)
                <label class="flex items-center gap-2.5 cursor-pointer group">
                    <input type="radio" name="property_type" value="{{ $val }}"
                           {{ ($filters['property_type'] ?? '') === $val ? 'checked' : '' }}
                           class="w-3.5 h-3.5 flex-shrink-0"
                           style="accent-color:#B5622A">
                    <span class="text-sm transition-colors group-hover:text-[#1C1C1E]" style="color:#3A3A3C">{{ $lbl }}</span>
                </label>
                @endforeach
                @if(!empty($filters['property_type']))
                <label class="flex items-center gap-2.5 cursor-pointer">
                    <input type="radio" name="property_type" value=""
                           {{ empty($filters['property_type']) ? 'checked' : '' }}
                           class="w-3.5 h-3.5 flex-shrink-0"
                           style="accent-color:#B5622A">
                    <span class="text-xs italic" style="color:#8A7968">Tous les types</span>
                </label>
                @endif
            </div>
        </div>

        {{-- Séparateur --}}
        <div style="border-top:1px solid #F0EDE8"></div>

        {{-- Score de clarté --}}
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider mb-2" style="color:rgba(28,28,30,0.45)">Score de clarte</label>
            <div class="space-y-1.5">
                @foreach([
                    'eleve'  => ['Eleve (70-100)', 'clarity-high'],
                    'moyen'  => ['Moyen (40-69)',  'clarity-medium'],
                    'faible' => ['Faible (0-39)',  'clarity-low'],
                ] as $val => [$lbl, $cls])
                <label class="flex items-center gap-2.5 cursor-pointer group">
                    <input type="radio" name="clarity_level" value="{{ $val }}"
                           {{ ($filters['clarity_level'] ?? '') === $val ? 'checked' : '' }}
                           style="accent-color:#B5622A" class="w-3.5 h-3.5 flex-shrink-0">
                    <span class="text-xs font-semibold px-2 py-0.5 rounded-full {{ $cls }}">{{ $lbl }}</span>
                </label>
                @endforeach
                @if(!empty($filters['clarity_level']))
                <label class="flex items-center gap-2.5 cursor-pointer">
                    <input type="radio" name="clarity_level" value=""
                           style="accent-color:#B5622A" class="w-3.5 h-3.5 flex-shrink-0">
                    <span class="text-xs italic" style="color:#8A7968">Tous niveaux</span>
                </label>
                @endif
            </div>
        </div>

        {{-- Séparateur --}}
        <div style="border-top:1px solid #F0EDE8"></div>

        {{-- Budget vente --}}
        <div x-show="!isRental" x-cloak>
            <label class="block text-xs font-semibold uppercase tracking-wider mb-2" style="color:rgba(28,28,30,0.45)">Budget achat (FCFA)</label>
            <div class="flex gap-2">
                <input type="number" name="min_price" value="{{ $filters['min_price'] ?? '' }}"
                       placeholder="Min"
                       class="w-1/2 px-3 py-2.5 text-sm rounded-xl transition-colors"
                       style="border:1px solid #E8E0D4; background:#FEFCF8; color:#1C1C1E; outline:none"
                       onfocus="this.style.borderColor='#1C1C1E'" onblur="this.style.borderColor='#E8E0D4'">
                <input type="number" name="max_price" value="{{ $filters['max_price'] ?? '' }}"
                       placeholder="Max"
                       class="w-1/2 px-3 py-2.5 text-sm rounded-xl transition-colors"
                       style="border:1px solid #E8E0D4; background:#FEFCF8; color:#1C1C1E; outline:none"
                       onfocus="this.style.borderColor='#1C1C1E'" onblur="this.style.borderColor='#E8E0D4'">
            </div>
        </div>

        {{-- Budget location --}}
        <div x-show="isRental" x-cloak>
            <label class="block text-xs font-semibold uppercase tracking-wider mb-2" style="color:rgba(28,28,30,0.45)">Loyer mensuel (FCFA)</label>
            <div class="flex gap-2">
                <input type="number" name="min_rent" value="{{ $filters['min_rent'] ?? '' }}"
                       placeholder="Min"
                       class="w-1/2 px-3 py-2.5 text-sm rounded-xl transition-colors"
                       style="border:1px solid #E8E0D4; background:#FEFCF8; color:#1C1C1E; outline:none"
                       onfocus="this.style.borderColor='#1C1C1E'" onblur="this.style.borderColor='#E8E0D4'">
                <input type="number" name="max_rent" value="{{ $filters['max_rent'] ?? '' }}"
                       placeholder="Max"
                       class="w-1/2 px-3 py-2.5 text-sm rounded-xl transition-colors"
                       style="border:1px solid #E8E0D4; background:#FEFCF8; color:#1C1C1E; outline:none"
                       onfocus="this.style.borderColor='#1C1C1E'" onblur="this.style.borderColor='#E8E0D4'">
            </div>
        </div>

        {{-- Meublé (location only) --}}
        <div x-show="isRental" x-cloak>
            <label class="flex items-center gap-2.5 cursor-pointer group">
                <input type="checkbox" name="furnished" value="1"
                       {{ !empty($filters['furnished']) ? 'checked' : '' }}
                       class="w-4 h-4 rounded"
                       style="accent-color:#B5622A">
                <span class="text-sm transition-colors group-hover:text-[#1C1C1E]" style="color:#3A3A3C">Meublé uniquement</span>
            </label>
        </div>

        {{-- Séparateur --}}
        <div style="border-top:1px solid #F0EDE8"></div>

        {{-- Type de vendeur --}}
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider mb-2" style="color:rgba(28,28,30,0.45)">Type de vendeur</label>
            <div class="relative">
                <select name="seller_type"
                        class="w-full px-3 py-2.5 text-sm rounded-xl appearance-none cursor-pointer transition-colors pr-8"
                        style="border:1px solid #E8E0D4; background:#FEFCF8; color:#1C1C1E; outline:none"
                        onfocus="this.style.borderColor='#1C1C1E'" onblur="this.style.borderColor='#E8E0D4'">
                    <option value="">Tous</option>
                    @foreach(['promoteur'=>'Promoteur','agence'=>'Agence','particulier'=>'Particulier','mandataire'=>'Mandataire','heritier'=>'Heritier'] as $val=>$lbl)
                        <option value="{{ $val }}" {{ ($filters['seller_type'] ?? '') === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                    @endforeach
                </select>
                <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-3.5 h-3.5 pointer-events-none" style="color:#8A7968" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </div>
        </div>

        {{-- Séparateur --}}
        <div style="border-top:1px solid #F0EDE8"></div>

        {{-- Disponibilité vente --}}
        <div x-show="!isRental" x-cloak>
            <label class="block text-xs font-semibold uppercase tracking-wider mb-2" style="color:rgba(28,28,30,0.45)">Disponibilite</label>
            <div class="relative">
                <select name="availability"
                        class="w-full px-3 py-2.5 text-sm rounded-xl appearance-none cursor-pointer transition-colors pr-8"
                        style="border:1px solid #E8E0D4; background:#FEFCF8; color:#1C1C1E; outline:none"
                        onfocus="this.style.borderColor='#1C1C1E'" onblur="this.style.borderColor='#E8E0D4'">
                    <option value="">Toutes</option>
                    <option value="disponible"     {{ ($filters['availability'] ?? '') === 'disponible'      ? 'selected' : '' }}>Disponible</option>
                    <option value="en_construction" {{ ($filters['availability'] ?? '') === 'en_construction' ? 'selected' : '' }}>En construction</option>
                    <option value="reserve"         {{ ($filters['availability'] ?? '') === 'reserve'         ? 'selected' : '' }}>Réservé</option>
                </select>
                <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-3.5 h-3.5 pointer-events-none" style="color:#8A7968" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </div>
        </div>

        {{-- Disponibilité location --}}
        <div x-show="isRental" x-cloak>
            <label class="block text-xs font-semibold uppercase tracking-wider mb-2" style="color:rgba(28,28,30,0.45)">Disponibilite</label>
            <div class="relative">
                <select name="availability"
                        class="w-full px-3 py-2.5 text-sm rounded-xl appearance-none cursor-pointer transition-colors pr-8"
                        style="border:1px solid #E8E0D4; background:#FEFCF8; color:#1C1C1E; outline:none"
                        onfocus="this.style.borderColor='#1C1C1E'" onblur="this.style.borderColor='#E8E0D4'">
                    <option value="">Toutes</option>
                    <option value="disponible"  {{ ($filters['availability'] ?? '') === 'disponible'  ? 'selected' : '' }}>Disponible</option>
                    <option value="en_preavis"  {{ ($filters['availability'] ?? '') === 'en_preavis'  ? 'selected' : '' }}>En préavis</option>
                    <option value="loue"        {{ ($filters['availability'] ?? '') === 'loue'        ? 'selected' : '' }}>Loué</option>
                </select>
                <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-3.5 h-3.5 pointer-events-none" style="color:#8A7968" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </div>
        </div>

        {{-- Submit --}}
        <button type="submit"
                class="w-full py-3 text-white text-sm font-semibold rounded-xl transition-all hover:opacity-90 active:scale-98"
                style="background:#1C1C1E">
            Appliquer les filtres
        </button>

    </div>
</form>
