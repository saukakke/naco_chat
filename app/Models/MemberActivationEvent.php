<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MemberActivationEvent extends Model
{
    protected $fillable = ['event','channel','metadata'];
    protected function casts(): array { return ['metadata'=>'array']; }
}
