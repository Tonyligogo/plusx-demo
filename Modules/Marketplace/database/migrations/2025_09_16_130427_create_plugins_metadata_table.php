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
        Schema::create('plugins_metadata', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('version')->default('1.0.0');
            $table->string('author_name');
            $table->string('author_email');
            $table->text('description')->nullable();
            $table->string('icon')->nullable(); // path to icon/logo
            $table->string('source_url'); // Git repo or ZIP upload
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->boolean('installable')->default(false); // admins decide

            $table->enum('pricing_type', ['free', 'one_time', 'subscription'])->default('free');
            $table->decimal('price', 10, 2)->nullable();
            $table->string('currency')->default('KSH');
            $table->string('billing_interval')->nullable(); // monthly, yearly

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plugins_metadata');
    }
};
