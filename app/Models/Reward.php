<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Reward extends Model {
    protected $fillable=['name','description','points_cost','is_active'];
    protected function casts(): array {return ['points_cost'=>'integer','is_active'=>'boolean'];}
}
