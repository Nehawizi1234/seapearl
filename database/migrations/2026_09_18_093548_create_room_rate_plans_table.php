<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('room_rate_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained()->cascadeOnDelete();

            // Plan info
            $table->string('name');                       // Room Only, With Breakfast
            $table->string('badge')->nullable();          // Most Booked (optional)
            $table->text('description')->nullable();
            $table->text('features')->nullable();         // JSON array of feature strings
            $table->string('image')->nullable();          // plan-specific image (optional)

            // Pricing
            $table->string('old_price', 50)->nullable();  // ₹3,125
            $table->string('price', 50);                  // ₹2,500
            $table->integer('price_raw')->default(0);     // 2500 (numeric, for calculations)
            $table->string('offer', 50)->nullable();      // 20% OFF
            $table->string('tax_note', 100)->default('+ Taxes & Fees / night');

            // Settings
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('room_rate_plans');
    }
};
