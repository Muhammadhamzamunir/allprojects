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
        Schema::table('business_branches', function (Blueprint $table) {
            $table->index('id');
        });

        Schema::table('transaction_registers', function (Blueprint $table) {
            $table->index('business_branch_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('business_branches', function (Blueprint $table) {
            $table->dropIndex(['id']);
        });

        Schema::table('transaction_registers', function (Blueprint $table) {
            $table->dropIndex(['business_branch_id']);
        });
    }
};
