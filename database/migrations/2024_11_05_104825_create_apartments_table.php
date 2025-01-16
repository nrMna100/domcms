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
        Schema::create('apartments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->timestamps();
            $table->integer('area')->nullable();
            $table->string('building_id')->nullable();
            $table->string('commerce_type')->nullable();
            $table->date('deadline')->nullable();
            $table->text('description')->nullable();
            $table->integer('discount')->nullable()->default(0);
            $table->integer('entrance')->nullable();
            $table->string('external_id')->nullable();
            $table->string('finishing_type')->nullable();
            $table->integer('floor')->nullable();
            $table->string('group_id')->nullable();
            $table->boolean('is_active')->nullable()->default(1);
            $table->boolean('is_promotional')->default(false);
            $table->string('name')->nullable();
            $table->integer('number')->nullable();
            $table->integer('order')->nullable()->default(1);
            $table->string('parking_type')->nullable();
            $table->string('plan_type')->nullable();
            $table->integer('price')->nullable()->default(0);
            $table->integer('price_per_meter')->nullable()->default(0);
            $table->string('residential_complex_id');
            $table->integer('room_count')->nullable()->default(0);
            $table->integer('sector')->nullable();
            $table->string('status')->nullable();
            $table->string('type')->nullable()->default('apartment');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('apartments');
    }
};
