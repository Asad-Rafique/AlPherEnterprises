<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('custom_designs', function (Blueprint $table) {
            $table->id();
            $table->string('session_id')->index();

            // Product base
            $table->enum('product_type', ['leather_jacket', 'bomber', 'biker', 'racer'])->default('leather_jacket');

            // Colors
            $table->string('primary_color',   7)->default('#E87722'); // hex
            $table->string('secondary_color', 7)->default('#1B2035');
            $table->string('accent_color',    7)->default('#C9972A');

            // Pattern
            $table->enum('pattern', ['plain', 'quilted', 'striped', 'textured'])->default('plain');

            // Logo / Name
            $table->string('logo_monogram', 5)->nullable();   // e.g. "KC"
            $table->string('player_name',  60)->nullable();   // e.g. "YOUR NAME"
            $table->string('logo_file_path')->nullable();      // uploaded PNG/SVG

            // Size & pricing
            $table->enum('size', ['3','4','5'])->default('5');
            $table->decimal('base_price',  8, 2)->default(69.00);
            $table->decimal('total_price', 8, 2)->default(79.00);

            // Order status
            $table->enum('status', ['draft','ordered','in_production','shipped'])->default('draft');

            // Reference number shown to customer
            $table->string('reference_code', 12)->nullable()->unique();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('custom_designs');
    }
};
