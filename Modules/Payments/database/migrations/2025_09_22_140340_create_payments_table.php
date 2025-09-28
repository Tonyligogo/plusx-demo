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
            $table->uuid('id')->primary();
            // reference to plugin metadata
            $table->foreignUuid('plugin_id')
                ->constrained('plugins_metadata')
                ->onDelete('cascade');
        
            // user/admin who installed the plugin (UUID)
            $table->foreignUuid('user_id')
                  ->constrained('users')
                  ->onDelete('cascade');
        
            $table->enum('pricing_type', ['one_time', 'subscription']);
            $table->decimal('amount', 10, 2);
            $table->string('currency', 10)->default('KSH');
        
            $table->string('payment_provider')->nullable(); // e.g. stripe, paypal, mpesa
            $table->string('transaction_id')->nullable();
            $table->string('subscription_id')->nullable();
            $table->timestamp('next_billing_date')->nullable();
        
            $table->enum('status', ['pending', 'paid', 'failed'])->default('pending');
            $table->timestamps();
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
