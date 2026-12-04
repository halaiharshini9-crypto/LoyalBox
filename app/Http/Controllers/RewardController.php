<?php
namespace App\Http\Controllers;
use App\Models\Reward;
use App\Models\RewardTransaction;
use Illuminate\Support\Facades\DB;
class RewardController extends Controller {
    public function index(){return view('customer.rewards',['rewards'=>Reward::where('is_active',true)->get(),'balance'=>auth()->user()->points_balance]);}
    public function history(){return view('customer.history',['transactions'=>auth()->user()->transactions()->latest()->paginate(20)]);}
    public function redeem(Reward $reward){
        $user=auth()->user();
        $ok=DB::transaction(function()use($user,$reward){
            $user=$user->newQuery()->whereKey($user->id)->lockForUpdate()->first();
            if(!$reward->is_active || $user->points_balance<$reward->points_cost)return false;
            $user->decrement('points_balance',$reward->points_cost);
            RewardTransaction::create(['user_id'=>$user->id,'type'=>'redeemed','points'=>-$reward->points_cost,'description'=>'Redeemed: '.$reward->name]);
            return true;
        });
        return back()->with($ok?'success':'error',$ok?'Reward redeemed successfully.':'Not enough points or reward unavailable.');
    }
}
