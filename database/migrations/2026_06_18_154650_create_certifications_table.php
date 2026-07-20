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
        Schema::create('certifications', function (Blueprint $table) {
            $table->id();

            // Certification Information
            $table->string('badge_code');
            $table->string('title');
            $table->text('description');
            $table->string('badge_color')->default('amber');

            // Status
            $table->boolean('is_active')->default(true);

            // Display Order
            $table->integer('sort_order')->default(0);

            // Timestamps
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('certifications');
    }
};