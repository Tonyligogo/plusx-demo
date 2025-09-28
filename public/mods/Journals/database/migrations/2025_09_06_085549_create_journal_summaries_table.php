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
        Schema::create('journal_summaries', function (Blueprint $table) {
        $table->uuid('id')->primary();
        $table->uuid('tenant_id');

        $table->date('period_start');
        $table->date('period_end');
        $table->string('summary_type'); // daily, monthly, quarterly, yearly

        $table->decimal('total_debits', 20, 4)->default(0);
        $table->decimal('total_credits', 20, 4)->default(0);
        $table->decimal('net_balance', 20, 4)->default(0);

        $table->json('breakdown')->nullable(); // per account, per user, per plugin, AI summaries

        $table->timestamps();

        $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('journal_summaries');
    }
};
