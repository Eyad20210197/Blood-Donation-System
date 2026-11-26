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
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('donor_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('center_id')->constrained('blood_bank_centers')->restrictOnDelete();
            $table->foreignId('donation_type_id')->constrained('donation_types')->restrictOnDelete();
            $table->string('reservation_number', 30)->unique();
            $table->date('scheduled_date');
            $table->enum('status', ['pending', 'completed', 'cancelled'])->default('pending');
            $table->dateTime('completed_at')->nullable();
            $table->timestamps();

            // Composite indexes supporting eligibility checks and BBC daily schedule queries
            $table->index(
                ['donor_id', 'donation_type_id', 'status', 'completed_at'],
                'idx_reservations_eligibility'
            );
            $table->index(
                ['center_id', 'scheduled_date', 'status'],
                'idx_reservations_center_schedule'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
