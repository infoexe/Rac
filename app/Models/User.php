<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role', 'active', 'staff_id'];
    protected $hidden = ['password', 'remember_token'];
    protected $attributes = ['role' => 'consulta', 'active' => true];

    protected function casts(): array
    {
        return ['email_verified_at' => 'datetime', 'last_login_at' => 'datetime', 'password' => 'hashed', 'active' => 'boolean'];
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class);
    }

    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function isManager(): bool { return in_array($this->role, ['admin', 'coordenador']); }
    public function isCoach(): bool { return $this->role === 'treinador'; }

    /** IDs das equipas atribuídas (perfil Treinador). */
    public function teamIds(): array
    {
        if (! $this->staff_id) return [];
        static $cache = [];
        return $cache[$this->id] ??= TeamStaff::where('staff_id', $this->staff_id)->pluck('team_id')->unique()->values()->all();
    }

    public function canSeeTeam(?int $teamId): bool
    {
        if ($this->role !== 'treinador') return true;
        return $teamId !== null && in_array($teamId, $this->teamIds());
    }

    /** Pode ver contactos e dados do encarregado de educação. */
    public function canSeePersonalData(): bool { return $this->role !== 'consulta'; }
}
