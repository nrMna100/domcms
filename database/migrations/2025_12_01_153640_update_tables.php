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
        Schema::table('residential_complexes', function (Blueprint $table) {
            $table->dropIfExists();
        });
        Schema::table('residential_complex_labels', function (Blueprint $table) {
            $table->dropIfExists();
        });
        Schema::table('residential_complex_tags', function (Blueprint $table) {
            $table->dropIfExists();
        });
        Schema::table('buildings', function (Blueprint $table) {
            $table->dropColumn('residential_complex_id');
        });
        Schema::table('apartments', function (Blueprint $table) {
            $table->dropColumn('residential_complex_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('residential_complexes', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->unsignedBigInteger('user_id');
            $table->string('residential_complex_id');
            $table->string('price_prefix')->nullable();
            $table->string('price_postfix')->nullable();
        });
        Schema::create('residential_complex_labels', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('residential_complex_id');
            $table->unsignedBigInteger('label_id');
        });
        Schema::create('residential_complex_tags', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('residential_complex_id');
            $table->unsignedBigInteger('tag_id');
        });
        Schema::table('buildings', function (Blueprint $table) {
            $table->string('residential_complex_id');
        });
        Schema::table('apartments', function (Blueprint $table) {
            $table->string('residential_complex_id');
        });
    }
};
