<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('innovation_collab_requests', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('company')->nullable();
            $table->string('country')->nullable();
            $table->string('project_type')->nullable(); // custom_ball, oem, research
            $table->text('message')->nullable();
            $table->enum('status', ['new','reviewing','accepted','declined'])->default('new');
            $table->string('reference_code', 14)->unique()->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('innovation_collab_requests');
    }
};
