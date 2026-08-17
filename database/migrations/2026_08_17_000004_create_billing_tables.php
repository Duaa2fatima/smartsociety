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
        Schema::create('maintenance_invoices', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number')->unique(); // e.g. INV-202608-A101
            $table->foreignId('flat_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('billing_month'); // e.g. 2026-08
            $table->decimal('base_maintenance', 10, 2)->default(2500.00);
            $table->decimal('water_charges', 10, 2)->default(400.00);
            $table->decimal('security_charges', 10, 2)->default(600.00);
            $table->decimal('sinking_fund', 10, 2)->default(300.00);
            $table->decimal('repair_charges', 10, 2)->default(0.00);
            $table->decimal('penalty_amount', 10, 2)->default(0.00);
            $table->decimal('total_amount', 10, 2);
            $table->date('due_date');
            $table->enum('status', ['unpaid', 'paid', 'overdue'])->default('unpaid');
            $table->dateTime('paid_at')->nullable();
            $table->string('payment_method')->nullable(); // card, upi, netbanking, cash
            $table->string('transaction_reference')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('payment_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('maintenance_invoice_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('transaction_id')->unique();
            $table->decimal('amount', 10, 2);
            $table->string('payment_method');
            $table->string('status')->default('success'); // pending, success, failed
            $table->json('gateway_response')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_transactions');
        Schema::dropIfExists('maintenance_invoices');
    }
};
