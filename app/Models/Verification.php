<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Verification extends Model
{
    protected $fillable = [
        'property_id', 'verifier_id', 'status',
        'has_titre_foncier', 'has_cadastral_plan', 'has_owner_id',
        'has_valid_mandat', 'has_no_mortgage', 'has_building_permit',
        'seller_identity_verified', 'no_dispute_found', 'docs_consistent', 'location_verified',
        'score', 'level', 'summary', 'internal_notes', 'complement_requests',
        'assigned_at', 'completed_at',
    ];

    protected $casts = [
        'has_titre_foncier' => 'boolean',
        'has_cadastral_plan' => 'boolean',
        'has_owner_id' => 'boolean',
        'has_valid_mandat' => 'boolean',
        'has_no_mortgage' => 'boolean',
        'has_building_permit' => 'boolean',
        'seller_identity_verified' => 'boolean',
        'no_dispute_found' => 'boolean',
        'docs_consistent' => 'boolean',
        'location_verified' => 'boolean',
        'complement_requests' => 'array',
        'assigned_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function property() { return $this->belongsTo(Property::class); }
    public function verifier() { return $this->belongsTo(User::class, 'verifier_id'); }

    // Score weights: titre_foncier=25, owner_id=15, cadastral=10, mandat=10,
    //   no_mortgage=10, identity=10, no_dispute=10, docs_consistent=5, location=3, permit=2
    public function recalculateScore(): void
    {
        $weights = [
            'has_titre_foncier' => 25,
            'has_owner_id' => 15,
            'has_cadastral_plan' => 10,
            'has_valid_mandat' => 10,
            'has_no_mortgage' => 10,
            'seller_identity_verified' => 10,
            'no_dispute_found' => 10,
            'docs_consistent' => 5,
            'location_verified' => 3,
            'has_building_permit' => 2,
        ];

        $score = 0;
        foreach ($weights as $field => $weight) {
            if ($this->$field) $score += $weight;
        }

        $this->score = $score;
        $this->level = $score >= 70 ? 'eleve' : ($score >= 40 ? 'moyen' : 'faible');
    }

    public function getStatusLabel(): string
    {
        return match($this->status) {
            'pending' => 'En attente',
            'in_progress' => 'En cours',
            'approved' => 'Approuvé',
            'rejected' => 'Rejeté',
            'complement_needed' => 'Compléments requis',
            default => $this->status,
        };
    }
}
