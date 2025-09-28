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
        Schema::create('journal_api_tokens', function (Blueprint $table) {
           $table->uuid('id')->primary();
           $table->uuid('tenant_id')->index();
           $table->uuid('user_id')->nullable(); // <-- link to the user inside tenant
           $table->string('name');             // developer/app name
           $table->string('token')->unique();  // secure random token
           $table->json('permissions')->nullable(); // e.g. ["journals.read", "journals.write"]
           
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
        Schema::dropIfExists('journal_api_tokens');
    }
};
