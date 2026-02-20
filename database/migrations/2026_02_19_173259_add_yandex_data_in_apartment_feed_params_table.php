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
            $table->string('yandex_deal_status')->nullable();
            $table->float('yandex_living_space', 2)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('apartment_feed_params', function (Blueprint $table) {
            $table->dropColumn('yandex_deal_status');
            $table->dropColumn('yandex_living_space');
        });
    }
};
