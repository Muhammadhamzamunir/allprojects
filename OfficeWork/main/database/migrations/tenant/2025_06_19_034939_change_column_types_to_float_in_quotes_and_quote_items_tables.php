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
            $table->float('tax', 8, 2)->change();
            $table->float('discount', 8, 2)->change();
            $table->float('subtotal', 8, 2)->change();
            $table->float('total', 8, 2)->change();
        });

        Schema::table('quote_items', function (Blueprint $table) {
            $table->float('tax_amount', 8, 2)->change();
            $table->float('price', 8, 2)->change();
            $table->float('subtotal', 8, 2)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('quote_items', function (Blueprint $table) {
            $table->unsignedFloat('tax_amount', 8, 2)->change();
            $table->unsignedFloat('price', 8, 2)->change();
            $table->unsignedFloat('subtotal', 8, 2)->change();
        });

        Schema::table('quotes', function (Blueprint $table) {
            $table->unsignedFloat('tax', 8, 2)->change();
            $table->unsignedFloat('discount', 8, 2)->change();
            $table->unsignedFloat('subtotal', 8, 2)->change();
            $table->unsignedFloat('total', 8, 2)->change();
        });
    }
};
