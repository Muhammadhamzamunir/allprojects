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
        Schema::create('payment_payment_methods', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('payment_id')->references('id')->on('payments')->cascadeOnDelete();
            $table->foreignId('payment_method_id')->references('id')->on('payment_methods')->cascadeOnDelete();
            $table->json('metadata')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_payment_methods');
    }
};
