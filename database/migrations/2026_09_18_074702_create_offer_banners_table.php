<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('offer_banners', function (Blueprint $table) {
            $table->id();

            // Banner content
            $table->string('title')->nullable();            // Optional label (admin ke liye)
            $table->string('image');                        // Banner image path
            $table->string('link');                         // Click karne pe kahan jayega
            $table->string('link_target', 20)->default('_self'); // _self or _blank

            // Settings
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('offer_banners');
    }
};