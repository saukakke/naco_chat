<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivationChallenge extends Model
{
    protected $fillable = ['member_id','phone','code_hash','expires_at','attempts','consumed_at','request_ip'];
    protected function casts(): array { return ['expires_at'=>'datetime','consumed_at'=>'datetime']; }
}
