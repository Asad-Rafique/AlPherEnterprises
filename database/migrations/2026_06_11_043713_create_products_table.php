<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('slug')->unique();

            $table->string('category');
            $table->string('series')->nullable();

            $table->string('badge')->nullable();
            $table->string('badge_color')->default('yellow');

            $table->decimal('price', 8, 2);
            $table->decimal('original_price', 8, 2)->nullable();

            // support both styles (image OR image_url)
            $table->string('image')->nullable();
            $table->string('image_url')->nullable();

            $table->string('size')->default('5');
            $table->string('material')->default('PU Leather');

            $table->text('description')->nullable();

            $table->decimal('rating', 3, 1)->default(4.2);
            $table->integer('review_count')->default(0);

            $table->boolean('is_featured')->default(false);
            $table->boolean('is_customizable')->default(true);
            $table->boolean('in_stock')->default(true);

            $table->integer('stock_count')->default(30);
            $table->integer('sort_order')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};