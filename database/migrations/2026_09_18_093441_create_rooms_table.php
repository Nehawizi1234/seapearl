<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();

            // Basic info
            $table->string('slug')->unique();           // family-room
            $table->string('name');                     // Deluxe Family Room
            $table->text('description')->nullable();    // short description

            // Hero / details
            $table->text('about_1')->nullable();        // about paragraph 1
            $table->text('about_2')->nullable();        // about paragraph 2

            // Pricing (base / display)
            $table->string('price', 50)->nullable();         // ₹2,500
            $table->string('old_price', 50)->nullable();     // ₹3,125
            $table->string('offer', 50)->nullable();         // 20% OFF

            // Rating
            $table->string('rating', 10)->default('4.8');
            $table->string('reviews', 50)->nullable();       // 25 Reviews

            // Room facts
            $table->string('size', 50)->nullable();          // 320 sq.ft / 35 sqm
            $table->string('bed', 100)->nullable();          // 1 King Bed
            $table->string('guests', 50)->nullable();        // 3 Guests (display)
            $table->string('view', 50)->nullable();          // Garden View

            // Occupancy rules (IMPORTANT — booking logic)
            $table->integer('total_rooms')->default(1);          // kitne rooms available hain hotel me
            $table->integer('base_adults')->default(2);          // 2 adults included
            $table->integer('max_guests')->default(4);           // max total guests
            $table->integer('free_children')->default(0);        // free children
            $table->integer('child_free_max_age')->default(5);   // below 5 free
            $table->integer('max_extra_adults')->default(0);     // extra adults allowed
            $table->integer('extra_adult_price')->default(500);  // ₹ per extra adult/night

            // Images (JSON array)
            $table->json('images')->nullable();          // [path1, path2, ...]
            $table->string('hero_image')->nullable();    // hero section background

            // Featured
            $table->boolean('is_featured')->default(false);

            // Settings
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);

            // SEO
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
