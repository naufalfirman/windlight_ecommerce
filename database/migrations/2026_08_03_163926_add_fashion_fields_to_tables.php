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
        // Add note_to_buyer to products
        Schema::table('products', function (Blueprint $table) {
            $table->text('note_to_buyer')->nullable()->after('description');
        });

        // Add variant & buyer note fields to cart_items
        Schema::table('cart_items', function (Blueprint $table) {
            $table->string('size')->nullable()->after('quantity');
            $table->string('color')->nullable()->after('size');
            $table->text('buyer_note')->nullable()->after('color');
        });

        // Add variant & buyer note fields to order_items
        Schema::table('order_items', function (Blueprint $table) {
            $table->string('size')->nullable()->after('quantity');
            $table->string('color')->nullable()->after('size');
            $table->text('buyer_note')->nullable()->after('color');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tables', function (Blueprint $table) {
            //
        });
    }
};
