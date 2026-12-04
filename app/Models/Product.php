<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Product extends Model {
    protected $fillable=['name','sku','points_per_box','is_active'];
    protected function casts(): array { return ['points_per_box'=>'integer','is_active'=>'boolean']; }
    public function codes(){ return $this->hasMany(ProductCode::class); }
}
