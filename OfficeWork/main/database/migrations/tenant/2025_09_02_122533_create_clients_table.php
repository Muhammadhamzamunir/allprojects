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
        Schema::create('clients', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type');
            $table->uuid('clientable_id');
            $table->string('clientable_type');
            $table->foreignId('client_business_id')->nullable()->references('id')->on('client_businesses')->cascadeOnDelete();
            $table->timestamps();

            $table->index(['clientable_id', 'clientable_type'], 'clientable_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
