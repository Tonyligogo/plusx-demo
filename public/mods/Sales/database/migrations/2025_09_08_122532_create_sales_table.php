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
        Schema::create('sales', function (Blueprint $table) {
            $table->uuid('id')->primary();

            // The user who owns the sale (tenant/user)
            $table->foreignUuid('user_id')
                  ->constrained('users')
                  ->onDelete('cascade');

            // If the customer exists in the system
            $table->foreignUuid('customer_id')
                  ->nullable()
                  ->constrained('customers')
                  ->onDelete('set null');

            // In case the customer is entered manually
            $table->string('customer_name')->nullable();
            $table->string('customer_email')->nullable();
            $table->string('customer_phone')->nullable();
            $table->string('customer_address')->nullable();

            // Financial details
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->decimal('discount', 15, 2)->default(0);
            $table->decimal('tax', 15, 2)->default(0);
            $table->decimal('total', 15, 2)->default(0);

            // Payment status: pending, paid, partial, canceled
            $table->enum('payment_status', ['pending', 'partial', 'paid', 'canceled'])
                  ->default('pending');

            // Optional notes
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
