<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class AccessLog extends Model
{
    public const UPDATED_AT = null;
    protected $guarded = [];
    protected function casts(): array { return ['details' => 'array', 'created_at' => 'datetime']; }

    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo { return $this->belongsTo(User::class); }

    public static function record(string $event, array $details = [], ?User $user = null): void
    {
        $user ??= Auth::user();
        static::create([
            'user_id' => $user?->id, 'email' => $user?->email ?? ($details['email'] ?? null), 'event' => $event,
            'details' => $details ?: null, 'ip' => request()?->ip(), 'user_agent' => substr((string) request()?->userAgent(), 0, 500),
        ]);
    }
}
