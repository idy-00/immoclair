<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SellerDocument extends Model
{
    protected $fillable = [
        'user_id', 'doc_type', 'file_path', 'original_name',
        'status', 'rejection_reason', 'reviewed_by', 'reviewed_at',
    ];

    protected $casts = ['reviewed_at' => 'datetime'];

    public function user() { return $this->belongsTo(User::class); }
    public function reviewer() { return $this->belongsTo(User::class, 'reviewed_by'); }

    public function getDocTypeLabel(): string
    {
        return match($this->doc_type) {
            'id_card' => "Carte d'identité",
            'passport' => 'Passeport',
            'driving_license' => 'Permis de conduire',
            'registre_commerce' => 'Registre de commerce',
            'ninea' => 'NINEA',
            'mandat_vente' => 'Mandat de vente',
            'procuration' => 'Procuration',
            'certificat_heredite' => "Certificat d'hérédité",
            'acte_notoriete' => 'Acte de notoriété',
            default => 'Autre document',
        };
    }
}
