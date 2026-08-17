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
        Schema::create('amenities', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Clubhouse, Swimming Pool, Tennis Court, Banquet Hall, Gym
            $table->string('icon')->default('ri-building-line');
            $table->text('description')->nullable();
            $table->integer('capacity')->default(20);
            $table->time('open_time')->default('06:00:00');
            $table->time('close_time')->default('22:00:00');
            $table->integer('slot_duration_minutes')->default(60);
            $table->decimal('fee_per_hour', 8, 2)->default(0.00);
            $table->text('rules')->nullable();
            $table->string('image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('amenity_bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_number')->unique(); // e.g. BKG-202608-019
            $table->foreignId('amenity_id')->constrained()->cascadeOnDelete();
            $table->foreignId('resident_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('flat_id')->constrained()->cascadeOnDelete();
            $table->date('booking_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->integer('guest_count')->default(1);
            $table->decimal('total_amount', 8, 2)->default(0.00);
            $table->enum('status', ['confirmed', 'cancelled', 'completed'])->default('confirmed');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('amenity_bookings');
        Schema::dropIfExists('amenities');
    }
};
