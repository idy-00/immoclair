<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyMedia extends Model
{
    protected $fillable = [
        'property_id', 'media_type', 'file_path', 'original_name',
        'caption', 'is_cover', 'sort_order',
    ];

    protected $casts = ['is_cover' => 'boolean'];

    public function property() { return $this->belongsTo(Property::class); }

    public function getUrlAttribute(): string { return asset('storage/' . $this->file_path); }
}
