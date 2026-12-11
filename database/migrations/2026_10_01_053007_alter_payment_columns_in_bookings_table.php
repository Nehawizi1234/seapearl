<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Change payment_method ENUM to include 'online'
        DB::statement("ALTER TABLE `bookings` MODIFY `payment_method` VARCHAR(30) NULL DEFAULT 'hotel'");
        DB::statement("ALTER TABLE `bookings` MODIFY `payment_type` VARCHAR(30) NULL DEFAULT 'full'");
    }

    public function down(): void
    {
        // Revert (adjust to old values if you know them)
        DB::statement("ALTER TABLE `bookings` MODIFY `payment_method` VARCHAR(30) NULL");
        DB::statement("ALTER TABLE `bookings` MODIFY `payment_type` VARCHAR(30) NULL");
    }
};