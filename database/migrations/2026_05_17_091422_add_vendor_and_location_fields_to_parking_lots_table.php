<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Adds vendor ownership, city/area for search, and operational details to parking lots.
     */
    public function up(): void
    {
        Schema::table('parking_lots', function (Blueprint $table) {
            // Link each parking lot to the vendor (user) who manages it
            $table->foreignId('vendor_id')->nullable()->after('id')->constrained('users')->nullOnDelete();

            // Location fields for search and filtering
            $table->string('city')->default('Delhi')->after('address');
            $table->string('area')->nullable()->after('city');

            // Parking type: MCD = govt managed, Private = malls/offices, Residential = housing societies
            $table->enum('type', ['MCD', 'Private', 'Residential'])->default('MCD')->after('is_covered');

            // Operating hours
            $table->string('operating_hours')->default('24/7')->after('type');

            // Image URL for the parking lot card
            $table->string('image_url')->nullable()->after('operating_hours');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('parking_lots', function (Blueprint $table) {
            $table->dropForeign(['vendor_id']);
            $table->dropColumn(['vendor_id', 'city', 'area', 'type', 'operating_hours', 'image_url']);
        });
    }
};
