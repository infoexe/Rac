<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Team extends Model
{
    protected $guarded = ['id'];
    protected function casts(): array { return ['show_on_site' => 'boolean', 'active' => 'boolean', 'is_demo' => 'boolean']; }

    public function ageGroup(): BelongsTo { return $this->belongsTo(AgeGroup::class); }
    public function athletes(): HasMany { return $this->hasMany(Athlete::class); }
    public function staff(): BelongsToMany { return $this->belongsToMany(Staff::class, 'team_staff')->withPivot('role'); }
    public function activities(): HasMany { return $this->hasMany(Activity::class); }

    public function headCoach(): ?Staff
    {
        return $this->staff->firstWhere('pivot.role', 'treinador_principal');
    }

    /** Ordena por escalão e nome. */
    public function scopeOrdered(Builder $q): Builder
    {
        return $q->leftJoin('age_groups', 'age_groups.id', '=', 'teams.age_group_id')
            ->orderByRaw('coalesce(age_groups.sort_order, 99)')->orderBy('teams.name')->select('teams.*');
    }

    public function shortName(): string { return str_replace('[DEMO] ', '', $this->name); }
}
