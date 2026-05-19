<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('parking_lots', function (Blueprint $table) {
            $table->boolean('cars_enabled')->default(true);
            $table->boolean('bikes_enabled')->default(false);
            $table->integer('total_car_slots')->default(0);
            $table->integer('available_car_slots')->default(0);
            $table->integer('total_bike_slots')->default(0);
            $table->integer('available_bike_slots')->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('parking_lots', function (Blueprint $table) {
            $table->dropColumn(['cars_enabled', 'bikes_enabled', 'total_car_slots', 'available_car_slots', 'total_bike_slots', 'available_bike_slots']);
        });
    }
};
