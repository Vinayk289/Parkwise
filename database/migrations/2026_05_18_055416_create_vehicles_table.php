<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('plate_number');
            $table->string('vehicle_type')->default('Car'); // Car, Bike, SUV
            $table->string('nickname')->nullable(); // e.g. "My Honda City"
            $table->timestamps();
        });

        // Add vehicle_plate to bookings for tracking
        Schema::table('bookings', function (Blueprint $table) {
            $table->string('vehicle_plate')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn('vehicle_plate');
        });
        Schema::dropIfExists('vehicles');
    }
};
