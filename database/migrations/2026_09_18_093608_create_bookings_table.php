<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();

            // Reference
            $table->string('booking_ref')->unique();      // SP-2024-00001

            // Room + Plan
            $table->foreignId('room_id')->constrained()->cascadeOnDelete();
            $table->foreignId('room_rate_plan_id')->nullable()->constrained()->nullOnDelete();

            // Guest details
            $table->string('guest_name');
            $table->string('guest_email');
            $table->string('guest_phone');
            $table->string('guest_address')->nullable();
            $table->string('guest_city')->nullable();
            $table->string('guest_state')->nullable();
            $table->string('guest_pincode', 10)->nullable();

            // Stay
            $table->date('checkin');
            $table->date('checkout');
            $table->integer('nights');
            $table->integer('adults');
            $table->integer('children')->default(0);
            $table->integer('rooms_count')->default(1);   // kitne rooms book kiye

            // Pricing
            $table->decimal('room_charges', 10, 2)->default(0);
            $table->decimal('extra_adult_charges', 10, 2)->default(0);
            $table->decimal('subtotal', 10, 2)->default(0);
            $table->decimal('coupon_discount', 10, 2)->default(0);
            $table->string('coupon_code', 50)->nullable();
            $table->decimal('taxes', 10, 2)->default(0);
            $table->decimal('total_amount', 10, 2)->default(0);

            // Payment
            $table->decimal('amount_paid', 10, 2)->default(0);   // kitna pay hua
            $table->decimal('amount_due', 10, 2)->default(0);
            $table->enum('payment_type', ['full', 'advance'])->default('full');
            $table->enum('payment_method', ['hotel', 'upi'])->default('upi');
            $table->string('utr_number', 100)->nullable();       // transaction ID

            // Status
            // pending = booking hui but advance pending
            // confirmed = payment mil gaya
            // checked_in = guest aa gaya
            // checked_out = guest chala gaya
            // cancelled = cancel
            $table->enum('status', [
                'pending',
                'confirmed',
                'checked_in',
                'checked_out',
                'cancelled',
                'refunded',
            ])->default('pending');

            // Refund
            $table->decimal('refund_amount', 10, 2)->default(0);
            $table->timestamp('refunded_at')->nullable();
            // Special request
            $table->text('special_request')->nullable();

            // Meta
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();

            // Indexes for fast availability check
            $table->index(['room_id', 'status', 'checkin', 'checkout'], 'bookings_availability_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
