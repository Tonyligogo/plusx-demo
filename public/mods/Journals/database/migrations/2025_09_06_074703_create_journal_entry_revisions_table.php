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
        Schema::create('journal_entry_revisions', function (Blueprint $table) {
        $table->uuid('id')->primary();
        $table->uuid('journal_entry_id');
        $table->uuid('tenant_id');

        $table->uuid('revised_by')->nullable(); // user who made revision
        $table->json('old_values')->nullable();
        $table->json('new_values')->nullable();
        $table->string('reason')->nullable();

        $table->timestamps();

        $table->foreign('journal_entry_id')->references('id')->on('journal_entries')->cascadeOnDelete();
        $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
        $table->foreign('revised_by')->references('id')->on('users')->nullOnDelete();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('journal_entry_revisions');
    }
};
