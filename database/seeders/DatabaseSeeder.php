<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\User;use App\Models\Product;use App\Models\Reward;use Illuminate\Support\Facades\Hash;
class DatabaseSeeder extends Seeder {
 public function run():void {
  User::updateOrCreate(['email'=>'admin@loyalbox.test'],['name'=>'LoyalBox Admin','password'=>Hash::make('ChangeMe123!'),'role'=>'admin','points_balance'=>0]);
  User::updateOrCreate(['email'=>'customer@loyalbox.test'],['name'=>'Demo Customer','password'=>Hash::make('ChangeMe123!'),'role'=>'customer','points_balance'=>100]);
  $p1=Product::updateOrCreate(['sku'=>'LB-W01'],['name'=>'Mineral Water 1L','points_per_box'=>10,'is_active'=>true]);
  Product::updateOrCreate(['sku'=>'LB-W05'],['name'=>'Mineral Water 500ml','points_per_box'=>5,'is_active'=>true]);
  Product::updateOrCreate(['sku'=>'LB-W20'],['name'=>'Mineral Water 20L','points_per_box'=>30,'is_active'=>true]);
  Reward::updateOrCreate(['name'=>'10% Purchase Discount'],['description'=>'Discount on an eligible future purchase.','points_cost'=>50,'is_active'=>true]);
  Reward::updateOrCreate(['name'=>'₹100 Voucher'],['description'=>'A voucher for an eligible order.','points_cost'=>100,'is_active'=>true]);
 }
}
