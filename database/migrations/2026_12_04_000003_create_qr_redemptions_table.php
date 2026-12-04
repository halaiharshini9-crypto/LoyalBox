<?php
use Illuminate\Database\Migrations\Migration;use Illuminate\Database\Schema\Blueprint;use Illuminate\Support\Facades\Schema;
return new class extends Migration {public function up():void{Schema::create('qr_redemptions',function(Blueprint $t){$t->id();$t->foreignId('user_id')->constrained()->cascadeOnDelete();$t->foreignId('product_code_id')->unique()->constrained()->cascadeOnDelete();$t->unsignedInteger('points_awarded');$t->timestamp('redeemed_at');$t->timestamps();});}public function down():void{Schema::dropIfExists('qr_redemptions');}};
