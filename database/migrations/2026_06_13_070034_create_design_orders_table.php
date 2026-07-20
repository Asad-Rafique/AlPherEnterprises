<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('design_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('custom_design_id')->constrained()->onDelete('cascade');

            // Customer info
            $table->string('customer_name');
            $table->string('customer_email');
            $table->string('customer_company')->nullable();
            $table->string('customer_country')->nullable();
            $table->string('customer_phone')->nullable();

            // Order details
            $table->integer('quantity')->default(1);
            $table->string('size')->default('5');
            $table->decimal('unit_price',  8, 2);
            $table->decimal('total_price', 8, 2);

            // Status
            $table->enum('status', ['pending','confirmed','in_production','shipped','delivered'])->default('pending');
            $table->string('order_reference', 14)->unique();

            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('design_orders');
    }
};
