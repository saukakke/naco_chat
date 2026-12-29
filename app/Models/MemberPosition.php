<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MemberPosition extends Model
{
    protected $fillable = ['member_id','position_type_id','scope_level','state_id','lga_id','ward_id','unit_id','starts_at','ends_at','is_active','appointed_by','notes'];
    protected function casts(): array { return ['starts_at'=>'date','ends_at'=>'date','is_active'=>'boolean']; }
    public function member() { return $this->belongsTo(Member::class); }
    public function positionType() { return $this->belongsTo(PositionType::class); }
}
