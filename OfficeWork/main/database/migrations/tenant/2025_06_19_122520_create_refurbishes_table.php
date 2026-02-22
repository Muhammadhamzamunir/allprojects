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
        Schema::create('refurbishes', function (Blueprint $table) {
            $table->id();
            $table->float('cost')->default(0.0);
            $table->foreignUuid('quote_item_id')->nullable()->references('id')->on('quote_items')->nullOnDelete()->cascadeOnUpdate();
            $table->foreignId('inventory_item_id')->nullable()->references('id')->on('inventory_items')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignUuid('business_branch_id')->references('id')->on('business_branches')->cascadeOnDelete()->cascadeOnUpdate();
            $table->timestamps();

            $table->index('quote_item_id');
            $table->index('inventory_item_id');
            $table->index('business_branch_id');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('refurbishes');
    }
};
