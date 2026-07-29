@php
    $compact = $compact ?? false;
    $cover = $property->coverPhoto;
@endphp

<a href="{{ route('properties.show', $property->slug) }}"
   class="group block rounded-2xl overflow-hidden transition-all duration-300 hover:-translate-y-0.5 shadow-sm hover:shadow-[0_4px_12px_rgba(0,0,0,0.10)]"
   style="background:#FEFCF8; border:1px solid #E8E0D4">

    {{-- ── IMAGE ── --}}
    <div class="relative {{ $compact ? 'h-44' : 'h-56' }} overflow-hidden" style="background:#E8E0D4">

        @if($cover)
            <img src="{{ asset('storage/' . $cover->file_path) }}"
                 alt="{{ $property->title }}"
                 loading="lazy"
                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                 onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
            {{-- Fallback icon (hidden unless onerror) --}}
            <div class="w-full h-full items-center justify-center hidden" style="display:none">
                <svg class="w-12 h-12" style="color:#8A7968" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                </svg>
            </div>
        @else
            <div class="w-full h-full flex flex-col items-center justify-center gap-2" style="background:#F0EDE8; color:#8A7968">
                <svg class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                </svg>
                <span class="text-xs">Pas de photo</span>
            </div>
        @endif

        {{-- Status badge (top-left) --}}
        <div class="absolute top-3 left-3 flex gap-1.5">
            @if($property->availability === 'a_risque')
                <span class="px-2 py-1 rounded-lg text-xs font-semibold text-white shadow-sm flex items-center gap-1" style="background:#B5271E">
                    <svg class="w-3 h-3 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                    </svg>
                    A risque
                </span>
            @elseif($property->availability === 'vendu')
                <span class="px-2 py-1 rounded-lg text-xs font-semibold text-white shadow-sm" style="background:#3A3A3C">Vendu</span>
            @elseif($property->availability === 'reserve')
                <span class="px-2 py-1 rounded-lg text-xs font-semibold text-white shadow-sm" style="background:#8A5C2A">Reserve</span>
            @elseif($property->availability === 'en_construction')
                <span class="px-2 py-1 rounded-lg text-xs font-semibold text-white shadow-sm" style="background:#1C1C1E">En construction</span>
            @endif
        </div>

        {{-- Transaction type + Featured badge (top-right) --}}
        <div class="absolute top-3 right-3 flex flex-col gap-1.5 items-end">
            @if($property->transaction_type === 'location')
                <span class="px-2 py-1 rounded-lg text-xs font-bold text-white shadow-sm" style="background:#B5622A">À louer</span>
            @elseif($property->transaction_type === 'vente_location')
                <span class="px-2 py-1 rounded-lg text-xs font-bold text-white shadow-sm" style="background:#6B5B4D">Vente/Location</span>
            @endif
            @if($property->is_featured)
            <span class="px-2 py-1 rounded-lg text-xs font-bold text-white shadow-sm flex items-center gap-1" style="background:#1C1C1E">
                <svg class="w-3 h-3 shrink-0" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                </svg>
                Vedette
            </span>
            @endif
        </div>

        {{-- Clarity badge + views counter (bottom, no gradient) --}}
        <div class="absolute bottom-3 left-3 right-3 flex items-center justify-between">
            <span class="text-xs font-semibold px-2 py-1 rounded-full {{ $property->getClarityBadgeClass() }}">
                {{ $property->getClarityLevelLabel() }} — {{ $property->clarity_score }}/100
            </span>
            @if($property->views_count > 0)
            <span class="text-xs flex items-center gap-1 px-2 py-0.5 rounded-full" style="background:rgba(28,28,30,0.55);color:#fff">
                <svg class="w-3 h-3 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
                {{ $property->views_count }}
            </span>
            @endif
        </div>
    </div>

    {{-- ── BODY ── --}}
    <div class="p-4">
        {{-- Location --}}
        <div class="flex items-center gap-1 text-xs mb-1.5" style="color:#8A7968">
            <svg class="w-3 h-3 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            <span>{{ $property->district ? $property->district.', ' : '' }}{{ $property->city }}</span>
        </div>

        {{-- Title --}}
        <h3 class="font-semibold text-sm leading-snug line-clamp-2 mb-2 transition-colors" style="color:#1C1C1E">
            {{ $property->title }}
        </h3>

        @if(!$compact)
        <p class="text-xs leading-relaxed line-clamp-2 mb-3" style="color:#8A7968">{{ $property->description }}</p>
        @endif

        {{-- Footer row --}}
        <div class="flex items-end justify-between pt-2" style="border-top:1px solid #F0EDE8">
            <div>
                @if($property->isForRent() && $property->monthly_rent)
                    <div class="font-bold text-sm" style="color:#1C1C1E">{{ $property->formatted_rent }}</div>
                    @if($property->isForSale() && $property->price)
                        <div class="text-xs" style="color:#8A7968">ou {{ $property->formatted_price }}</div>
                    @endif
                @else
                    <div class="font-bold text-sm" style="color:#1C1C1E">{{ $property->formatted_price }}</div>
                @endif
                <div class="text-xs mt-0.5" style="color:#8A7968">
                    {{ $property->getPropertyTypeLabel() }}@if($property->surface_area) · {{ $property->surface_area }}m²@endif
                    @if($property->isForRent() && $property->furnished)<span class="ml-1 px-1 py-0.5 rounded text-[10px] font-medium" style="background:#E8E0D4">Meublé</span>@endif
                </div>
            </div>
            <div class="w-7 h-7 rounded-full flex items-center justify-center transition-all group-hover:translate-x-0.5"
                 style="background:#B5622A">
                <svg class="w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                </svg>
            </div>
        </div>
    </div>
</a>
