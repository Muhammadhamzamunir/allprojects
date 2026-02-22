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
        Schema::create('postings_inventory_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedFloat('unit_cost')->default(0);
            $table->unsignedInteger('received_quantity')->default(0);
            $table->foreignUuid('posting_id')->nullable()->references('id')->on('postings')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('inventory_item_id')->nullable()->references('id')->on('inventory_items')->cascadeOnDelete()->cascadeOnUpdate();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('postings_inventory_items');
    }
};
