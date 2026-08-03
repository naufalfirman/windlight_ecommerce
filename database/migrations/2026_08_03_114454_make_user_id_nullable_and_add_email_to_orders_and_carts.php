<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Update carts table
        Schema::table('carts', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->change();
            $table->string('session_id')->nullable()->after('user_id');
        });

        // Update orders table
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->change();
            $table->string('email')->nullable()->after('invoice_number');
        });
    }

    public function down(): void
    {
        // Down migration might be tricky with doctrine/dbal constraints, 
        // but for development we can just drop columns or change back.
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('email');
            $table->foreignId('user_id')->nullable(false)->change();
        });

        Schema::table('carts', function (Blueprint $table) {
            $table->dropColumn('session_id');
            $table->foreignId('user_id')->nullable(false)->change();
        });
    }
};
