<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamStaff extends Model
{
    protected $table = 'team_staff';
    public $incrementing = false;
    public $timestamps = false;
    protected $guarded = [];
}
