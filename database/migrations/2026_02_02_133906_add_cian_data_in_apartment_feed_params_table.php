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
        Schema::table('apartment_feed_params', function (Blueprint $table) {
            $table->integer('cian_flat_rooms_count')->nullable();
            $table->integer('cian_floor_number')->nullable();
            $table->string('cian_external_id')->nullable();
            $table->string('cian_booking_status')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('apartment_feed_params', function (Blueprint $table) {
            $table->dropColumn('cian_flat_rooms_count');
            $table->dropColumn('cian_floor_number');
            $table->dropColumn('cian_external_id');
            $table->dropColumn('cian_booking_status');
        });
    }
};
