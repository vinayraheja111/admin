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

            $table->unsignedBigInteger('order_id');
            $table->unsignedBigInteger('branch_id');

            // cash, online
            $table->string('payment_method');

            // pending, paid, failed, refunded
            $table->string('payment_status')->default('pending');

            $table->decimal('amount', 10, 2);

            // Payment gateway details
            $table->string('transaction_id')->nullable();
            $table->string('payment_gateway')->nullable();

            // Refund details
            $table->decimal('refund_amount', 10, 2)->default(0);
            $table->string('refund_reference')->nullable();
            $table->timestamp('refunded_at')->nullable();

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index('order_id');
            $table->index(['branch_id', 'payment_status']);
            $table->index('transaction_id');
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
