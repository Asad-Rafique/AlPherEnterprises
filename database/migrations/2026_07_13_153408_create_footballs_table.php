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
        Schema::create('footballs', function (Blueprint $table) {
            $table->id();
            $table->string('name');                    // e.g. "Match Pro — Aurum"
            $table->string('category');                // MATCH, TRAINING, CLUB, YOUTH
            $table->string('image_path')->nullable();  // thumbnail shown in the table header
            $table->string('material');                // e.g. "Premium PU 1.6mm"
            $table->string('weight_range');             // e.g. "420–445g"
            $table->string('panel_count');               // e.g. "32 thermal-bonded"
            $table->string('stitching');                // e.g. "Thermo-fused"
            $table->string('surface');                  // e.g. "Micro-textured"
            $table->string('bladder');                  // e.g. "Butyl"
            $table->unsignedTinyInteger('durability_rating'); // 1-5, rendered as stars
            $table->boolean('fifa_quality_pro')->default(false);
            $table->boolean('is_default_compare')->default(false); // shown by default on /compare
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('footballs');
    }
};
