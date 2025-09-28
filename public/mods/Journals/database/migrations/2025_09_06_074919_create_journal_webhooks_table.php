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
        Schema::create('journal_webhooks', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->uuid('tenant_id');
    $table->uuid('user_id');

    $table->string('url');
    $table->string('event'); // event type to listen for (e.g. "entry.created")
    $table->string('secret')->nullable(); // for signing requests
    $table->boolean('active')->default(true);

    $table->timestamp('last_triggered_at')->nullable();
    $table->integer('failure_count')->default(0);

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
        Schema::dropIfExists('journal_webhooks');
    }
};
