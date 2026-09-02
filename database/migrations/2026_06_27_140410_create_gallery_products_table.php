<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('gallery_products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('category');
            $table->string('series')->nullable();
            $table->string('badge')->nullable();
            $table->string('badge_color')->default('gold');
            $table->decimal('price', 8, 2);
            $table->decimal('original_price', 8, 2)->nullable();
            $table->string('image');
            $table->decimal('rating', 3, 1)->default(4.2);
            $table->integer('review_count')->default(24);
            $table->boolean('is_customizable')->default(true);
            $table->boolean('in_stock')->default(true);
            $table->integer('stock_count')->default(30);
            $table->text('description')->nullable();
            $table->string('material')->default('Genuine Leather');
            $table->string('size')->default('M');
            $table->boolean('is_featured')->default(false);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('gallery_products'); }
};
