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
        Schema::create('refund_items', function (Blueprint $table) {
            $table->id();
            $table->integer('quantity')->default(0);
            $table->string('reason')->nullable();
            $table->text('note')->nullable();
            $table->json('serials')->nullable();
            $table->foreignUuid('quote_item_id')->nullable()->references('id')->on('quote_items')->nullOnDelete();
            $table->foreignId('inventory_item_id')->nullable()->references('id')->on('inventory_items')->nullOnDelete();
            $table->foreignUuid('refund_id')->nullable()->references('id')->on('refunds')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('refund_items');
    }
};
