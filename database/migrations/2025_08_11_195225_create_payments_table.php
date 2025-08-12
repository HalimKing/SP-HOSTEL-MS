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
            
            // User reference
            $table->foreignId('tenant_id')->constrained();
            // Room reference
            $table->foreignId('room_id')->constrained();
            // Payment details (now in GHS)
            $table->string('reference')->unique(); // Paystack reference
            $table->string('transaction_id')->nullable(); 
            $table->decimal('amount', 10, 2); // Amount in Cedis
            $table->decimal('fees', 10, 2)->nullable(); // Fees in Cedis
            $table->string('currency')->default('GHS'); // Changed to GHS
            
            // Payment metadata
            $table->string('payment_method')->nullable();
            $table->string('channel')->nullable();
            $table->string('ip_address')->nullable();
            $table->string('purpose');
            $table->text('description')->nullable();
            
            // Status
            $table->string('status'); // pending, success, failed
            $table->string('gateway_response')->nullable();
            $table->boolean('verified')->default(false);
            
            // Card/Bank details
            $table->string('authorization_code')->nullable();
            $table->string('card_type')->nullable();
            $table->string('last4')->nullable();
            $table->string('bank')->nullable();
            $table->string('account_name')->nullable();
            
            // Timestamps
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
            
            // Indexes
            $table->index('reference');
            $table->index('tenant_id');
            $table->index('status');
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
