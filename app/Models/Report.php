<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = [
        'property_id', 'reporter_id', 'reason', 'description',
        'status', 'admin_notes', 'handled_by', 'handled_at',
    ];

    protected $casts = ['handled_at' => 'datetime'];

    public function property() { return $this->belongsTo(Property::class); }
    public function reporter() { return $this->belongsTo(User::class, 'reporter_id'); }

    public function getReasonLabel(): string
    {
        return match($this->reason) {
            'faux_document' => 'Faux document',
            'prix_trompeur' => 'Prix trompeur',
            'double_publication' => 'Double publication',
            'vendeur_non_autorise' => 'Vendeur non autorisé',
            'bien_inexistant' => 'Bien inexistant',
            'arnaque' => 'Arnaque',
            default => 'Autre',
        };
    }
}
