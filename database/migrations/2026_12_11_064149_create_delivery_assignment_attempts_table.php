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
        Schema::create('delivery_assignment_attempts', function (Blueprint $table) {
              $table->id();

            $table->unsignedBigInteger('order_id');
            $table->unsignedBigInteger('delivery_partner_id');

            $table->string('status')->default('offered');
            // offered, accepted, rejected, expired

            $table->timestamp('offered_at')->nullable();
            $table->timestamp('responded_at')->nullable();

            $table->timestamps();

            $table->unique(
                ['order_id', 'delivery_partner_id'],
                'unique_order_partner_attempt'
            );

            $table->index('order_id');
            $table->index('delivery_partner_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('delivery_assignment_attempts');
    }
};
