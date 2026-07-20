<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('global_projects', function (Blueprint $table) {
            $table->id();
            $table->string('country');          // e.g. "United Kingdom"
            $table->string('country_code');     // e.g. "GB"
            $table->string('client_name');      // e.g. "Riverside FC Academy"
            $table->string('project_type');     // e.g. "Academy training kit"
            $table->string('balls_count');      // e.g. "5,000 BALLS / YEAR"
            $table->string('image');            // b04.jpg to b12.jpg
            $table->string('flag_emoji');       // 🇬🇧
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('global_projects');
    }
};
