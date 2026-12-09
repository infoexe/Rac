<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClubOfficial extends Model
{
    protected $guarded = ['id'];
    protected function casts(): array { return ["published" => "boolean"]; }
}
