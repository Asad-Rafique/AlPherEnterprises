<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('industry_quote_requests', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('company')->nullable();
            $table->string('country')->nullable();
            $table->string('industry_type');   // football_clubs, academies, sports_brands, retailers, events
            $table->integer('quantity')->nullable();
            $table->text('message')->nullable();
            $table->enum('status', ['new','reviewing','quoted','closed'])->default('new');
            $table->string('reference_code', 14)->unique()->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('industry_quote_requests');
    }
};
