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
        Schema::create('leads', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('status')->default('new');
            $table->string('full_name');
            $table->string('email');
            $table->string('business_name');
            $table->string('business_website')->nullable();
            $table->json('items')->nullable();
            $table->string('previous_system')->nullable();
            $table->text('additional')->nullable();
            $table->text('invitation_token')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
