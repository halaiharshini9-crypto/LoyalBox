<?php
namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\ProductCode;
use App\Models\QrRedemption;
use App\Models\RewardTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;
class QrCodeController extends Controller {
    public function showScan(){return view('customer.scan');}
    public function index(){return view('admin.codes',['codes'=>ProductCode::with('product')->latest()->paginate(20)]);}
    public function generate(Request $request, Product $product){
        $data=$request->validate(['quantity'=>'required|integer|min:1|max:100']);
        $plain=[];
        for($i=0;$i<$data['quantity'];$i++){
            $token=Str::random(48);
            ProductCode::create(['product_id'=>$product->id,'code_hash'=>hash('sha256',$token),'code_last_four'=>substr($token,-4),'status'=>'unused','generated_by'=>auth()->id()]);
            $plain[]=$token;
        }
        return back()->with('generated_codes',$plain)->with('success',count($plain).' secure codes generated. Copy them now; only the hash is stored.');
    }
    public function redeem(Request $request){
        $data=$request->validate(['code'=>'required|string|max:100']);
        $hash=hash('sha256',trim($data['code']));
        try {
            $result=DB::transaction(function() use($hash){
                $code=ProductCode::where('code_hash',$hash)->lockForUpdate()->first();
                if(!$code || $code->status!=='unused') return ['ok'=>false,'message'=>'Invalid or already redeemed code.'];
                $user=auth()->user(); $product=$code->product;
                $code->update(['status'=>'redeemed','redeemed_by'=>$user->id,'redeemed_at'=>now()]);
                QrRedemption::create(['user_id'=>$user->id,'product_code_id'=>$code->id,'points_awarded'=>$product->points_per_box,'redeemed_at'=>now()]);
                $user->increment('points_balance',$product->points_per_box);
                RewardTransaction::create(['user_id'=>$user->id,'type'=>'earned','points'=>$product->points_per_box,'description'=>'Purchase verified: '.$product->name]);
                return ['ok'=>true,'message'=>$product->points_per_box.' reward points added to your account.'];
            });
        } catch (\Throwable $e) { report($e); return back()->withErrors(['code'=>'Unable to process this code right now. Please try again.'])->withInput(); }
        return $result['ok']?back()->with('success',$result['message']):back()->withErrors(['code'=>$result['message']])->withInput();
    }
}
