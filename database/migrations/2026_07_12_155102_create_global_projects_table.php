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
            $table->string('country');          
            $table->string('country_code');     
            $table->string('client_name');      
            $table->string('project_type');     
            $table->string('quantity');      
            $table->string('image');            
            $table->string('flag_emoji');       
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
