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
        Schema::table('refurbishes', function (Blueprint $table) {
            $table->string('uid')->index()->after('id');
            $table->string('status')->default('pending')->index()->after('uid');
            $table->float('prev_cost')->default(0.0)->after('status');

            $table->dropForeign(['inventory_item_id']);
            $table->dropColumn(['inventory_item_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('refurbishes', function (Blueprint $table) {
            $table->dropColumn(['uid', 'status', 'prev_cost']);
            $table->foreignId('inventory_item_id')->nullable()->references('id')->on('inventory_items')->cascadeOnDelete()->cascadeOnUpdate();
        });
    }
};
