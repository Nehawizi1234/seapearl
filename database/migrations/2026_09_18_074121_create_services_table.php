<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();

            // Category: 'cab' or 'ferry'
            $table->string('category', 50);

            // Basic info
            $table->string('title');                       // Hatchback, Nautika
            $table->text('description')->nullable();
            $table->string('image')->nullable();           // assets/images/services/swift.png
            $table->string('icon')->nullable();            // icon-taxi, icon-house

            // CTA
            $table->string('button_text')->default('Book Now');
            $table->string('button_modal', 100)->nullable(); // cabBookingModal | ferryBookingModal

            // Settings
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};