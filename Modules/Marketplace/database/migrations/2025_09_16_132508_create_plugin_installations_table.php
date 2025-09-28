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
        Schema::create('plugin_installations', function (Blueprint $table) {
            $table->uuid('id')->primary();
        
            // reference to plugin metadata
            $table->foreignUuid('plugin_id')
                ->constrained('plugins_metadata')
                ->onDelete('cascade');
        
            // user/admin who installed the plugin (UUID)
            $table->foreignUuid('installed_by')
                ->constrained('users')
                ->onDelete('cascade');
        
            // version installed
            $table->string('version')->nullable();
            $table->string('plugin_name')->after('plugin_id');
            $table->string('payment_status')->default('pending'); // pending, paid, failed
            $table->string('transaction_id')->nullable();
            $table->string('subscription_id')->nullable(); // payment provider subscription ID, e.g stripe
            $table->timestamp('next_billing_date')->nullable();

            // installation status
            $table->enum('status', ['installed', 'enabled', 'disabled', 'uninstalled'])
                ->default('installed');
        
            $table->timestamps();
        
            $table->index(['plugin_id', 'status']);
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plugin_installations');
    }
};
