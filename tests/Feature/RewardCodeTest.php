<?php
namespace Tests\Feature;
use App\Models\User;use App\Models\Product;use App\Models\ProductCode;use Illuminate\Foundation\Testing\RefreshDatabase;use Illuminate\Support\Str;use Tests\TestCase;
class RewardCodeTest extends TestCase {
 use RefreshDatabase;
 public function test_customer_can_redeem_valid_code_only_once():void {
  $user=User::factory()->create(['role'=>'customer','points_balance'=>0]);
  $product=Product::create(['name'=>'Water 1L','sku'=>'W1','points_per_box'=>10,'is_active'=>true]);
  $token=Str::random(48);
  ProductCode::create(['product_id'=>$product->id,'code_hash'=>hash('sha256',$token),'code_last_four'=>substr($token,-4),'status'=>'unused']);
  $this->actingAs($user)->post(route('scan.redeem'),['code'=>$token])->assertRedirect();
  $this->assertDatabaseHas('users',['id'=>$user->id,'points_balance'=>10]);
  $this->actingAs($user)->post(route('scan.redeem'),['code'=>$token])->assertSessionHasErrors('code');
  $this->assertDatabaseHas('users',['id'=>$user->id,'points_balance'=>10]);
 }
}
