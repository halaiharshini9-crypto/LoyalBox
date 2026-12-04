<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ProductCode extends Model {
    protected $fillable=['product_id','code_hash','code_last_four','status','generated_by','redeemed_by','redeemed_at'];
    protected function casts(): array { return ['redeemed_at'=>'datetime']; }
    public function product(){return $this->belongsTo(Product::class);}
    public function redeemer(){return $this->belongsTo(User::class,'redeemed_by');}
}
