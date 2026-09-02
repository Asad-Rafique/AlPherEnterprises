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
            $table->string('solution_number');    
            $table->string('title');              
            $table->text('description');          
            $table->string('image');              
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
