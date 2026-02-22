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
        Schema::create('customer_quote_items', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('customer_quote_id')->references('id')->on('customer_quotes')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignUuid('fault_item_id')->references('id')->on('fault_items')->cascadeOnDelete()->cascadeOnUpdate();
            $table->json('quote_data')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_quote_items');
    }
};
