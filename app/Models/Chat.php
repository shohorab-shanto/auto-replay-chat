<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Chat extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid',
        'guest_name',
        'guest_email',
        'agent_id',
        'auto_reply_enabled',
        'is_active',
        'last_activity_at',
    ];

    protected static function booted(): void
    {
        static::creating(function (Chat $chat) {
            if (!$chat->uuid) {
                $chat->uuid = (string) Str::uuid();
            }
        });
    }

    public function agent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }
}