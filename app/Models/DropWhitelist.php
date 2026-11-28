<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DropWhitelist extends Model
{
    protected $fillable = [
        'drop_id',
        'user_id',
        'full_name',
        'email',
        'phone',
        'wilaya',
        'preferred_size',
        'motivation',
        'terms_accepted',
        'status',
        'access_key',
        'access_window',
        'drop_opened_notified_at',
        'drop_opened_notification_status',
        'created_at',
        'updated_at',
    ];

    protected function casts(): array
    {
        return [
            'terms_accepted' => 'boolean',
            'drop_opened_notified_at' => 'datetime',
        ];
    }

    public function drop()
    {
        return $this->belongsTo(Drop::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
