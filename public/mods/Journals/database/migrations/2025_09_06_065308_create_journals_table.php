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
        Schema::create('journals', function (Blueprint $table) {
        $table->uuid('id')->primary();
        $table->uuid('tenant_id'); // Multitenant support
        $table->uuid('user_id')->nullable(); // <-- link to the user inside tenant
        $table->string('journal_number')->unique(); // auto increment like JRN-0001
        $table->date('journal_date');
        $table->enum('entry_type', ['manual', 'automatic'])->default('manual');
        $table->string('module')->nullable(); // e.g., "Sales", "Purchases", "Payroll"
        $table->string('source_type')->nullable(); // polymorphic source
        $table->uuid('source_id')->nullable();
        $table->text('description')->nullable();
        $table->boolean('is_posted')->default(false); // locked after posting
        $table->timestamps();

        $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
        $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('journals');
    }
};
