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
        Schema::create('journal_entries', function (Blueprint $table) {
        $table->uuid('id')->primary();
        $table->uuid('journal_id');
        $table->uuid('tenant_id');
        $table->uuid('user_id')->nullable(); // <-- link to the user inside tenant
        $table->uuid('account_id')->nullable(); // reference to Accounts module
        $table->decimal('debit', 20, 2)->default(0);
        $table->decimal('credit', 20, 2)->default(0);
        $table->string('currency', 10)->default('USD');
        $table->decimal('exchange_rate', 20, 6)->default(1);
        $table->timestamps();

        $table->foreign('journal_id')->references('id')->on('journals')->cascadeOnDelete();
        $table->foreign('account_id')->references('id')->on('accounts')->restrictOnDelete();
        $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
        $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('journal_entries');
    }
};
