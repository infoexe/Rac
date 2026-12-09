<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Field extends Model
{
    public $incrementing = false;
    public $timestamps = false;
    protected $guarded = [];
    protected function casts(): array { return ['active' => 'boolean']; }
    public function short(): string { return 'C'.$this->id; }
}
