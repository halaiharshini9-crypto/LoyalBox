<?php
namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Product;
use App\Models\ProductCode;
use App\Models\QrRedemption;
class DashboardController extends Controller {
    public function index(){
        $user=auth()->user();
        if($user->role==='admin'){
            return view('dashboard.admin',[
                'customers'=>User::where('role','customer')->count(),
                'products'=>Product::count(),
                'codes'=>ProductCode::count(),
                'redeemed'=>ProductCode::where('status','redeemed')->count(),
                'recent'=>QrRedemption::with(['user','productCode.product'])->latest()->take(8)->get()
            ]);
        }
        return view('dashboard.customer',[
            'balance'=>$user->points_balance,
            'scans'=>$user->scans()->count(),
            'transactions'=>$user->transactions()->latest()->take(8)->get()
        ]);
    }
    public function customers(){
        return view('admin.customers',['customers'=>User::where('role','customer')->latest()->paginate(15)]);
    }
}
