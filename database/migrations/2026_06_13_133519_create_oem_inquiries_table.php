<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('oem_inquiries', function (Blueprint $table) {
            $table->id();

            // Contact info
            $table->string('name');
            $table->string('email');
            $table->string('company')->nullable();
            $table->string('country')->nullable();
            $table->string('phone')->nullable();
            $table->string('website')->nullable();

            // Partnership details
            $table->enum('partnership_type', [
                'white_label',
                'private_label',
                'oem_manufacturing',
                'custom_branding',
                'full_package',
            ])->default('private_label');

            $table->enum('product_type', [
    'leather_jackets',
    'bomber_jackets',
    'biker_jackets',
    'racer_jackets',
    'all',
])->default('leather_jackets');

            $table->integer('annual_volume')->nullable();   // estimated units/year
            $table->integer('first_order_qty')->nullable(); // first order quantity
            $table->boolean('needs_nda')->default(false);
            $table->boolean('needs_design_help')->default(false);

            $table->text('message')->nullable();

            // Status tracking
            $table->enum('status', [
                'new', 'contacted', 'sample_sent', 'negotiating', 'converted', 'lost',
            ])->default('new');

            $table->string('reference_code', 14)->unique()->nullable();
            $table->timestamp('followed_up_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('oem_inquiries');
    }
};
