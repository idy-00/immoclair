<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VisitRequest extends Model
{
    protected $fillable = [
        'property_id', 'buyer_id', 'visit_type', 'preferred_date',
        'confirmed_date', 'status', 'message', 'seller_notes',
    ];

    protected $casts = [
        'preferred_date' => 'datetime',
        'confirmed_date' => 'datetime',
    ];

    public function property() { return $this->belongsTo(Property::class); }
    public function buyer() { return $this->belongsTo(User::class, 'buyer_id'); }

    public function getVisitTypeLabel(): string
    {
        return match($this->visit_type) {
            'physique' => 'Visite physique',
            'virtuelle' => 'Visite virtuelle',
            'video_diaspora' => 'Vidéo (Diaspora)',
            default => $this->visit_type,
        };
    }
}
