<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Laravel\Sanctum\HasApiTokens;

class Member extends Authenticatable
{
    use HasApiTokens, SoftDeletes;

    protected $fillable = ['service_number','first_name','middle_name','last_name','phone','email','password','rank_id','state_id','lga_id','ward_id','unit_id','photo_path','status','phone_verified_at','activated_at'];
    protected $hidden = ['password','remember_token'];
    protected function casts(): array { return ['password'=>'hashed','phone_verified_at'=>'datetime','activated_at'=>'datetime']; }
    public function rank() { return $this->belongsTo(Rank::class); }
    public function state() { return $this->belongsTo(State::class); }
    public function lga() { return $this->belongsTo(Lga::class); }
    public function ward() { return $this->belongsTo(Ward::class); }
    public function unit() { return $this->belongsTo(Unit::class); }
    public function positions() { return $this->hasMany(MemberPosition::class); }
    public function activePosition() { return $this->hasOne(MemberPosition::class)->where('is_active', true); }
    public function activationEvents() { return $this->hasMany(MemberActivationEvent::class); }
    public function scopeActive($query) { return $query->where('status','active'); }
}
