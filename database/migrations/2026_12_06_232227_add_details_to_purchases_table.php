<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('purchases', function (Blueprint $table) {
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

        $table->foreignId('product_id')
            ->nullable()
            ->constrained()
            ->nullOnDelete();

        $table->string('product_name');
        $table->text('product_description')->nullable();
        $table->unsignedInteger('quantity');
        $table->unsignedInteger('price');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('purchases', function (Blueprint $table) {
            $table->dropConstrainedForeignId('product_id');
            $table->dropConstrainedForeignId('user_id');

            $table->dropColumn([
                'product_name',
                'product_description',
                'quantity',
                'price',
            ]);
        });
    }
};
