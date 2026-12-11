<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();

            $table->string('code', 50)->unique();        
            $table->string('title')->nullable();          
            $table->text('description')->nullable();

            // Discount type
            $table->enum('type', ['fixed', 'percent'])->default('fixed');
            $table->decimal('value', 10, 2)->default(0); 

            // Min / Max constraints
            $table->decimal('min_booking_amount', 10, 2)->default(0);   
            $table->decimal('max_discount_amount', 10, 2)->nullable(); 

            // Validity
            $table->date('valid_from')->nullable();
            $table->date('valid_to')->nullable();

            // Usage limit
            $table->integer('usage_limit')->nullable();       
            $table->integer('used_count')->default(0);       

            // Settings
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coupons');
    }
};
