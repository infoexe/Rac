<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResearchItem extends Model
{
    protected $guarded = ['id'];
    protected function casts(): array { return ["consulted_on" => "date", "sources" => "array", "needs_board_confirmation" => "boolean"]; }
}
