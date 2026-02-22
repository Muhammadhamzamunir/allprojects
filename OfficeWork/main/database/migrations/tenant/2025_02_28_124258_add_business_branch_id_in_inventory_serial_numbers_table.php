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
        Schema::table('inventory_serial_numbers', function (Blueprint $table) {
            $table->foreignUuid('business_branch_id')->nullable()->references('id')->on('business_branches')->cascadeOnDelete()->cascadeOnUpdate();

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
        Schema::table('inventory_serial_numbers', function (Blueprint $table) {
            $table->dropForeign('inventory_serial_numbers_business_branch_id_foreign');

            $table->dropIndex(['business_branch_id']);
            $table->dropIndex(['created_at']);

            $table->dropColumn(['business_branch_id']);
        });
    }
};
