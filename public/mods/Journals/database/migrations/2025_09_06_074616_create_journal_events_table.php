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
        Schema::create('journal_events', function (Blueprint $table) {
        $table->uuid('id')->primary();
        $table->uuid('tenant_id');
        $table->uuid('journal_entry_id')->nullable();

        $table->string('event_type'); // e.g. "account.created", "invoice.posted", "payment.reconciled"
        $table->json('payload')->nullable(); // flexible event data
        $table->string('status')->default('pending'); // pending, processed, failed
        $table->timestamp('processed_at')->nullable();

        $table->timestamps();

        $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
        $table->foreign('journal_entry_id')->references('id')->on('journal_entries')->nullOnDelete();
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('journal_events');
    }
};
