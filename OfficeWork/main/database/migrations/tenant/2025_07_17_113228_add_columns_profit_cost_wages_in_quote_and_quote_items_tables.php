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
        Schema::table('quotes', function (Blueprint $table) {
            $table->unsignedFloat('profit', 15, 2)->nullable()->after('total');
        });

        Schema::table('quote_items', function (Blueprint $table) {
            $table->float('cost', 15, 2)->nullable()->after('paid');
            $table->float('commission', 15, 2)->nullable()->after('cost');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('quotes', function (Blueprint $table) {
            $table->dropColumn('profit');
        });

        Schema::table('quote_items', function (Blueprint $table) {
            $table->dropColumn(['cost', 'commission']);
        });
    }
};
