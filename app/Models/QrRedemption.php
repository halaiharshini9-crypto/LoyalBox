<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class QrRedemption extends Model {
    protected $fillable=['user_id','product_code_id','points_awarded','redeemed_at'];
    protected function casts(): array {return ['redeemed_at'=>'datetime','points_awarded'=>'integer'];}
    public function user(){return $this->belongsTo(User::class);}
    public function productCode(){return $this->belongsTo(ProductCode::class);}
}
