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
        Schema::table('fault_items', function (Blueprint $table) {
            $table->index('created_at', 'idx_created_at');
            $table->index(['business_branch_id', 'created_at'], 'idx_branch_created');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('fault_items', function (Blueprint $table) {
            $table->dropIndex('idx_created_at');
            $table->dropIndex('idx_branch_created');
        });
    }
};
