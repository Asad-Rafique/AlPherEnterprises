<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('partner_applications', function (Blueprint $table) {
            $table->id();

            // Contact info
            $table->string('full_name');
            $table->string('company')->nullable();
            $table->string('country')->nullable();

            // Partnership details
            $table->enum('partnership_type', [
                'fashion_retailer',
                'importer',
                'distributor',
                'online_reseller',
            ])->default('distributor');

            $table->integer('estimated_annual_volume')->nullable(); // units/year
            $table->text('message')->nullable();

            // Status tracking
            $table->enum('status', [
                'pending', 'reviewing', 'approved', 'rejected', 'onboarded',
            ])->default('pending');

            $table->string('reference_code', 14)->unique()->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('partner_applications');
    }
};
