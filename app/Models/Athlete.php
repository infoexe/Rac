<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Athlete extends Model
{
    protected $guarded = ['id', 'is_demo', 'created_by', 'photo_path', 'archived_at'];

    /** Campos com dados pessoais (ocultos ao perfil Consulta). */
    public const PERSONAL = ['phone', 'email', 'guardian_name', 'guardian_relation', 'guardian_phone', 'guardian_email', 'notes', 'medical_exam_until'];

    protected function casts(): array
    {
        return ['birth_date' => 'date', 'medical_exam_until' => 'date', 'consent_date' => 'date', 'archived_at' => 'datetime',
            'consent_data' => 'boolean', 'consent_photos' => 'boolean', 'is_demo' => 'boolean'];
    }

    public function team(): BelongsTo { return $this->belongsTo(Team::class); }
    public function ageGroup(): BelongsTo { return $this->belongsTo(AgeGroup::class); }
    public function histories(): HasMany { return $this->hasMany(AthleteHistory::class)->orderByDesc('season'); }

    public function age(): ?int { return $this->birth_date?->age; }
    public function isMinor(): bool { return $this->birth_date !== null && $this->birth_date->age < 18; }

    /** Restringe às equipas que o utilizador pode ver. */
    public function scopeVisibleTo(Builder $q, User $u): Builder
    {
        return $u->role === 'treinador' ? $q->whereIn('team_id', $u->teamIds() ?: [0]) : $q;
    }
}
