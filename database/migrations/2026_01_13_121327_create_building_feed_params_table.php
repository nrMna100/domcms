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
        Schema::create('building_feed_params', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('building_id')->unique()->constrained()->onDelete('cascade');
            $table->string('avito_house_type')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('building_feed_params');
    }
};
