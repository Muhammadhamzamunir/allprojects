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
        Schema::table('customer_quotes', function (Blueprint $table) {
            $table->dropForeign(['quote_id']);
            $table->dropColumn([
               'quote_id'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('customer_quotes', function (Blueprint $table) {
            $table->foreignUuid('quote_id')->nullable()->references('id')->on('quotes')->cascadeOnDelete()->cascadeOnUpdate();
        });
    }
};
