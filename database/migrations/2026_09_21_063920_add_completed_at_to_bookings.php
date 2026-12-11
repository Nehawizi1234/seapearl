<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Add 'completed' to enum
        DB::statement("ALTER TABLE bookings MODIFY COLUMN status 
            ENUM('pending', 'confirmed', 'checked_in', 'checked_out', 'cancelled', 'refunded', 'completed') 
            DEFAULT 'pending'");

        // Add completed_at column
        Schema::table('bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('bookings', 'completed_at')) {
                $table->timestamp('completed_at')->nullable()->after('refunded_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn('completed_at');
        });
    }
};