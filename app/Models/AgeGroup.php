<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AgeGroup extends Model
{
    protected $guarded = ['id'];
    public function teams(): HasMany { return $this->hasMany(Team::class); }
    public function athletes(): HasMany { return $this->hasMany(Athlete::class); }
    public function coordinators(): BelongsToMany { return $this->belongsToMany(Staff::class, 'age_group_staff'); }
}
