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
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('resident')->after('email'); // admin, resident, security, staff
            $table->string('phone')->nullable()->after('role');
            $table->foreignId('flat_id')->nullable()->after('phone')->constrained('flats')->nullOnDelete();
            $table->string('resident_type')->nullable()->after('flat_id'); // owner, tenant
            $table->string('avatar')->nullable()->after('resident_type');
            $table->string('emergency_contact')->nullable()->after('avatar');
            $table->boolean('is_active')->default(true)->after('emergency_contact');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['flat_id']);
            $table->dropColumn(['role', 'phone', 'flat_id', 'resident_type', 'avatar', 'emergency_contact', 'is_active']);
        });
    }
};
