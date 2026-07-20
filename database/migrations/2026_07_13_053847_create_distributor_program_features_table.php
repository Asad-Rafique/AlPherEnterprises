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
        Schema::create('distributor_program_features', function (Blueprint $table) {
            $table->id();
            $table->string('icon', 10)->default('📦'); // emoji / short glyph shown in the gold badge
            $table->string('title');                    // e.g. "Registration"
            $table->text('description');                 // e.g. "Verified business profile and contract."
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('distributor_program_features');
    }
};
