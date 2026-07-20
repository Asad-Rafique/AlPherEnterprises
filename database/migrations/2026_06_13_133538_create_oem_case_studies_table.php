<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('oem_case_studies', function (Blueprint $table) {
            $table->id();
            $table->string('client_name');
            $table->string('client_country');
            $table->string('industry');              // Retailer, Sports Brand, Club, etc.
            $table->string('partnership_type');      // White Label, Private Label, etc.
            $table->integer('units_delivered');
            $table->string('ball_type');             // Match, Training, etc.
            $table->text('challenge')->nullable();
            $table->text('solution')->nullable();
            $table->text('result')->nullable();
            $table->string('image_url')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('oem_case_studies');
    }
};
