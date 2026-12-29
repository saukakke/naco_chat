<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class State extends Model {
 protected $fillable=['name','code','is_fct'];
 protected function casts(): array { return ['is_fct'=>'boolean']; }
 public function lgas(){ return $this->hasMany(Lga::class); }
}
