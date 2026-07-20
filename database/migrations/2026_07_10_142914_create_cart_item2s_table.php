<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('gallery_cart_item2s', function (Blueprint $table) {
            $table->id();
            $table->string('session_id')->index();
            $table->foreignId('gallery_product_id')->constrained()->onDelete('cascade');
            $table->integer('quantity')->default(1);
            $table->string('size')->default('5');
            $table->decimal('unit_price', 8, 2);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('gallery_cart_item2s'); }
};
