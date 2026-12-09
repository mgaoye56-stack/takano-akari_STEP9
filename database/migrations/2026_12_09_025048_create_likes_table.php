<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('likes', function (Blueprint $table) {
            $table->id();

            // ユーザとの関連付け
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // 商品との関連付け
            $table->foreignId('product_id')
                ->constrained()
                ->cascadeOnDelete();

            // 同じユーザが同じ商品に複数回いいねできないようにする
            $table->unique(['user_id', 'product_id']);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('likes');
    }
};