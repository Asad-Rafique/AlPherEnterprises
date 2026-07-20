<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('manufacturing_stats', function (Blueprint $table) {
            $table->id();
            $table->string('value');       // e.g. "60,000", "400+", "12,000", "18 days"
            $table->string('label');       // e.g. "Sq Ft Facility"
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('manufacturing_stats');
    }
};
