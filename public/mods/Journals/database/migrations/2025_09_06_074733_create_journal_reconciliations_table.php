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
        Schema::create('journal_reconciliations', function (Blueprint $table) {
        $table->uuid('id')->primary();
        $table->uuid('tenant_id');

        $table->uuid('journal_entry_id')->nullable();
        $table->string('source_type'); // e.g. bank, invoice, ERP
        $table->uuid('source_id')->nullable(); // reference to source object
        $table->decimal('amount', 20, 4);
        $table->string('status')->default('unreconciled'); // unreconciled, matched, reconciled, failed

        $table->json('metadata')->nullable(); // AI matching logs, bank statement details
        $table->timestamp('reconciled_at')->nullable();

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
        Schema::dropIfExists('journal_reconciliations');
    }
};
