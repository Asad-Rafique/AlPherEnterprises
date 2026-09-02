```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gallery_orders', function (Blueprint $table) {
            $table->id();

            // Logged-in user
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('order_number')->unique();
            $table->string('session_id')->index();
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('address');
            $table->string('city');
            $table->string('state')->nullable();
            $table->string('zip')->nullable();
            $table->decimal('subtotal', 10, 2);
            $table->decimal('total', 10, 2);
            $table->string('status')->default('pending');
            $table->timestamps();
        });

        Schema::create('gallery_order_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('gallery_order_id')
                ->constrained('gallery_orders')
                ->onDelete('cascade');

            $table->foreignId('gallery_product_id')
                ->constrained()
                ->onDelete('cascade');

            $table->string('product_name');
            $table->integer('quantity');
            $table->decimal('unit_price', 8, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gallery_order_items');
        Schema::dropIfExists('gallery_orders');
    }
};

