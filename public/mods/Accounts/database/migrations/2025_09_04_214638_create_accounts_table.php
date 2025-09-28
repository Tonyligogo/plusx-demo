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
        Schema::create('accounts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('account_code', 20)->unique();
            $table->string('account_name');
            $table->string('account_type', 50);
            $table->string('account_subtype', 50)->nullable();
            $table->uuid('parent_account_id')->nullable();

            $table->boolean('is_active')->default(true);
            $table->boolean('is_system')->default(false); 
            $table->text('description')->nullable();
            $table->decimal('opening_balance', 15, 2)->default(0);
            $table->string('normal_balance', 10)->default('debit');
            $table->uuid('tenant_id');
            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->timestamps();

            // Indexes
            $table->index(['account_type', 'is_active']);
            $table->index('account_name');
              
        });

        // Add the foreign key constraint in a separate schema modification
        Schema::table('accounts', function (Blueprint $table) {
            $table->foreign('parent_account_id')
                ->references('id')
                ->on('accounts')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts');
    }
};
