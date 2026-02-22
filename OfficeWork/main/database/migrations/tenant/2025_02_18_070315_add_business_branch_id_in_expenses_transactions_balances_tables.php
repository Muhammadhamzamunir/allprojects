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
        $tables = ['balances', 'transactions', 'expenses'];

        foreach ($tables as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->foreignUuid('business_branch_id')->nullable()->references('id')->on('business_branches')->cascadeOnDelete()->cascadeOnUpdate();
                $table->index('business_branch_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $tables = ['balances', 'transactions', 'expenses'];

        foreach ($tables as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->dropForeign(['business_branch_id']);

                $table->dropIndex(['business_branch_id']);

                $table->dropColumn('business_branch_id');
            });
        }
    }
};
