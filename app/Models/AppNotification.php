<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppNotification extends Model
{
    protected $table = 'app_notifications';

    protected $fillable = [
        'user_id', 'title', 'body', 'type',
        'notifiable_type', 'notifiable_id', 'read', 'data', 'fcm_token',
    ];

    protected $casts = [
        'read' => 'boolean',
        'data' => 'array',
    ];

    public function user() { return $this->belongsTo(User::class); }
    public function notifiable() { return $this->morphTo(); }

    public static function send(int $userId, string $title, string $body, string $type, $notifiable = null, array $data = []): self
    {
        return self::create([
            'user_id' => $userId,
            'title' => $title,
            'body' => $body,
            'type' => $type,
            'notifiable_type' => $notifiable ? get_class($notifiable) : null,
            'notifiable_id' => $notifiable?->id,
            'data' => $data,
        ]);
    }
}
