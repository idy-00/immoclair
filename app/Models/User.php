<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'phone',
        'phone_verified', 'two_factor_enabled', 'avatar',
        'bio', 'address', 'city', 'company_name', 'website',
    ];

    // Privilege fields set only by explicit system/admin code — never mass-assigned
    protected $guarded = ['role', 'seller_type', 'status', 'verified_at', 'verified_by'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'verified_at' => 'datetime',
            'phone_verified' => 'boolean',
            'two_factor_enabled' => 'boolean',
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function isSeller(): bool { return $this->role === 'seller'; }
    public function isBuyer(): bool { return $this->role === 'buyer'; }
    public function isVerifier(): bool { return $this->role === 'verifier'; }
    public function isPartner(): bool { return $this->role === 'partner'; }
    public function isVerified(): bool { return $this->status === 'verified'; }

    public function properties() { return $this->hasMany(Property::class); }
    public function sellerDocuments() { return $this->hasMany(SellerDocument::class); }
    public function visitRequests() { return $this->hasMany(VisitRequest::class, 'buyer_id'); }
    public function reservations() { return $this->hasMany(Reservation::class, 'buyer_id'); }
    public function favorites() { return $this->hasMany(Favorite::class); }
    public function favoriteProperties() { return $this->belongsToMany(Property::class, 'favorites'); }
    public function appNotifications() { return $this->hasMany(AppNotification::class); }
    public function auditLogs() { return $this->hasMany(AuditLog::class); }
    public function otpCodes() { return $this->hasMany(OtpCode::class); }
    public function verifications() { return $this->hasMany(Verification::class, 'verifier_id'); }

    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar) return asset('storage/' . $this->avatar);
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=1B4F72&color=fff&size=128';
    }

    public function getRoleLabel(): string
    {
        return match($this->role) {
            'admin' => 'Administrateur',
            'seller' => 'Vendeur',
            'buyer' => 'Acheteur',
            'verifier' => 'Vérificateur',
            'partner' => 'Partenaire',
            default => 'Inconnu',
        };
    }

    public function getSellerTypeLabel(): string
    {
        return match($this->seller_type) {
            'promoteur' => 'Promoteur immobilier',
            'agence' => 'Agence immobilière',
            'particulier' => 'Particulier',
            'mandataire' => 'Mandataire',
            'heritier' => 'Héritier / Ayant droit',
            default => '',
        };
    }

    public function getStatusBadgeClass(): string
    {
        return match($this->status) {
            'verified' => 'badge-success',
            'pending' => 'badge-warning',
            'suspended' => 'badge-error',
            'rejected' => 'badge-error',
            default => 'badge-ghost',
        };
    }

    public function unreadNotificationsCount(): int
    {
        return AppNotification::where('user_id', $this->id)->where('read', false)->count();
    }
}
