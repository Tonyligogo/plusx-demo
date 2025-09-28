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
        Schema::create('journal_attachments', function (Blueprint $table) {
        $table->uuid('id')->primary();
        $table->uuid('tenant_id');
        $table->uuid('user_id')->nullable(); // <-- link to the user inside tenant
        $table->uuid('journal_id');
        $table->string('file_path');
        $table->string('mime_type');
        $table->string('uploaded_by')->nullable();
        $table->timestamps();

        $table->foreign('journal_id')->references('id')->on('journals')->cascadeOnDelete();
        $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
        $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('journal_attachments');
    }
};
