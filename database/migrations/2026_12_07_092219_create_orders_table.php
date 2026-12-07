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
        Schema::create('orders', function (Blueprint $table) {
        $table->id();

        $table->string('order_number')->unique();

        $table->unsignedBigInteger('branch_id');
        $table->unsignedBigInteger('customer_id');
        $table->unsignedBigInteger('delivery_partner_id')->nullable();

        // delivery or pickup
        $table->string('order_type')->default('delivery');

        // pending, accepted, rejected, preparing,
        // ready_for_pickup, picked_up, delivered, cancelled
        $table->string('status')->default('pending');

        // cash or online
        $table->string('payment_method');

        // pending, paid, failed, refunded
        $table->string('payment_status')->default('pending');

        $table->decimal('subtotal', 10, 2)->default(0);
        $table->decimal('delivery_fee', 10, 2)->default(0);
        $table->decimal('discount', 10, 2)->default(0);
        $table->decimal('tax', 10, 2)->default(0);
        $table->decimal('total_amount', 10, 2)->default(0);

        $table->text('delivery_address')->nullable();
        $table->decimal('delivery_latitude', 10, 7)->nullable();
        $table->decimal('delivery_longitude', 10, 7)->nullable();

        $table->text('customer_note')->nullable();
        $table->text('rejection_reason')->nullable();

        $table->timestamp('accepted_at')->nullable();
        $table->timestamp('rejected_at')->nullable();
        $table->timestamp('delivered_at')->nullable();

        $table->timestamps();

        $table->index(['branch_id', 'status']);
        $table->index(['customer_id', 'created_at']);
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
