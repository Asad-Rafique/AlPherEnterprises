<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('industry_solutions', function (Blueprint $table) {
            $table->id();
            $table->string('solution_number');    // 01, 02, 03, 04, 05
            $table->string('title');              // Football Clubs
            $table->text('description');          // short paragraph
            $table->string('image');              // b01.jpg, b02.jpg ...
            $table->string('features');           // JSON array of bullet points
            $table->boolean('image_right')->default(false); // alternate left/right
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('industry_solutions');
    }
};
