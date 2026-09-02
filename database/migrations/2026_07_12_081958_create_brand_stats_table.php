<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use PhpParser\Lexer\TokenEmulator\VoidCastEmulator;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('brand_stats', function (Blueprint $table) {
            $table->id();
            $table->string('value');      // e.g. "12 yrs", "42", "800+", "ISO 9001"
            $table->string('label');      // e.g. "MANUFACTURING", "COUNTRIES SHIPPED"
            $table->string('icon');       // briefcase, globe, users, award
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): Void
    {
        Schema::dropIfExists('brand_stats');
    }
};
