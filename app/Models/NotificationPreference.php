<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotificationPreference extends Model
{
    protected $fillable = [
        'user_id',
        'website_enabled',
        'email_enabled',
        'preferences',
    ];

    protected function casts(): array
    {
        return [
            'website_enabled' => 'boolean',
            'email_enabled' => 'boolean',
            'preferences' => 'array',
        ];
    }

    
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}