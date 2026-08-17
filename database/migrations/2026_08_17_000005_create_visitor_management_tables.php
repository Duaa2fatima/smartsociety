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
        Schema::create('visitor_passes', function (Blueprint $table) {
            $table->id();
            $table->string('pass_code')->unique(); // e.g. 6-digit PIN like 849201
            $table->foreignId('resident_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('flat_id')->constrained()->cascadeOnDelete();
            $table->string('visitor_name');
            $table->string('visitor_phone')->nullable();
            $table->enum('visitor_type', ['guest', 'delivery', 'cab', 'service_technician', 'other'])->default('guest');
            $table->string('company_name')->nullable(); // e.g. Amazon, Uber, Zomato
            $table->string('vehicle_number')->nullable();
            $table->dateTime('valid_from');
            $table->dateTime('valid_to');
            $table->enum('pass_type', ['single_entry', 'multi_entry'])->default('single_entry');
            $table->enum('status', ['approved', 'checked_in', 'checked_out', 'expired', 'cancelled'])->default('approved');
            $table->dateTime('checked_in_at')->nullable();
            $table->dateTime('checked_out_at')->nullable();
            $table->foreignId('checked_in_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('visitor_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pass_id')->nullable()->constrained('visitor_passes')->nullOnDelete();
            $table->string('visitor_name');
            $table->string('phone')->nullable();
            $table->string('visitor_type')->default('walkin'); // guest, delivery, cab, vendor, service, walkin
            $table->string('company')->nullable();
            $table->string('vehicle_number')->nullable();
            $table->foreignId('flat_id')->constrained()->cascadeOnDelete();
            $table->foreignId('security_guard_id')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('entry_time');
            $table->dateTime('exit_time')->nullable();
            $table->enum('status', ['inside', 'checked_out', 'overstay'])->default('inside');
            $table->string('photo_path')->nullable();
            $table->string('purpose')->nullable();
            $table->string('gate_name')->default('Main Gate A');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visitor_logs');
        Schema::dropIfExists('visitor_passes');
    }
};
