<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = [
        'property_id', 'buyer_id', 'advance_amount', 'status',
        'clarity_check_passed', 'buyer_message', 'seller_response',
        'admin_notes', 'seller_responded_at', 'admin_validated_at', 'admin_validated_by',
    ];

    protected $casts = [
        'clarity_check_passed' => 'boolean',
        'seller_responded_at' => 'datetime',
        'admin_validated_at' => 'datetime',
    ];

    public function property() { return $this->belongsTo(Property::class); }
    public function buyer() { return $this->belongsTo(User::class, 'buyer_id'); }

    public function getStatusLabel(): string
    {
        return match($this->status) {
            'pending' => 'En attente',
            'seller_approved' => 'Approuvé par le vendeur',
            'admin_validated' => 'Validé',
            'rejected' => 'Rejeté',
            'completed' => 'Complété',
            'cancelled' => 'Annulé',
            default => $this->status,
        };
    }
}
