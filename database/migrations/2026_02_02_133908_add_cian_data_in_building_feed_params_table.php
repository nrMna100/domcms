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
        Schema::table('building_feed_params', function (Blueprint $table) {
            $table->string('cian_address')->nullable();
            $table->double('cian_lat_coord')->nullable();
            $table->double('cian_lng_coord')->nullable();
            $table->integer('cian_building_id')->nullable();
            $table->string('cian_building_name')->nullable();
            $table->string('cian_phone_number')->nullable();
            $table->string('cian_phone_country_code')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('building_feed_params', function (Blueprint $table) {
            $table->dropColumn('cian_address');
            $table->dropColumn('cian_lat_coord');
            $table->dropColumn('cian_lng_coord');
            $table->dropColumn('cian_building_id');
            $table->dropColumn('cian_building_name');
            $table->dropColumn('cian_phone_number');
            $table->dropColumn('cian_phone_country_code');
        });
    }
};
