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
        Schema::table('quote_items', function (Blueprint $table) {
            $table->timestamp('warranty_actions_processed_at')->nullable()->after('warranty_expiry');
            $table->timestamp('inventory_deducted_at')->nullable()->after('warranty_actions_processed_at');
            $table->timestamp('sell_at_marked_at')->nullable()->after('inventory_deducted_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('quote_items', function (Blueprint $table) {
            $table->dropColumn([
                'warranty_actions_processed_at',
                'inventory_deducted_at',
                'sell_at_marked_at',
            ]);
        });
    }
};
