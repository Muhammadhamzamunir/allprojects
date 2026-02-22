<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    /**
     * @return void
     */
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->float('receivable')->default(0);
            $table->foreignUuid('payment_id')->nullable()->references('id')->on('payments')->cascadeOnDelete();
            $table->foreignUuid('expense_id')->nullable()->references('id')->on('expenses')->cascadeOnDelete();
        });
    }

    /**
     * @return void
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumns(['receivable', 'payment_id', 'expense_id']);
        });
    }
};
