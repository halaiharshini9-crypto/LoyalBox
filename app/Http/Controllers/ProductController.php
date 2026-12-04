<?php
namespace App\Http\Controllers;
use App\Models\Product;
use Illuminate\Http\Request;
class ProductController extends Controller {
    public function index(){return view('admin.products',['products'=>Product::latest()->paginate(15)]);}
    public function store(Request $request){
        $data=$request->validate(['name'=>'required|string|max:150','sku'=>'required|string|max:60|unique:products','points_per_box'=>'required|integer|min:1|max:100000']);
        Product::create($data+['is_active'=>true]);
        return back()->with('success','Product created successfully.');
    }
}
