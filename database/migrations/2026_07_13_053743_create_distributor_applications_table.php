<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('distributor_applications', function (Blueprint $table) {
            $table->id();
            $table->string('company_name');
            $table->string('contact_name');
            $table->string('email');
            $table->string('phone');
            $table->string('country_territory');          // Country / territory requested
            $table->unsignedSmallInteger('years_in_sports_retail')->nullable();
            $table->text('business_details')->nullable(); // "Tell us about your business"
            $table->enum('status', ['pending', 'in_review', 'approved', 'rejected'])
                  ->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('distributor_applications');
    }
};
