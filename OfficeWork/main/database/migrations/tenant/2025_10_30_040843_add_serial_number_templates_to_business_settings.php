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
        Schema::table('business_settings', function (Blueprint $table) {
            $table->string('product_serial_number_template')->default('P-{C:3}{YYMMDD}')->after('deposit_amount');
            $table->string('asset_serial_number_template')->default('A-{C:3}{YYMMDD}')->after('product_serial_number_template');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('business_settings', function (Blueprint $table) {
            $table->dropColumn(['product_serial_number_template', 'asset_serial_number_template']);
        });
    }
};
