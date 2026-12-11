<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activities', function (Blueprint $table) {
            $table->id();

            // Category overlay (e.g. "SCUBA DIVING", "ELEPHANT BEACH ACTIVITIES")
            $table->string('category_label')->nullable();

            // Basic info
            $table->string('title');                        // Boat Dive, Shore Dive
            $table->text('description')->nullable();
            $table->string('image');                        // banner image
            $table->string('icon')->nullable();             // fas fa-ship

            // Price
            $table->string('price_label', 50)->default('Price');
            $table->string('price', 50)->nullable();        // 5500/Person
            $table->boolean('show_price')->default(true);

            // CTA
            $table->string('button_text')->default('Book Now');
            $table->string('whatsapp_message')->nullable(); // book Boat Dive

            // Settings
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};
