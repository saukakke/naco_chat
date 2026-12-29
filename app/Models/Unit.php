<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Unit extends Model {
 protected $fillable=['ward_id','label'];
 public function ward(){ return $this->belongsTo(Ward::class); }
}
