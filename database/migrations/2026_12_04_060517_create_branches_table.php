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
        Schema::create('branches', function (Blueprint $table) {
            $table->id();

            $table->string('branch_name');
            $table->string('branch_code')->unique();

            $table->string('phone', 20);
            $table->text('address');

            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            $table->decimal('delivery_radius_km', 6, 2)->default(5);

            // Normal column, no foreign key
            $table->unsignedBigInteger('owner_id')->nullable();

            $table->boolean('is_active')->default(true);
            $table->boolean('accepting_orders')->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('branches');
    }
};
