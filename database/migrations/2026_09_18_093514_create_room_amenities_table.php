<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('room_amenities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained()->cascadeOnDelete();

            $table->string('icon');       // fas fa-wifi
            $table->string('name');       // Free Wi-Fi

            // 'amenity' or 'service'
            $table->string('type', 20)->default('amenity');

            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->index(['room_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('room_amenities');
    }
};
