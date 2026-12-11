<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('offer_banners', function (Blueprint $table) {
            $table->string('category', 50)->nullable()->after('title');
            // Values: 'summer', 'festive', 'honeymoon', 'earlybird', 'exclusive', 'services'
            $table->string('section', 50)->default('home_exclusive')->after('category');
            // Values: 'home_exclusive', 'home_special', 'services_page'
        });
    }

    public function down(): void
    {
        Schema::table('offer_banners', function (Blueprint $table) {
            $table->dropColumn(['category', 'section']);
        });
    }
};
