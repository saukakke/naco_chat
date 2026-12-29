<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PositionType extends Model
{
    protected $fillable = ['name','code','is_national'];
    protected function casts(): array { return ['is_national'=>'boolean']; }
}
