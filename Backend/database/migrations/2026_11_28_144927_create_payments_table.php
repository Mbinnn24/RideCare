<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('booking_id')
                ->constrained('bookings')
                ->restrictOnDelete();

            $table->foreignId('verified_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->enum('payment_method', [
                'cash',
                'bank_transfer',
                'qris'
            ]);

            $table->decimal('amount', 12, 2);

            $table->string('proof_path')->nullable();

            $table->enum('status', [
                'pending_verification',
                'paid',
                'rejected',
                'refunded'
            ])->default('pending_verification');

            $table->dateTime('verified_at')->nullable();
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};