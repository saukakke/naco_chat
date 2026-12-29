<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Ward extends Model {
 protected $fillable=['lga_id','name','source_reference'];
 public function lga(){ return $this->belongsTo(Lga::class); }
 public function units(){ return $this->hasMany(Unit::class); }
}
