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
        Schema::create('flats', function (Blueprint $table) {
            $table->id();
            $table->string('block'); // e.g. Block A, Block B
            $table->integer('floor'); // e.g. 1, 2, 3, 4
            $table->string('flat_number')->unique(); // e.g. A-101, B-202
            $table->string('type')->default('2BHK'); // 1BHK, 2BHK, 3BHK, Penthouse
            $table->integer('square_feet')->default(1200);
            $table->enum('occupancy_status', ['vacant', 'owner_occupied', 'tenant_occupied'])->default('vacant');
            $table->string('owner_name')->nullable();
            $table->string('owner_phone')->nullable();
            $table->string('owner_email')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('flats');
    }
};
