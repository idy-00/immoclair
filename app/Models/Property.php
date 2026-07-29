<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Property extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id', 'title', 'slug', 'property_type', 'seller_type',
        'transaction_type', 'description', 'price', 'monthly_rent',
        'charges_included', 'charges_detail', 'deposit_months',
        'lease_duration_months', 'furnished', 'available_from', 'tenant_type_preferred',
        'advance_required', 'payment_terms',
        'surface_area', 'address', 'city', 'district', 'latitude', 'longitude',
        'availability', 'clarity_score', 'clarity_level', 'status',
        'rejection_reason', 'admin_notes', 'reviewed_by', 'reviewed_at',
        'published_at', 'views_count', 'favorites_count', 'is_featured',
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
        'published_at' => 'datetime',
        'available_from' => 'date',
        'is_featured' => 'boolean',
        'charges_included' => 'boolean',
        'furnished' => 'boolean',
        'price' => 'decimal:0',
        'monthly_rent' => 'decimal:0',
        'advance_required' => 'decimal:0',
        'surface_area' => 'decimal:2',
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($property) {
            if (empty($property->slug)) {
                $property->slug = Str::slug($property->title) . '-' . uniqid();
            }
        });
    }

    public function seller() { return $this->belongsTo(User::class, 'user_id'); }
    public function media() { return $this->hasMany(PropertyMedia::class)->orderBy('sort_order'); }
    public function coverPhoto() { return $this->hasOne(PropertyMedia::class)->where('is_cover', true)->where('media_type', 'photo'); }
    public function photos() { return $this->hasMany(PropertyMedia::class)->where('media_type', 'photo'); }
    public function documents() { return $this->hasMany(PropertyDocument::class); }
    public function verification() { return $this->hasOne(Verification::class)->latest(); }
    public function visitRequests() { return $this->hasMany(VisitRequest::class); }
    public function reservations() { return $this->hasMany(Reservation::class); }
    public function reports() { return $this->hasMany(Report::class); }
    public function favoritedBy() { return $this->belongsToMany(User::class, 'favorites'); }

    public function getFormattedPriceAttribute(): string
    {
        return number_format($this->price, 0, ',', ' ') . ' FCFA';
    }

    public function getFormattedRentAttribute(): string
    {
        return number_format($this->monthly_rent, 0, ',', ' ') . ' FCFA/mois';
    }

    public function getDisplayPriceAttribute(): string
    {
        if ($this->isForRent()) {
            return $this->formatted_rent;
        }
        return $this->formatted_price;
    }

    public function isForSale(): bool
    {
        return in_array($this->transaction_type, ['vente', 'vente_location']);
    }

    public function isForRent(): bool
    {
        return in_array($this->transaction_type, ['location', 'vente_location']);
    }

    public function getTransactionTypeLabel(): string
    {
        return match($this->transaction_type) {
            'vente' => 'À vendre',
            'location' => 'À louer',
            'vente_location' => 'Vente ou location',
            default => 'À vendre',
        };
    }

    public function getTenantTypeLabel(): string
    {
        return match($this->tenant_type_preferred) {
            'particulier' => 'Particulier',
            'entreprise' => 'Entreprise',
            'etudiant' => 'Étudiant',
            default => 'Tous profils',
        };
    }

    public function getPropertyTypeLabel(): string
    {
        return match($this->property_type) {
            'terrain' => 'Terrain',
            'parcelle_viabilisee' => 'Parcelle viabilisée',
            'maison' => 'Maison',
            'villa' => 'Villa',
            'appartement' => 'Appartement',
            'logement_social' => 'Logement social',
            'bien_construction' => 'Bien en construction',
            'bureau' => 'Bureau',
            'local_commercial' => 'Local commercial',
            'entrepot' => 'Entrepôt',
            'programme_immobilier' => 'Programme immobilier',
            'bien_sensible' => 'Bien sensible',
            default => $this->property_type,
        };
    }

    public function getAvailabilityLabel(): string
    {
        return match($this->availability) {
            'disponible' => 'Disponible',
            'reserve' => 'Réservé',
            'vendu' => 'Vendu',
            'loue' => 'Loué',
            'en_preavis' => 'En préavis',
            'en_construction' => 'En construction',
            'en_verification' => 'En vérification',
            'suspendu' => 'Suspendu',
            'a_risque' => 'À risque',
            default => $this->availability,
        };
    }

    public function getClarityBadgeClass(): string
    {
        return match($this->clarity_level) {
            'eleve' => 'clarity-high',
            'moyen' => 'clarity-medium',
            'faible' => 'clarity-low',
            default => 'clarity-low',
        };
    }

    public function getClarityLevelLabel(): string
    {
        return match($this->clarity_level) {
            'eleve' => 'Élevé',
            'moyen' => 'Moyen',
            'faible' => 'Faible',
            default => 'Non évalué',
        };
    }

    public function scopePublished($query) { return $query->where('status', 'published'); }
    public function scopeFeatured($query) { return $query->where('is_featured', true); }
    public function scopeAvailable($query) { return $query->where('availability', 'disponible'); }

    public function scopeForSale($query) { return $query->whereIn('transaction_type', ['vente', 'vente_location']); }
    public function scopeForRent($query) { return $query->whereIn('transaction_type', ['location', 'vente_location']); }

    public function scopeFilter($query, array $filters)
    {
        if (!empty($filters['transaction_type'])) {
            if ($filters['transaction_type'] === 'vente') {
                $query->forSale();
            } elseif ($filters['transaction_type'] === 'location') {
                $query->forRent();
            }
        }
        if (!empty($filters['city'])) $query->where('city', $filters['city']);
        if (!empty($filters['property_type'])) $query->where('property_type', $filters['property_type']);
        if (!empty($filters['seller_type'])) $query->where('seller_type', $filters['seller_type']);
        if (!empty($filters['clarity_level'])) $query->where('clarity_level', $filters['clarity_level']);
        if (!empty($filters['availability'])) $query->where('availability', $filters['availability']);
        if (!empty($filters['furnished'])) $query->where('furnished', true);

        $isRental = ($filters['transaction_type'] ?? '') === 'location';
        if ($isRental) {
            if (!empty($filters['min_rent'])) $query->where('monthly_rent', '>=', $filters['min_rent']);
            if (!empty($filters['max_rent'])) $query->where('monthly_rent', '<=', $filters['max_rent']);
        } else {
            if (!empty($filters['min_price'])) $query->where('price', '>=', $filters['min_price']);
            if (!empty($filters['max_price'])) $query->where('price', '<=', $filters['max_price']);
        }

        if (!empty($filters['search'])) {
            $query->where(function($q) use ($filters) {
                $q->where('title', 'like', '%'.$filters['search'].'%')
                  ->orWhere('description', 'like', '%'.$filters['search'].'%')
                  ->orWhere('address', 'like', '%'.$filters['search'].'%')
                  ->orWhere('city', 'like', '%'.$filters['search'].'%');
            });
        }
        return $query;
    }
}
