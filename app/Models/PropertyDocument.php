<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyDocument extends Model
{
    protected $fillable = [
        'property_id', 'user_id', 'doc_type', 'file_path', 'original_name',
        'is_sensitive', 'status', 'verifier_notes', 'rejection_reason',
        'verified_by', 'verified_at',
    ];

    protected $casts = [
        'is_sensitive' => 'boolean',
        'verified_at' => 'datetime',
    ];

    public function property() { return $this->belongsTo(Property::class); }
    public function uploader() { return $this->belongsTo(User::class, 'user_id'); }
    public function verifier() { return $this->belongsTo(User::class, 'verified_by'); }

    public function getDocTypeLabel(): string
    {
        return match($this->doc_type) {
            'titre_foncier' => 'Titre foncier',
            'bail' => 'Bail',
            'nicad' => 'NICAD',
            'plan_cadastral' => 'Plan cadastral',
            'autorisation_construire' => 'Autorisation de construire',
            'autorisation_vendre' => 'Autorisation de vendre',
            'mandat_vente' => 'Mandat de vente',
            'mandat_gestion_locative' => 'Mandat de gestion locative',
            'procuration' => 'Procuration',
            'piece_identite_proprietaire' => "Pièce d'identité propriétaire",
            'certificat_heredite' => "Certificat d'hérédité",
            'acte_notoriete' => 'Acte de notoriété',
            'compromis_vente' => 'Compromis de vente',
            'permis_construire' => 'Permis de construire',
            'attestation_conformite' => 'Attestation de conformité',
            default => 'Autre document',
        };
    }
}
