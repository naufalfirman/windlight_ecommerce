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
        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('size')->nullable()->comment('e.g. S, M, L, XL, XXL');
            $table->string('color')->nullable()->comment('Color name e.g. Black, White');
            $table->string('color_hex', 7)->nullable()->comment('Hex color code e.g. #000000');
            $table->integer('stock')->default(0);
            $table->decimal('price_adjustment', 12, 2)->default(0)->comment('Additional price on top of base price');
            $table->string('sku')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_variants');
    }
};
