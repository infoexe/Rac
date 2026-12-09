<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Staff extends Model
{
    protected $table = 'staff';
    protected $guarded = ['id'];
    protected function casts(): array { return ['show_on_site' => 'boolean', 'active' => 'boolean', 'is_demo' => 'boolean']; }

    public function teams(): BelongsToMany { return $this->belongsToMany(Team::class, 'team_staff')->withPivot('role'); }
    public function ageGroups(): BelongsToMany { return $this->belongsToMany(AgeGroup::class, 'age_group_staff'); }
    public function user(): HasOne { return $this->hasOne(User::class); }
    public function activities(): \Illuminate\Database\Eloquent\Relations\HasMany { return $this->hasMany(Activity::class, "coach_id"); }
    public function displayName(): string { return str_replace("[DEMO] ", "", $this->full_name); }
}
