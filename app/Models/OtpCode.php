<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OtpCode extends Model
{
    protected $fillable = ['user_id', 'code', 'purpose', 'used', 'expires_at'];

    protected $casts = [
        'used' => 'boolean',
        'expires_at' => 'datetime',
    ];

    public function user() { return $this->belongsTo(User::class); }

    public function isValid(): bool
    {
        return !$this->used && $this->expires_at->isFuture();
    }
}
