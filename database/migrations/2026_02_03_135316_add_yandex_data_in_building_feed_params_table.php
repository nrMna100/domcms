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
            $table->string('yandex_address')->nullable();
            $table->double('yandex_lat_coord')->nullable();
            $table->double('yandex_lng_coord')->nullable();
            $table->integer('yandex_house_id')->nullable();
            $table->string('yandex_building_state')->nullable();
            $table->integer('yandex_built_year')->nullable();
            $table->smallInteger('yandex_ready_quarter')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('building_feed_params', function (Blueprint $table) {
            $table->dropColumn('yandex_address');
            $table->dropColumn('yandex_lat_coord');
            $table->dropColumn('yandex_lng_coord');
            $table->dropColumn('yandex_house_id');
            $table->dropColumn('yandex_building_state');
            $table->dropColumn('yandex_built_year');
            $table->dropColumn('yandex_ready_quarter');
        });
    }
};
