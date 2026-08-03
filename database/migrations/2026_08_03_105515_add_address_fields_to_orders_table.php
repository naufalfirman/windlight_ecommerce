<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('recipient_name')->nullable()->after('service');
            $table->string('phone')->nullable()->after('recipient_name');
            $table->text('address')->nullable()->after('phone');
            $table->string('province_name')->nullable()->after('address');
            $table->string('city_name')->nullable()->after('province_name');
            $table->string('postal_code')->nullable()->after('city_name');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['recipient_name', 'phone', 'address', 'province_name', 'city_name', 'postal_code']);
        });
    }
};
