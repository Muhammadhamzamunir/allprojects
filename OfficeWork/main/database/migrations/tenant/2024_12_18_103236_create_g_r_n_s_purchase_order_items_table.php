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
        Schema::create('g_r_n_s_purchase_order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('g_r_n_id')->nullable()->references('id')->on('g_r_n_s')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('purchase_order_item_id')->nullable()->references('id')->on('purchase_order_items')->cascadeOnDelete()->cascadeOnUpdate();
            $table->unsignedInteger('received_quantity')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('g_r_n_s_purchase_order_items');
    }
};
