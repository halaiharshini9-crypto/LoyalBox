<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class RewardTransaction extends Model {
    protected $fillable=['user_id','type','points','description'];
    protected function casts(): array {return ['points'=>'integer'];}
    public function user(){return $this->belongsTo(User::class);}
}
